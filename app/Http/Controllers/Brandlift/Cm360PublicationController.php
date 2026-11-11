<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\PushToCm360Request;
use App\Models\BrandliftCreative;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftStudy;
use App\Services\CampaignManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Cm360PublicationController extends Controller
{
    public function __construct(
        private CampaignManagerService $cmService
    ) {}

    /**
     * Push generated HTML creatives to Campaign Manager 360.
     *
     * Expects JSON payload with:
     * - profile_id: CM360 user profile ID
     * - advertiser_id: CM360 advertiser ID
     * - site_id: CM360 site ID
     * - campaign_name: Campaign name for the new CM360 campaign
     * - creative_name: Base name for the creatives
     * - creatives: Array of [{question_number, html, width, height}]
     * - study_id: (optional) Brandlift study ID to update in the DB
     */
    public function pushToCM360(PushToCm360Request $request): JsonResponse
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        try {
            $result = $this->cmService->uploadCreatives(
                profileId: $request->input('profile_id'),
                advertiserId: $request->input('advertiser_id'),
                siteId: $request->input('site_id'),
                campaignName: $request->input('campaign_name', ''),
                creativeName: $request->input('creative_name', 'Brandlift Creative'),
                creatives: $request->input('creatives'),
                market: $request->input('market'),
                clientName: $request->input('client_name', 'Client'),
                backupImageBase64: $request->input('backup_image')
            );

            // Update the brandlift study record if study_id was provided
            if ($studyId = $request->input('study_id')) {
                $study = BrandliftStudy::find($studyId);
                if ($study) {
                    $campaignId = null;
                    if ($result['success'] && ! empty($result['results'])) {
                        $campaignId = $result['results'][0]['campaign_id'] ?? null;
                    }

                    $study->update([
                        'cm360_profile_id' => $request->input('profile_id'),
                        'cm360_advertiser_id' => $request->input('advertiser_id'),
                        'cm360_site_id' => $result['resolved_site_id'] ?? $request->input('site_id'),
                        'cm360_pushed' => $result['success'],
                        'cm360_pushed_at' => $result['success'] ? now() : null,
                        'cm360_campaign_id' => $campaignId,
                        'status' => $result['success'] ? 'pushed' : 'error',
                        'error_message' => $result['success'] ? null : ($result['message'] ?? 'Falló la sincronización con Google Campaign Manager 360'),
                        'cm360_tags' => $result['success'] ? json_encode($result['results']) : null,
                    ]);

                    // Store creatives mapping for future updates
                    if ($result['success'] && ! empty($result['results'])) {
                        foreach ($result['results'] as $resItem) {
                            if (! empty($resItem['creative_id']) && $resItem['status'] === 'success') {
                                BrandliftCreative::create([
                                    'brandlift_study_id' => $study->id,
                                    'question_number' => $resItem['question_number'],
                                    'variant_key' => $resItem['variant_key'] ?? null,
                                    'cm360_creative_id' => $resItem['creative_id'],
                                    'cm360_asset_id' => $resItem['asset_id'] ?? null,
                                    'creative_html' => $resItem['html'] ?? null,
                                ]);
                            }
                        }
                    }
                }
            }

            return response()->json($result, $result['success'] ? 200 : 500);
        } catch (\Exception $e) {
            Log::error('CM360 push failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Mark as error in DB if study_id was provided
            if ($studyId = $request->input('study_id')) {
                BrandliftStudy::where('id', $studyId)->update([
                    'status' => 'error',
                    'error_message' => 'Error de conexión con Google Campaign Manager 360: '.$e->getMessage(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error interno al conectar con Campaign Manager 360: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reintentar sincronización con Google Campaign Manager 360 para un estudio.
     */
    public function retrySync(Request $request, int $id): JsonResponse
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        $study = BrandliftStudy::with(['questions', 'creatives'])->findOrFail($id);

        // Validar permisos de acceso (mercado y asignación OOO)
        $user = auth()->user();
        if ($user && ! $study->canBeAccessedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para sincronizar este estudio.',
            ], 403);
        }

        $profileId = trim((string) ($request->input('profile_id') ?: $study->cm360_profile_id ?: BrandliftStudy::defaultCm360ProfileIdForMarket($study->market)));
        $advertiserId = trim((string) ($request->input('advertiser_id') ?: $study->cm360_advertiser_id));
        $siteId = trim((string) ($request->input('site_id') ?: $study->cm360_site_id));

        if ($siteId === '' && $profileId !== '' && $advertiserId !== '') {
            $siteId = $this->cmService->resolveSiteForAdvertiser($profileId, $advertiserId, null);
        }

        if (empty($profileId) || empty($advertiserId) || empty($siteId)) {
            return response()->json([
                'success' => false,
                'message' => 'Faltan parámetros de CM360 (Perfil, Anunciante o Sitio). Por favor proporciónalos para sincronizar.',
                'missing_fields' => [
                    'profile_id' => empty($profileId),
                    'advertiser_id' => empty($advertiserId),
                    'site_id' => empty($siteId),
                ],
            ], 422);
        }

        // Obtener los creativos
        $creatives = [];
        if ($study->creatives->isNotEmpty()) {
            foreach ($study->creatives as $c) {
                if ($c->creative_html) {
                    $creatives[] = [
                        'question_number' => $c->question_number,
                        'html' => $c->creative_html,
                        'width' => $c->creative_width ?? $study->creative_width ?? 300,
                        'height' => $c->creative_height ?? $study->creative_height ?? 250,
                        'variant_key' => $c->variant_key ?? null,
                    ];
                }
            }
        }

        if (empty($creatives) && $study->questions->isNotEmpty()) {
            foreach ($study->questions as $q) {
                if ($q->creative_html) {
                    $creatives[] = [
                        'question_number' => $q->question_number,
                        'html' => $q->creative_html,
                        'width' => $study->creative_width ?? 300,
                        'height' => $study->creative_height ?? 250,
                        'variant_key' => null,
                    ];
                }
            }
        }

        if (empty($creatives)) {
            return response()->json([
                'success' => false,
                'message' => 'No hay creativos HTML almacenados para este estudio. Abre el configurador para regenerarlos.',
            ], 422);
        }

        try {
            $result = $this->cmService->uploadCreatives(
                profileId: $profileId,
                advertiserId: $advertiserId,
                siteId: $siteId,
                campaignName: $study->campaign_name,
                creativeName: $study->campaign_name.' Creative',
                creatives: $creatives,
                market: $study->market,
                clientName: $study->client_name ?? 'Client',
                backupImageBase64: null
            );

            if ($result['success']) {
                $campaignId = null;
                if (! empty($result['results'])) {
                    $campaignId = $result['results'][0]['campaign_id'] ?? null;
                }

                $study->update([
                    'cm360_profile_id' => $profileId,
                    'cm360_advertiser_id' => $advertiserId,
                    'cm360_site_id' => $result['resolved_site_id'] ?? $siteId,
                    'cm360_pushed' => true,
                    'cm360_pushed_at' => now(),
                    'cm360_campaign_id' => $campaignId ?: $study->cm360_campaign_id,
                    'status' => 'pushed',
                    'error_message' => null,
                    'cm360_tags' => json_encode($result['results']),
                ]);

                BrandliftEditLog::create([
                    'brandlift_study_id' => $study->id,
                    'user_id' => auth()->id(),
                    'changes_made' => [
                        'action' => 'retry_sync',
                        'description' => 'Sincronización con CM360 completada exitosamente desde el panel de resolución',
                        'user_name' => auth()->user()?->name ?? 'Usuario',
                    ],
                ]);

                return response()->json([
                    'success' => true,
                    'message' => '¡Sincronización completada exitosamente!',
                    'study' => $study->fresh(),
                ]);
            } else {
                $errMsg = $result['message'] ?? 'Falló la sincronización con Google Campaign Manager 360';
                $study->update([
                    'error_message' => $errMsg,
                    'status' => 'error',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => $errMsg,
                ], 500);
            }
        } catch (\Exception $e) {
            $errMsg = 'Error de conexión con CM360: '.$e->getMessage();
            $study->update([
                'error_message' => $errMsg,
                'status' => 'error',
            ]);

            return response()->json([
                'success' => false,
                'message' => $errMsg,
            ], 500);
        }
    }
}
