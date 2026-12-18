<?php

namespace Tests\Feature;

use App\Models\Modules\Identity\Models\UserStatus;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\OrganizationType;
use App\Models\Modules\Organization\Models\UserWardAssignment;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\Modules\Property\Models\Property;
use App\Models\User;
use Database\Seeders\IdentityAuthorizationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorizationFoundationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(IdentityAuthorizationSeeder::class);
    }

    public function test_active_user_can_retrieve_current_user(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/auth/me');

        $response->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_inactive_user_is_denied_after_authentication(): void
    {
        $inactive = UserStatus::query()->where('code', 'inactive')->first();
        $user = User::factory()->create(['status_id' => $inactive->id]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/auth/me');

        $response->assertForbidden();
    }

    public function test_municipal_administrator_can_activate_user_in_assigned_municipality(): void
    {
        [$municipality, $organization, $ward] = $this->createMunicipalityContext('M1');
        $admin = User::factory()->create();
        $admin->assignRole('Municipal Administrator');
        $this->assignWard($admin, $ward);
        $target = User::factory()->create([
            'status_id' => UserStatus::query()->where('code', 'inactive')->value('id'),
        ]);
        $this->assignWard($target, $ward);
        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/v1/users/{$target->id}/activate", [
            'reason' => 'Identity verification completed',
        ]);

        $response->assertOk();
        $this->assertSame('active', $target->fresh()->status->code);
        $this->assertDatabaseHas('user_status_histories', [
            'user_id' => $target->id,
            'changed_by' => $admin->id,
        ]);
    }

    public function test_ward_user_cannot_change_another_users_status(): void
    {
        [$municipality, $organization, $ward] = $this->createMunicipalityContext('M2');
        $wardUser = User::factory()->create();
        $wardUser->assignRole('Ward Administrator');
        $this->assignWard($wardUser, $ward);
        $target = User::factory()->create([
            'status_id' => UserStatus::query()->where('code', 'inactive')->value('id'),
        ]);
        Sanctum::actingAs($wardUser);

        $response = $this->postJson("/api/v1/users/{$target->id}/activate");

        $response->assertForbidden();
        $this->assertSame('inactive', $target->fresh()->status->code);
    }

    public function test_role_assignment_requires_authorization(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/v1/users/{$target->id}/roles", [
            'roles' => ['Data Entry Operator'],
        ]);

        $response->assertForbidden();
        $this->assertFalse($target->fresh()->hasRole('Data Entry Operator'));
    }

    public function test_municipal_administrator_can_assign_role_in_assigned_municipality(): void
    {
        [$municipality, $organization, $ward] = $this->createMunicipalityContext('M3');
        $admin = User::factory()->create();
        $admin->assignRole('Municipal Administrator');
        $this->assignWard($admin, $ward);
        $target = User::factory()->create();
        $this->assignWard($target, $ward);
        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/v1/users/{$target->id}/roles", [
            'roles' => ['Data Entry Operator'],
        ]);

        $response->assertOk();
        $this->assertTrue($target->fresh()->hasRole('Data Entry Operator'));
    }

    public function test_ward_user_cannot_view_property_in_another_ward(): void
    {
        [$municipality, $organization, $wardOne] = $this->createMunicipalityContext('M4');
        [, , $wardTwo] = $this->createMunicipalityContext('M5');
        $wardUser = User::factory()->create();
        $wardUser->assignRole('Ward Administrator');
        $wardUser->givePermissionTo('properties.view');
        $this->assignWard($wardUser, $wardOne);

        $otherProperty = Property::query()->create([
            'municipality_id' => $wardTwo->municipality_id,
            'organization_id' => Organization::query()->where('municipality_id', $wardTwo->municipality_id)->value('id'),
            'ward_id' => $wardTwo->id,
            'reference_number' => 'PROP-M5-001',
            'status' => 'active',
        ]);
        Sanctum::actingAs($wardUser);

        $response = $this->getJson("/api/v1/properties/{$otherProperty->id}");

        $response->assertStatus(403);
    }

    public function test_property_index_excludes_other_wards(): void
    {
        [$municipality, $organization, $wardOne] = $this->createMunicipalityContext('M6');
        [, , $wardTwo] = $this->createMunicipalityContext('M7');
        $wardUser = User::factory()->create();
        $wardUser->assignRole('Ward Administrator');
        $wardUser->givePermissionTo('properties.view');
        $this->assignWard($wardUser, $wardOne);

        $visible = Property::query()->create([
            'municipality_id' => $municipality->id,
            'organization_id' => $organization->id,
            'ward_id' => $wardOne->id,
            'reference_number' => 'PROP-M6-001',
            'status' => 'active',
        ]);
        $hidden = Property::query()->create([
            'municipality_id' => $wardTwo->municipality_id,
            'organization_id' => Organization::query()->where('municipality_id', $wardTwo->municipality_id)->value('id'),
            'ward_id' => $wardTwo->id,
            'reference_number' => 'PROP-M7-001',
            'status' => 'active',
        ]);
        Sanctum::actingAs($wardUser);

        $response = $this->getJson('/api/v1/properties');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'municipality_id', 'organization_id', 'ward_id']],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.per_page', 25);
        $data = $response->json('data');
        $this->assertContains($visible->id, array_column($data, 'id'));
        $this->assertNotContains($hidden->id, array_column($data, 'id'));
    }

    public function test_municipal_administrator_can_list_properties_across_assigned_municipality_wards(): void
    {
        [$municipality, $organization, $assignedWard] = $this->createMunicipalityContext('M9');
        $otherWard = Ward::query()->create([
            'municipality_id' => $municipality->id,
            'ward_number' => 2,
            'code' => 'WARD-M9-2',
            'name_en' => 'Ward M9-2',
            'name_ne' => 'वडा M9-2',
            'status' => 'active',
        ]);
        $admin = User::factory()->create();
        $admin->assignRole('Municipal Administrator');
        $this->assignWard($admin, $assignedWard);
        $property = Property::query()->create([
            'municipality_id' => $municipality->id,
            'organization_id' => $organization->id,
            'ward_id' => $otherWard->id,
            'reference_number' => 'PROP-M9-002',
            'status' => 'active',
        ]);
        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/properties');

        $response->assertOk();
        $this->assertContains($property->id, array_column($response->json('data'), 'id'));
    }

    public function test_assigned_user_without_property_permission_cannot_list_properties(): void
    {
        [, , $ward] = $this->createMunicipalityContext('M8');
        $user = User::factory()->create();
        $user->assignRole('Citizen');
        $this->assignWard($user, $ward);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/properties');

        $response->assertForbidden();
    }

    /**
     * @return array{Municipality, Organization, Ward}
     */
    private function createMunicipalityContext(string $code): array
    {
        $municipality = Municipality::query()->create([
            'code' => $code,
            'name_en' => "Municipality {$code}",
            'name_ne' => "नगरपालिका {$code}",
            'status' => 'active',
        ]);
        $type = OrganizationType::query()->create([
            'code' => "municipality-{$code}",
            'name_en' => 'Municipality',
            'name_ne' => 'नगरपालिका',
            'sort_order' => 1,
        ]);
        $organization = Organization::query()->create([
            'municipality_id' => $municipality->id,
            'organization_type_id' => $type->id,
            'code' => "ORG-{$code}",
            'name_en' => "Organization {$code}",
            'name_ne' => "संस्था {$code}",
            'status' => 'active',
        ]);
        $ward = Ward::query()->create([
            'municipality_id' => $municipality->id,
            'ward_number' => 1,
            'code' => "WARD-{$code}",
            'name_en' => "Ward {$code}",
            'name_ne' => "वडा {$code}",
            'status' => 'active',
        ]);

        return [$municipality, $organization, $ward];
    }

    private function assignWard(User $user, Ward $ward): void
    {
        UserWardAssignment::query()->create([
            'user_id' => $user->id,
            'ward_id' => $ward->id,
            'organization_id' => Organization::query()->where('municipality_id', $ward->municipality_id)->value('id'),
            'is_primary' => true,
            'effective_from' => now()->subDay()->toDateString(),
            'effective_to' => null,
            'assigned_by' => $user->id,
        ]);
    }
}
