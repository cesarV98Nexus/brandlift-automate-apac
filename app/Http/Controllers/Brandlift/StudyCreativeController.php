<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brandlift\UpdateStudyCreativesRequest;
use App\Models\BrandliftEditLog;
use App\Models\BrandliftQuestion;
use App\Models\BrandliftStudy;
use App\Services\CampaignManagerService;
use App\Services\ClickTagInjector;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class StudyCreativeController extends Controller
{
    public function __construct(
        private CampaignManagerService $cmService,
        private ClickTagInjector $clickTags
    ) {}

    /**
     * Update existing creatives in CM360 for an edited study.
     */
    public function updateCreatives(UpdateStudyCreativesRequest $request): JsonResponse
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        try {
            $study = $request->study()->load('creatives');

            // 1. Update questions in DB if provided
            if ($request->has('questions')) {
                // Capture old questions for the log
                $oldQuestions = BrandliftQuestion::where('brandlift_study_id', $study->id)
                    ->orderBy('question_number')
                    ->get()
                    ->map(function ($q) {
                        return ['text' => $q->question_text, 'answers' => $q->answers];
                    })->toArray();

                BrandliftQuestion::where('brandlift_study_id', $study->id)->delete();
                $newQuestions = [];
                foreach ($request->input('questions') as $index => $q) {
                    $newQuestions[] = ['text' => $q['text'] ?? '', 'answers' => $q['answers'] ?? []];
                    BrandliftQuestion::create([
                        'brandlift_study_id' => $study->id,
                        'question_number' => $index + 1,
                        'question_text' => $q['text'] ?? '',
                        'answers' => $q['answers'] ?? [],
                        'creative_html' => $q['creative_html'] ?? ($request->input('creatives')[0]['html'] ?? ''),
                    ]);
                }

                // Log the changes
                BrandliftEditLog::create([
                    'brandlift_study_id' => $study->id,
                    'user_id' => auth()->id(),
                    'changes_made' => [
                        'action' => 'edit_questions',
                        'old_questions' => $oldQuestions,
                        'new_questions' => $newQuestions,
                    ],
                ]);
            }

            // 2. Update Creatives in CM360
            $updatedCount = 0;
            $errors = [];

            foreach ($request->input('creatives') as $creativeData) {
                $qNum = $creativeData['question_number'];
                $vKey = $creativeData['variant_key'] ?? null;
                $newHtml = $this->clickTags->inject($creativeData['html']);

                // Find matching creative in DB
                $query = $study->creatives()->where('question_number', $qNum);
                if ($vKey) {
                    $query->where('variant_key', $vKey);
                } else {
                    $query->whereNull('variant_key');
                }

                $dbCreative = $query->first();

                if ($dbCreative && $dbCreative->cm360_creative_id) {
                    try {
                        $creativeName = "{$study->campaign_name}_Q{$qNum}";
                        if ($vKey) {
                            $creativeName .= "_{$vKey}";
                        }

                        $targetProfileId = $study->cm360_profile_id ?: BrandliftStudy::defaultCm360ProfileIdForMarket($study->market);

                        $this->cmService->updateCreativeHtml(
                            $targetProfileId,
                            $study->cm360_advertiser_id,
                            $dbCreative->cm360_creative_id,
                            $newHtml,
                            $creativeName
                        );

                        // Update HTML in DB
                        $dbCreative->update(['creative_html' => $newHtml]);
                        $updatedCount++;
                    } catch (\Exception $e) {
                        $errors[] = __('Error en Q:number: :error', ['number' => $qNum, 'error' => $e->getMessage()]);
                        Log::error("Failed to update creative Q{$qNum}", ['error' => $e->getMessage()]);
                    }
                }
            }

            if (empty($errors)) {
                return response()->json(['success' => true, 'message' => __('Creativos actualizados exitosamente (:count)', ['count' => $updatedCount])]);
            } else {
                return response()->json(['success' => false, 'message' => __('Algunos creativos fallaron al actualizar'), 'errors' => $errors], 500);
            }

        } catch (\Exception $e) {
            Log::error('CM360 update creatives failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('Error interno al actualizar en CM360: :error', ['error' => $e->getMessage()]),
            ], 500);
        }
    }
}
