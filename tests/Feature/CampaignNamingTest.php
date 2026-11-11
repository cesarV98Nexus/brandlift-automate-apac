<?php

namespace Tests\Feature;

use App\Models\BrandliftCreative;
use App\Models\BrandliftStudy;
use App\Models\User;
use App\Services\CampaignManagerService;
use App\Services\GoogleWorkspaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignNamingTest extends TestCase
{
    use RefreshDatabase;

    private const STORED_NAME = '2026_10_WMSCSLATAM_PE_Nike_Run_brandlift_b';

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function storedStudy(): BrandliftStudy
    {
        return BrandliftStudy::create([
            'market' => 'PE',
            'client_name' => 'Nike',
            'campaign_name' => self::STORED_NAME,
            'creative_width' => 300,
            'creative_height' => 250,
            'cm360_profile_id' => '11193230',
            'cm360_advertiser_id' => '555',
            'cm360_site_id' => '777',
        ]);
    }

    public function test_retry_sync_reuses_the_stored_campaign_name_without_prefixing_it_again(): void
    {
        $study = $this->storedStudy();
        BrandliftCreative::create([
            'brandlift_study_id' => $study->id,
            'question_number' => 1,
            'creative_html' => '<html><body>Q1</body></html>',
        ]);

        $this->mock(CampaignManagerService::class)
            ->shouldReceive('uploadCreatives')
            ->once()
            ->withArgs(fn (string $profileId, string $advertiserId, string $siteId, string $campaignName) => $campaignName === self::STORED_NAME)
            ->andReturn(['success' => true, 'results' => []]);

        $this->actingAs($this->admin())
            ->postJson("/api/brandlift/{$study->id}/retry-sync")
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_push_uses_the_campaign_name_stored_for_the_study(): void
    {
        $study = $this->storedStudy();

        $this->mock(CampaignManagerService::class)
            ->shouldReceive('uploadCreatives')
            ->once()
            ->withArgs(fn (string $profileId, string $advertiserId, string $siteId, string $campaignName) => $campaignName === self::STORED_NAME)
            ->andReturn(['success' => false, 'message' => 'stub', 'results' => []]);

        $this->actingAs($this->admin())->postJson('/api/brandlift/push-to-cm360', [
            'profile_id' => '11193230',
            'advertiser_id' => '555',
            'site_id' => '777',
            'market' => 'PE',
            'client_name' => 'Nike',
            'campaign_name' => 'Run',
            'study_id' => $study->id,
            'creatives' => [['question_number' => 1, 'html' => '<html></html>', 'width' => 300, 'height' => 250]],
        ]);
    }

    public function test_link_sheet_names_the_generated_sheet_after_the_stored_campaign_name(): void
    {
        $study = $this->storedStudy();

        $this->mock(GoogleWorkspaceService::class, function ($mock): void {
            $mock->shouldReceive('findOrCreateMarketFolder')->with('PE')->andReturn('folder-pe');
            $mock->shouldReceive('duplicateTemplate')->once()->with(self::STORED_NAME, 'folder-pe')->andReturn('new-sheet');
        });

        $this->actingAs($this->admin())
            ->postJson("/api/brandlift/{$study->id}/link-sheet")
            ->assertOk()
            ->assertJsonPath('sheet_id', 'new-sheet');
    }

    public function test_automate_sheet_names_the_file_with_the_study_naming_convention(): void
    {
        $this->travelTo('2026-11-15');

        $this->mock(GoogleWorkspaceService::class, function ($mock): void {
            $mock->shouldReceive('findOrCreateMarketFolder')->andReturn('folder-pe');
            $mock->shouldReceive('duplicateTemplate')->once()
                ->with('2026_11_WMSCSLATAM_PE_Coca_Cola_Verano_brandlift_b', 'folder-pe')
                ->andReturn('new-sheet');
        });

        $this->actingAs($this->admin())
            ->postJson('/api/brandlift/automate-sheet', ['market' => 'PE', 'client_name' => 'Coca Cola', 'campaign_name' => 'Verano'])
            ->assertOk()
            ->assertJsonPath('sheet_id', 'new-sheet');
    }
}
