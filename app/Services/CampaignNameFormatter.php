<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;

/**
 * Single source of truth for the WPP naming convention shared by the study,
 * its Google Sheet and every CM360 entity (campaign, creatives, placements).
 */
class CampaignNameFormatter
{
    private const SUFFIX = '_brandlift_b';

    /**
     * Build the full campaign name: aaaa_mm_WMSCSLATAM_{market}_{client}_{campaign}_brandlift_b.
     *
     * Only call this with the raw campaign name typed by the user. Studies already
     * store the full name in `campaign_name`, so it must never be formatted twice.
     */
    public function campaignName(string $market, ?string $clientName, string $campaignName, ?CarbonInterface $date = null): string
    {
        $date ??= now();
        $client = str_replace(' ', '_', $clientName ?: 'Client');

        return "{$date->format('Y_m')}_WMSCSLATAM_{$market}_{$client}_{$campaignName}".self::SUFFIX;
    }

    /**
     * Name for a creative/placement derived from the full campaign name, e.g.
     * ..._Verano_TTD_Millennials_Ad_Exposed_brandlift_b_300x250.
     */
    public function creativeName(string $campaignFullName, string $segment, int $width, int $height): string
    {
        $base = Str::replaceEnd(self::SUFFIX, '', $campaignFullName);

        return "{$base}_{$segment}".self::SUFFIX."_{$width}x{$height}";
    }

    /**
     * Name for the default backup (image) creative of a campaign.
     */
    public function backupCreativeName(string $campaignFullName, int $width, int $height): string
    {
        return "{$campaignFullName}_DefaultBackup_{$width}x{$height}";
    }
}
