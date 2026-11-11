<?php

namespace App\Http\Controllers\Brandlift;

use App\Http\Controllers\Controller;
use App\Services\CampaignManagerService;
use Exception;
use Illuminate\Http\JsonResponse;

class Cm360CatalogController extends Controller
{
    public function __construct(
        private CampaignManagerService $cmService
    ) {}

    public function profiles(): JsonResponse
    {
        try {
            $profilesResponse = $this->cmService->getUserProfiles();
            $profiles = $profilesResponse['items'] ?? [];

            return response()->json(collect($profiles)->map(fn ($p) => [
                'id' => $p['profileId'],
                'name' => $p['userName'],
                'accountId' => $p['accountId'] ?? null,
                'accountName' => $p['accountName'] ?? null,
            ])->toArray());
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function advertisers(string $profileId): JsonResponse
    {
        try {
            $advertisersResponse = $this->cmService->getAdvertisers($profileId);
            $advertisers = $advertisersResponse['advertisers'] ?? [];

            return response()->json(collect($advertisers)->map(fn ($a) => [
                'id' => $a['id'],
                'name' => $a['name'],
                'subaccountId' => $a['subaccountId'] ?? null,
            ])->toArray());
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function sites(string $profileId): JsonResponse
    {
        try {
            $sitesResponse = $this->cmService->getSites($profileId);
            $sites = $sitesResponse['sites'] ?? [];

            return response()->json(collect($sites)->map(fn ($s) => [
                'id' => $s['id'],
                'name' => $s['name'],
                'subaccountId' => $s['subaccountId'] ?? null,
            ])->toArray());
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
