<?php

namespace Tests\Feature;

use App\Models\BrandliftCreative;
use App\Models\BrandliftStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandliftStudyRouteBindingTest extends TestCase
{
    use RefreshDatabase;

    private function study(): BrandliftStudy
    {
        return BrandliftStudy::create([
            'market' => 'PE',
            'campaign_name' => 'Camp_Binding',
            'client_name' => 'Client',
            'creative_width' => 300,
            'creative_height' => 250,
        ]);
    }

    public function test_study_routes_resolve_liquid_ids(): void
    {
        $study = $this->study();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson("/api/brandlift/history/{$study->liquid_id}")
            ->assertOk()
            ->assertJsonPath('study.id', $study->id);
    }

    public function test_unknown_studies_return_not_found(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->getJson('/api/brandlift/history/999999')->assertNotFound();
        $this->actingAs($admin)->getJson('/api/brandlift/history/bl_zzzzz')->assertNotFound();
        $this->actingAs($admin)->postJson('/api/brandlift/999999/send-tags', ['emails' => 'a@b.com'])->assertNotFound();
    }

    public function test_public_preview_serves_creative_html_by_liquid_id(): void
    {
        $study = $this->study();
        BrandliftCreative::create([
            'brandlift_study_id' => $study->id,
            'question_number' => 1,
            'creative_html' => '<html><body>Encuesta binding</body></html>',
        ]);

        $this->get("/preview/{$study->liquid_id}")
            ->assertOk()
            ->assertSee(route('brandlift.public-creative-html', ['study' => $study->liquid_id]), false);

        $this->get("/preview/{$study->liquid_id}/creative")
            ->assertOk()
            ->assertSee('Encuesta binding', false);
    }
}
