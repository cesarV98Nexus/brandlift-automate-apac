<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Services\GoogleWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SurveyResponseController extends Controller
{
    public function __construct(
        private GoogleWorkspaceService $googleService
    ) {}

    /**
     * Handle incoming survey responses from the creatives.
     * Appends the answers directly to the Google Sheet.
     */
    public function submitResponse(Request $request): JsonResponse
    {
        $dedupKey = null;
        $dedupStore = null;

        try {
            $sheetId = $request->input('sheetId');

            if (! $sheetId) {
                return response()->json(['error' => 'Missing sheetId'], 400);
            }

            // Extract core data from the request
            $userId = trim((string) $request->input('userId', ''));

            if ($userId !== '') {
                $dedupKey = 'bl_resp_dedup:'.md5($sheetId.'|'.$userId);
                $acquired = true;

                try {
                    $acquired = Cache::add($dedupKey, 1, now()->addMinutes(15));
                    $dedupStore = 'default';
                } catch (\Throwable $cacheErr) {
                    try {
                        $acquired = Cache::store('file')->add($dedupKey, 1, now()->addMinutes(15));
                        $dedupStore = 'file';
                    } catch (\Throwable $fileCacheErr) {
                        Log::warning('Brandlift deduplication cache unavailable', [
                            'error' => $fileCacheErr->getMessage(),
                        ]);
                        $acquired = true;
                    }
                }

                if (! $acquired) {
                    return response()->json(['success' => true, 'deduplicated' => true])
                        ->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type');
                }
            }

            $campaign = $request->input('campaign', '');
            $market = $request->input('market', '');
            $rawGroup = trim((string) $request->input('group', ''));
            $tagType = trim((string) $request->input('tagType', ''));

            if ($rawGroup !== '' && $tagType !== '') {
                if (
                    strcasecmp($rawGroup, $tagType) === 0
                    || str_ends_with(strtolower($rawGroup), '_'.strtolower($tagType))
                ) {
                    $group = $rawGroup;
                } else {
                    $group = "{$rawGroup}_{$tagType}";
                }
            } elseif ($rawGroup !== '') {
                $group = $rawGroup;
            } else {
                $group = $tagType;
            }

            $date = now()->format('Y-m-d H:i:s');

            // Start row values with Id (userId)
            $values = [$userId];

            // Add Questions 1 to 5 to match the 10 columns in Excel
            for ($i = 1; $i <= 5; $i++) {
                $values[] = $request->input('q'.$i, '');
                $values[] = $request->input('a'.$i, '');
            }

            // Add Market, Campaign, Group, Date
            $values[] = $market;
            $values[] = $campaign;
            $values[] = $group;
            $values[] = $date;

            /*
             * ConvertEmptyStringsToNull turns empty inputs into null and the Google client
             * drops null cells when serializing, which leaves gaps in the row and makes it
             * be sent as a JSON object instead of a list. Cast every cell to string.
             */
            $values = array_values(array_map(fn ($value): string => (string) ($value ?? ''), $values));

            // Append to Google Sheet using the service account
            $success = $this->googleService->appendRowToSheet($sheetId, $values);

            if ($success === true) {
                return response()->json(['success' => true])
                    ->header('Access-Control-Allow-Origin', '*') // Allow CORS from CM360
                    ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type');
            } else {
                if ($dedupKey && $dedupStore) {
                    try {
                        if ($dedupStore === 'file') {
                            Cache::store('file')->forget($dedupKey);
                        } else {
                            Cache::forget($dedupKey);
                        }
                    } catch (\Throwable $forgetErr) {
                        // Ignore cache cleanup errors
                    }
                }

                return response()->json(['error' => 'Failed to write to sheet: '.$success], 500)
                    ->header('Access-Control-Allow-Origin', '*');
            }

        } catch (\Exception $e) {
            if ($dedupKey && $dedupStore) {
                try {
                    if ($dedupStore === 'file') {
                        Cache::store('file')->forget($dedupKey);
                    } else {
                        Cache::forget($dedupKey);
                    }
                } catch (\Throwable $forgetErr) {
                    // Ignore cache cleanup errors
                }
            }

            Log::error('API Response Submit Error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Server error'], 500)
                ->header('Access-Control-Allow-Origin', '*');
        }
    }
}
