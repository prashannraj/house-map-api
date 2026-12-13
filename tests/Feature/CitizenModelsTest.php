<?php

namespace Tests\Feature;

use App\Models\Modules\Citizen\Models\Citizen;
use App\Models\Modules\Citizen\Models\CitizenAddress;
use App\Models\Modules\Citizen\Models\CitizenContact;
use App\Models\Modules\Citizen\Models\CitizenDocument;
use App\Models\Modules\Citizen\Models\CitizenIdentityReference;
use App\Models\Modules\Citizen\Models\CitizenPortalAccessLog;
use App\Models\Modules\Citizen\Models\CitizenPortalDraft;
use App\Models\Modules\Citizen\Models\CitizenPortalPreference;
use App\Models\Modules\Citizen\Models\CitizenStatus;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CitizenModelsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_citizen_model_relationships_and_casts(): void
    {
        $status = CitizenStatus::create([
            'code' => 'active',
            'name_en' => 'Active',
            'name_ne' => 'सक्रिय',
            'is_active' => true,
        ]);
        $citizen = Citizen::create([
            'status_id' => $status->id,
            'full_name_en' => 'Test Citizen',
            'full_name_ne' => 'परीक्षण नागरिक',
            'date_of_birth' => '1990-01-02',
        ]);
        $municipality = Municipality::create([
            'code' => 'JSMC',
            'name_en' => 'Janakpur Sub-Metropolitan City',
            'name_ne' => 'जनकपुर उपमहानगरपालिका',
            'status' => 'active',
        ]);
        $ward = Ward::create([
            'municipality_id' => $municipality->id,
            'ward_number' => 1,
            'code' => 'W1',
            'name_en' => 'Ward 1',
            'name_ne' => 'वडा १',
            'status' => 'active',
        ]);

        $address = CitizenAddress::create([
            'citizen_id' => $citizen->id,
            'address_type' => 'residential',
            'address_en' => 'Test Address',
            'municipality_id' => $municipality->id,
            'ward_id' => $ward->id,
            'is_primary' => true,
        ]);
        $contact = CitizenContact::create([
            'citizen_id' => $citizen->id,
            'contact_type' => 'phone',
            'value' => '9800000000',
            'is_primary' => true,
        ]);
        $identity = CitizenIdentityReference::create([
            'citizen_id' => $citizen->id,
            'reference_type' => 'national_id',
            'reference_value' => 'TEST-NATIONAL-ID',
            'metadata' => ['source' => 'test'],
        ]);
        $document = CitizenDocument::create([
            'citizen_id' => $citizen->id,
            'document_type' => 'identity',
            'reference_number' => 'DOC-TEST',
            'metadata' => ['source' => 'test'],
        ]);

        $this->assertTrue(Str::isUuid($citizen->id));
        $this->assertSame('1990-01-02', $citizen->date_of_birth->toDateString());
        $this->assertTrue($citizen->status->is($status));
        $this->assertTrue($citizen->addresses->first()->is($address));
        $this->assertTrue($address->ward->is($ward));
        $this->assertTrue($citizen->contacts->first()->is($contact));
        $this->assertTrue($citizen->identityReferences->first()->is($identity));
        $this->assertTrue($citizen->documents->first()->is($document));
        $this->assertSame('test', $identity->metadata['source']);
    }

    public function test_citizen_soft_delete_and_portal_relationships(): void
    {
        $citizen = Citizen::create([
            'full_name_en' => 'Portal Citizen',
        ]);
        $preference = CitizenPortalPreference::create([
            'citizen_id' => $citizen->id,
            'preferred_locale' => 'ne',
            'notification_preferences' => ['email' => true],
        ]);
        $draft = CitizenPortalDraft::create([
            'citizen_id' => $citizen->id,
            'draft_type' => 'permit',
            'payload' => ['step' => 1],
            'expires_at' => '2026-12-31 23:59:59',
        ]);
        $accessLog = CitizenPortalAccessLog::create([
            'citizen_id' => $citizen->id,
            'action' => 'view',
            'resource_type' => 'permit',
            'resource_id' => Str::uuid7(),
            'occurred_at' => now(),
        ]);

        $this->assertTrue($preference->citizen->is($citizen));
        $this->assertTrue($draft->citizen->is($citizen));
        $this->assertTrue($accessLog->citizen->is($citizen));
        $this->assertTrue($citizen->portalPreference->is($preference));
        $this->assertTrue($citizen->portalDrafts->first()->is($draft));
        $this->assertTrue($citizen->portalAccessLogs->first()->is($accessLog));

        $citizen->delete();

        $this->assertModelExists($citizen);
        $this->assertNotNull($citizen->deleted_at);
        $this->assertNull(Citizen::find($citizen->id));
        $this->assertNotNull(Citizen::withTrashed()->find($citizen->id));
    }
}
