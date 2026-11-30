<?php

namespace Tests\Feature;

use App\Enums\BrandliftPlatform;
use App\Models\BrandliftStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class BrandliftPlatformTest extends TestCase
{
    use RefreshDatabase;

    private function userInMarket(string $market = 'COL'): User
    {
        return User::factory()->create(['role' => 'local', 'markets' => [$market]]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function storePayload(array $overrides = []): array
    {
        return array_merge([
            'platform' => 'zip',
            'market' => 'COL',
            'campaign_name' => 'Verano',
            'question_count' => 1,
            'creative_width' => 300,
            'creative_height' => 250,
            'client_name' => 'Acme',
            'dps_tags' => ['TTD'],
            'end_date' => now()->addDays(10)->toDateString(),
            'investment' => '5,000.00',
            'questions' => [
                ['question_number' => 1, 'question_text' => '¿Viste el anuncio?', 'answers' => ['Sí', 'No']],
            ],
            'creatives' => [
                ['question_number' => 1, 'variant_key' => 'TTD_Ad_Exposed', 'html' => '<html><head></head><body>A</body></html>'],
                ['question_number' => 2, 'variant_key' => 'TTD_Control', 'html' => '<html><head></head><body>C</body></html>'],
            ],
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function zipStudyWithCreative(string $market = 'COL', array $attributes = []): BrandliftStudy
    {
        $study = BrandliftStudy::create(array_merge([
            'platform' => BrandliftPlatform::Zip,
            'market' => $market,
            'campaign_name' => "2026_11_WMSCSLATAM_{$market}_Acme_Verano_brandlift_b",
            'client_name' => 'Acme',
            'creative_width' => 300,
            'creative_height' => 250,
        ], $attributes));
        $study->creatives()->create(['question_number' => 1, 'variant_key' => 'TTD_Ad_Exposed', 'creative_html' => '<html><head></head><body>A</body></html>']);

        return $study;
    }

    public function test_zip_study_is_stored_without_cm360_identifiers(): void
    {
        $this->actingAs($this->userInMarket())
            ->postJson('/api/brandlift/store', $this->storePayload())
            ->assertOk()
            ->assertJson(['success' => true]);

        $study = BrandliftStudy::sole();
        $this->assertSame(BrandliftPlatform::Zip, $study->platform);
        $this->assertNull($study->cm360_advertiser_id);
        $this->assertSame(2, $study->creatives()->count());
    }

    public function test_zip_study_requires_a_client_name(): void
    {
        $this->actingAs($this->userInMarket())
            ->postJson('/api/brandlift/store', $this->storePayload(['client_name' => '']))
            ->assertUnprocessable()
            ->assertJsonPath('errors.client_name.0', 'Ingresa el nombre del cliente');

        $this->assertDatabaseCount('brandlift_studies', 0);
    }

    public function test_disabled_platform_is_rejected(): void
    {
        config(['brandlift.platforms.dv360.enabled' => false]);

        $this->actingAs($this->userInMarket())
            ->postJson('/api/brandlift/store', $this->storePayload(['platform' => 'dv360']))
            ->assertUnprocessable()
            ->assertJsonPath('errors.platform.0', 'La plataforma seleccionada no está disponible.');

        $this->assertDatabaseCount('brandlift_studies', 0);
    }

    public function test_store_without_platform_defaults_to_cm360(): void
    {
        $payload = $this->storePayload();
        unset($payload['platform']);

        $this->actingAs($this->userInMarket())
            ->postJson('/api/brandlift/store', $payload)
            ->assertOk();

        $this->assertSame(BrandliftPlatform::Cm360, BrandliftStudy::sole()->platform);
    }

    public function test_store_rejects_a_duplicate_of_a_ready_zip_study(): void
    {
        $user = $this->userInMarket();
        $this->actingAs($user)->postJson('/api/brandlift/store', $this->storePayload())->assertOk();
        BrandliftStudy::sole()->update(['status' => 'ready']);

        $this->actingAs($user)
            ->postJson('/api/brandlift/store', $this->storePayload())
            ->assertConflict()
            ->assertJson(['duplicate' => true]);

        $this->assertDatabaseCount('brandlift_studies', 1);
    }

    public function test_edit_form_locks_the_platform_of_the_study(): void
    {
        $study = $this->zipStudyWithCreative();

        $html = $this->actingAs($this->userInMarket())
            ->get('/brandlift?edit_id='.$study->liquid_id)
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/id="platform-zip"[^>]*\schecked/', $html);
        $this->assertDoesNotMatchRegularExpression('/id="platform-zip"[^>]*\sdisabled/', $html);
        $this->assertMatchesRegularExpression('/id="platform-cm360"[^>]*\sdisabled/', $html);
    }

    public function test_finalizing_a_zip_study_marks_it_ready(): void
    {
        $study = $this->zipStudyWithCreative(attributes: ['status' => 'created']);

        $this->actingAs($this->userInMarket())
            ->postJson("/api/brandlift/{$study->liquid_id}/finalize-zip")
            ->assertOk()
            ->assertJsonPath('download_url', route('brandlift.download-zip', $study->liquid_id));

        $this->assertSame('ready', $study->fresh()->status);
        $this->assertTrue($study->fresh()->isCompleted());
    }

    public function test_finalize_zip_rejects_cm360_studies(): void
    {
        $study = $this->zipStudyWithCreative(attributes: ['platform' => BrandliftPlatform::Cm360, 'status' => 'created']);

        $this->actingAs($this->userInMarket())
            ->postJson("/api/brandlift/{$study->liquid_id}/finalize-zip")
            ->assertUnprocessable();

        $this->assertSame('created', $study->fresh()->status);
    }

    public function test_finalize_zip_is_forbidden_for_users_of_another_market(): void
    {
        $study = $this->zipStudyWithCreative('MEX', ['status' => 'created']);

        $this->actingAs($this->userInMarket('COL'))
            ->postJson("/api/brandlift/{$study->liquid_id}/finalize-zip")
            ->assertForbidden();

        $this->assertSame('created', $study->fresh()->status);
    }

    public function test_download_returns_a_zip_per_creative_variant(): void
    {
        $study = $this->zipStudyWithCreative();

        $response = $this->actingAs($this->userInMarket())
            ->get("/api/brandlift/{$study->liquid_id}/zip")
            ->assertOk()
            ->assertDownload("{$study->campaign_name}.zip");

        $zip = new ZipArchive;
        $zip->open($response->baseResponse->getFile()->getPathname());
        $this->assertSame('2026_11_WMSCSLATAM_COL_Acme_Verano_TTD_Ad_Exposed_brandlift_b_300x250.zip', $zip->getNameIndex(0));
        $this->assertSame(1, $zip->numFiles);
        $zip->close();
    }

    public function test_download_is_forbidden_for_users_of_another_market(): void
    {
        $study = $this->zipStudyWithCreative('MEX');

        $this->actingAs($this->userInMarket('COL'))
            ->get("/api/brandlift/{$study->liquid_id}/zip")
            ->assertForbidden();
    }

    public function test_reports_can_be_filtered_by_platform(): void
    {
        $this->zipStudyWithCreative(attributes: ['campaign_name' => 'Zip_Campaign']);
        $this->zipStudyWithCreative(attributes: ['campaign_name' => 'Cm360_Campaign', 'platform' => BrandliftPlatform::Cm360]);

        $this->actingAs($this->userInMarket())
            ->get(route('reports', ['platform' => 'zip']))
            ->assertOk()
            ->assertSee('Zip_Campaign')
            ->assertDontSee('Cm360_Campaign');
    }
}
