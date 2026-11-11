<?php

namespace Tests\Feature;

use App\Models\BrandliftStudy;
use App\Models\User;
use App\Services\CampaignManagerService;
use App\Services\GoogleWorkspaceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandliftStudyAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function localUser(array $markets = ['PE']): User
    {
        return User::factory()->create(['role' => 'local', 'markets' => $markets]);
    }

    private function studyInMarket(string $market, array $attributes = []): BrandliftStudy
    {
        return BrandliftStudy::create(array_merge([
            'market' => $market,
            'campaign_name' => "Camp_{$market}_".uniqid(),
            'client_name' => 'Client',
        ], $attributes));
    }

    public function test_local_user_cannot_open_edit_form_for_study_in_another_market(): void
    {
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->get('/brandlift?edit_id='.$study->liquid_id)
            ->assertForbidden();
    }

    public function test_local_user_cannot_store_study_in_unassigned_market(): void
    {
        $this->actingAs($this->localUser())
            ->postJson('/api/brandlift/store', ['market' => 'MEX'])
            ->assertForbidden()
            ->assertExactJson([
                'success' => false,
                'message' => 'No tienes permisos para operar en el mercado seleccionado (MEX).',
            ]);

        $this->assertDatabaseCount('brandlift_studies', 0);
    }

    public function test_local_user_cannot_create_sheet_in_unassigned_market(): void
    {
        $this->mock(GoogleWorkspaceService::class)->shouldNotReceive('duplicateTemplate');

        $this->actingAs($this->localUser())
            ->postJson('/api/brandlift/automate-sheet', ['market' => 'MEX', 'campaign_name' => 'Camp'])
            ->assertForbidden();
    }

    public function test_local_user_cannot_push_study_from_another_market_to_cm360(): void
    {
        $this->mock(CampaignManagerService::class)->shouldNotReceive('uploadCreatives');
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->postJson('/api/brandlift/push-to-cm360', ['study_id' => $study->id, 'market' => 'PE'])
            ->assertForbidden();
    }

    public function test_local_user_cannot_update_creatives_of_study_in_another_market(): void
    {
        $this->mock(CampaignManagerService::class)->shouldNotReceive('updateCreativeHtml');
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->postJson('/api/brandlift/update-creatives', ['study_id' => $study->id])
            ->assertForbidden();
    }

    public function test_local_user_cannot_store_tags_for_study_created_by_another_user(): void
    {
        $owner = $this->localUser();
        $study = $this->studyInMarket('PE', ['created_by' => $owner->id]);

        $this->actingAs($this->localUser())
            ->postJson('/api/brandlift/store-tags', ['study_id' => $study->id, 'tags' => [['status' => 'success']]])
            ->assertForbidden();

        $this->assertFalse($study->fresh()->cm360_pushed);
    }

    public function test_assigned_follower_can_store_tags_for_study_in_their_market(): void
    {
        $owner = $this->localUser();
        $follower = $this->localUser();
        $study = $this->studyInMarket('PE', ['created_by' => $owner->id, 'assigned_users' => [$follower->id]]);

        $this->actingAs($follower)
            ->postJson('/api/brandlift/store-tags', ['study_id' => $study->id, 'tags' => [['status' => 'success']]])
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_sending_tags_is_authorized_before_validating_the_payload(): void
    {
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->postJson("/api/brandlift/{$study->id}/send-tags", [])
            ->assertForbidden()
            ->assertJson(['success' => false]);
    }

    public function test_local_user_cannot_view_study_details_from_another_market(): void
    {
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->getJson("/api/brandlift/history/{$study->id}")
            ->assertForbidden()
            ->assertExactJson(['success' => false, 'message' => 'No tienes permisos para ver este Brandlift.']);
    }

    public function test_local_user_cannot_manage_followers_of_study_from_another_market(): void
    {
        $study = $this->studyInMarket('MEX');
        $user = $this->localUser();

        $this->actingAs($user)
            ->getJson("/api/brandlift/history/{$study->id}/assignable-users")
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson("/api/brandlift/history/{$study->id}/assign-users", ['user_ids' => [$user->id]])
            ->assertForbidden();

        $this->assertNull($study->fresh()->assigned_users);
    }

    public function test_local_user_cannot_remove_click_event_from_study_in_another_market(): void
    {
        $this->mock(CampaignManagerService::class)->shouldNotReceive('updateCreativeHtml');
        $study = $this->studyInMarket('MEX');

        $this->actingAs($this->localUser())
            ->postJson("/api/brandlift/history/{$study->id}/remove-click")
            ->assertForbidden();
    }

    public function test_local_user_cannot_delete_study_from_another_market(): void
    {
        $this->mock(GoogleWorkspaceService::class)->shouldNotReceive('deleteFile');
        $study = $this->studyInMarket('MEX', ['sheet_id' => 'sheet-to-keep']);

        $this->actingAs($this->localUser())
            ->deleteJson("/api/brandlift/history/{$study->id}")
            ->assertForbidden()
            ->assertJson(['message' => 'No tienes permisos para eliminar este Brandlift.']);

        $this->assertModelExists($study);
    }
}
