<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\StoreBrandliftStudyRequest;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftQuestion;
use App\Models\BrandliftStudy;
use App\Services\CampaignNameFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class BrandliftStudyController extends Controller
{
    /**
     * Show the Brandlift creator form.
     */
    public function index(Request $request)
    {
        $editId = $request->query('edit_id');
        $editStudy = null;
        if ($editId) {
            $editStudy = BrandliftStudy::findByLiquidId($editId, ['questions', 'creatives']);
        }

        if ($editStudy) {
            Gate::authorize('update', $editStudy);
        }

        return view('brandlift-form', compact('editStudy'));
    }

    /**
     * Store a new brandlift study in the database.
     *
     * Expects JSON payload with:
     * - market: Market code (PE, MEX, COL, etc.)
     * - platform: Delivery platform (zip, cm360, dv360); defaults to cm360
     * - campaign_name: Campaign name
     * - question_count: Number of questions (1 or 2)
     * - creative_width: Creative width in px
     * - creative_height: Creative height in px
     * - sheet_id: Google Sheet ID (optional)
     * - questions: Array of [{question_number, question_text, answers, creative_html}]
     */
    public function store(StoreBrandliftStudyRequest $request, CampaignNameFormatter $names): JsonResponse
    {
        $market = $request->input('market');
        $user = auth()->user();

        try {
            $study = DB::transaction(function () use ($request, $market, $user, $names) {
                $campaignNameRaw = $request->input('campaign_name');
                $formattedCampaignName = $names->campaignName($market, $request->input('client_name'), $campaignNameRaw);

                // Validar si ya existe un estudio activo o completado
                $existingActiveStudy = BrandliftStudy::where('campaign_name', $formattedCampaignName)
                    ->where('status', '!=', 'inactive')
                    ->completed()
                    ->first();

                if ($existingActiveStudy) {
                    throw new \DomainException('DUPLICATE: '.__("Ya existe un Brand Lift activo registrado con el nombre ':name' para este cliente y mercado.", ['name' => $campaignNameRaw]));
                }

                // Si ya existe un registro previo no finalizado o con error, reusarlo para evitar duplicados al reintentar
                $study = BrandliftStudy::where('campaign_name', $formattedCampaignName)
                    ->where(function ($q) {
                        $q->whereIn('status', ['created', 'error'])
                            ->orWhere('cm360_pushed', false);
                    })
                    ->first();

                $studyData = [
                    'market' => $market,
                    'platform' => $request->input('platform'),
                    'campaign_name' => $formattedCampaignName,
                    'campaign_objective' => $request->input('campaign_objective'),
                    'question_count' => $request->input('question_count'),
                    'creative_width' => $request->input('creative_width'),
                    'creative_height' => $request->input('creative_height'),
                    'client_name' => $request->input('client_name'),
                    'audiences' => $request->input('audiences'),
                    'dps_tags' => $request->input('dps_tags'),
                    'sheet_id' => $request->input('sheet_id'),
                    'end_date' => $request->input('end_date'),
                    'investment' => $request->input('investment'),
                    'cm360_site_id' => $request->input('cm360_site_id'),
                    'cm360_profile_id' => $request->input('cm360_profile_id'),
                    'cm360_advertiser_id' => $request->input('cm360_advertiser_id'),
                    'theme_colors' => $request->input('theme_colors'),
                    'created_by' => auth()->id() ?? null,
                    'status' => 'created',
                ];

                $isNew = false;
                if ($study) {
                    $study->update($studyData);
                    $study->questions()->delete();
                } else {
                    $study = BrandliftStudy::create($studyData);
                    $isNew = true;
                }

                foreach ($request->input('questions') as $q) {
                    BrandliftQuestion::create([
                        'brandlift_study_id' => $study->id,
                        'question_number' => $q['question_number'],
                        'question_text' => $q['question_text'],
                        'answers' => $q['answers'],
                        'creative_html' => $q['creative_html'] ?? null,
                    ]);
                }

                if (is_array($request->input('creatives'))) {
                    $this->syncCreatives($study, $request->input('creatives'));
                }

                // Audit Log
                BrandliftEditLog::create([
                    'brandlift_study_id' => $study->id,
                    'user_id' => auth()->id(),
                    'changes_made' => [
                        'action' => $isNew ? 'created' : 'updated',
                        'description' => $isNew ? __('BrandLift creado en la plataforma') : __('BrandLift actualizado'),
                        'user_name' => $user?->name ?? 'Usuario',
                        'timestamp' => now()->toIso8601String(),
                    ],
                ]);

                return $study;
            });

            return response()->json([
                'success' => true,
                'message' => __('Brandlift guardado exitosamente.'),
                'study_id' => $study->id,
            ]);
        } catch (\DomainException $de) {
            return response()->json([
                'success' => false,
                'duplicate' => true,
                'message' => str_replace('DUPLICATE: ', '', $de->getMessage()),
            ], 409);
        } catch (\Exception $e) {
            Log::error('Error al guardar brandlift', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('Error al guardar el brandlift: :error', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Upsert one row per generated variant so the HTML is available without publishing (ZIP, DV360, retries).
     *
     * @param  array<int, array{question_number: int, variant_key: string, html: string}>  $creatives
     */
    private function syncCreatives(BrandliftStudy $study, array $creatives): void
    {
        foreach ($creatives as $creative) {
            $study->creatives()->updateOrCreate(
                ['variant_key' => $creative['variant_key']],
                ['question_number' => $creative['question_number'], 'creative_html' => $creative['html']],
            );
        }

        // Variants removed from the form are dropped unless they were already published.
        $study->creatives()
            ->whereNotIn('variant_key', array_column($creatives, 'variant_key'))
            ->whereNull('cm360_creative_id')
            ->delete();
    }
}
