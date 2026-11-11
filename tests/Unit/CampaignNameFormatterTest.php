<?php

namespace Tests\Unit;

use App\Services\CampaignNameFormatter;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class CampaignNameFormatterTest extends TestCase
{
    private CampaignNameFormatter $names;

    protected function setUp(): void
    {
        parent::setUp();

        $this->names = new CampaignNameFormatter;
    }

    public function test_it_builds_the_full_campaign_name(): void
    {
        $name = $this->names->campaignName('PE', 'Coca Cola', 'Verano', CarbonImmutable::parse('2026-03-15'));

        $this->assertSame('2026_03_WMSCSLATAM_PE_Coca_Cola_Verano_brandlift_b', $name);
    }

    public function test_it_falls_back_to_a_default_client_name(): void
    {
        $name = $this->names->campaignName('MEX', null, 'Verano', CarbonImmutable::parse('2026-11-01'));

        $this->assertSame('2026_11_WMSCSLATAM_MEX_Client_Verano_brandlift_b', $name);
    }

    public function test_it_derives_creative_names_from_the_full_campaign_name(): void
    {
        $campaign = '2026_11_WMSCSLATAM_PE_Nike_Run_brandlift_b';

        $this->assertSame(
            '2026_11_WMSCSLATAM_PE_Nike_Run_TTD_Millennials_Ad_Exposed_brandlift_b_300x250',
            $this->names->creativeName($campaign, 'TTD_Millennials_Ad_Exposed', 300, 250),
        );
        $this->assertSame(
            '2026_11_WMSCSLATAM_PE_Nike_Run_Q1_brandlift_b_300x250',
            $this->names->creativeName($campaign, 'Q1', 300, 250),
        );
    }

    public function test_it_keeps_legacy_campaign_names_without_suffix(): void
    {
        $this->assertSame(
            'Legacy_Campaign_Q1_brandlift_b_300x250',
            $this->names->creativeName('Legacy_Campaign', 'Q1', 300, 250),
        );
    }

    public function test_it_builds_the_backup_creative_name(): void
    {
        $this->assertSame(
            '2026_11_WMSCSLATAM_PE_Nike_Run_brandlift_b_DefaultBackup_300x250',
            $this->names->backupCreativeName('2026_11_WMSCSLATAM_PE_Nike_Run_brandlift_b', 300, 250),
        );
    }
}
