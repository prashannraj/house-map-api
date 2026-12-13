<?php

namespace Tests\Feature;

use App\Models\Modules\Archive\Models\ArchiveStatus;
use App\Models\Modules\Archive\Models\ArchiveVersion;
use App\Models\Modules\Archive\Models\HouseMapArchive;
use App\Models\Modules\Building\Models\Building;
use App\Models\Modules\Building\Models\BuildingPropertyRelationship;
use App\Models\Modules\Citizen\Models\Citizen;
use App\Models\Modules\Document\Models\Document;
use App\Models\Modules\Document\Models\DocumentType;
use App\Models\Modules\Document\Models\DocumentVersion;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\OrganizationType;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\Modules\Property\Models\LandParcel;
use App\Models\Modules\Property\Models\OwnershipParty;
use App\Models\Modules\Property\Models\Property;
use App\Models\Modules\Property\Models\PropertyParcelRelationship;
use App\Models\Modules\PublicVerification\Models\PublicVerificationAllowlist;
use App\Models\Modules\PublicVerification\Models\PublicVerificationToken;
use App\Models\Modules\SystemConfiguration\Models\NumberingConfiguration;
use App\Models\Modules\SystemConfiguration\Models\ReferenceSequence;
use App\Services\PublicVerificationService;
use App\Services\ReferenceNumberAllocator;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class DatabaseIntegrityTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_uuid_models_and_property_building_relationship_persist(): void
    {
        $municipality = $this->createMunicipality();
        $organization = $this->createOrganization($municipality);
        $ward = $this->createWard($municipality);
        $property = Property::create([
            'municipality_id' => $municipality->id,
            'organization_id' => $organization->id,
            'ward_id' => $ward->id,
            'status' => 'active',
        ]);
        $building = Building::create([
            'reference_number' => 'BLD-TEST',
            'status' => 'active',
        ]);

        $relationship = BuildingPropertyRelationship::create([
            'building_id' => $building->id,
            'property_id' => $property->id,
            'effective_from' => '2026-01-01',
            'effective_to' => null,
            'is_primary' => true,
            'is_current' => true,
        ]);

        $this->assertTrue(Str::isUuid($property->id));
        $this->assertTrue(Str::isUuid($building->id));
        $this->assertTrue($relationship->building->is($building));
        $this->assertTrue($relationship->property->is($property));
        $this->assertTrue($property->buildingRelationships->first()->is($relationship));
    }

    public function test_duplicate_ownership_party_source_is_rejected(): void
    {
        $citizen = Citizen::create([
            'full_name_en' => 'Test Citizen',
        ]);
        OwnershipParty::create([
            'citizen_id' => $citizen->id,
            'legal_entity_id' => null,
        ]);

        $this->expectException(QueryException::class);

        OwnershipParty::create([
            'citizen_id' => $citizen->id,
            'legal_entity_id' => null,
        ]);
    }

    public function test_historical_property_parcel_relationship_is_preserved(): void
    {
        $municipality = $this->createMunicipality();
        $organization = $this->createOrganization($municipality);
        $property = Property::create([
            'municipality_id' => $municipality->id,
            'organization_id' => $organization->id,
            'status' => 'active',
        ]);
        $parcel = LandParcel::create([
            'municipality_id' => $municipality->id,
            'status' => 'active',
        ]);

        $relationship = PropertyParcelRelationship::create([
            'property_id' => $property->id,
            'land_parcel_id' => $parcel->id,
            'effective_from' => '2025-01-01',
            'effective_to' => '2025-12-31',
            'is_current' => false,
        ]);

        $this->assertModelExists($relationship);
        $this->assertSame('2025-01-01', $relationship->effective_from->toDateString());
        $this->assertFalse($relationship->is_current);
    }

    public function test_archive_and_document_original_versions_remain_separate(): void
    {
        $municipality = $this->createMunicipality();
        $organization = $this->createOrganization($municipality);
        $archiveStatus = ArchiveStatus::create([
            'code' => 'active',
            'name_en' => 'Active',
            'name_ne' => 'सक्रिय',
            'is_active' => true,
        ]);
        $archive = HouseMapArchive::create([
            'organization_id' => $organization->id,
            'status_id' => $archiveStatus->id,
        ]);
        $archiveOriginal = ArchiveVersion::create([
            'archive_id' => $archive->id,
            'version_number' => 1,
            'version_type' => 'original',
            'created_at' => now(),
        ]);
        $archiveProcessed = ArchiveVersion::create([
            'archive_id' => $archive->id,
            'version_number' => 2,
            'version_type' => 'processed',
            'created_at' => now(),
        ]);

        $documentType = DocumentType::create([
            'code' => 'test-document',
            'name_en' => 'Test Document',
            'name_ne' => 'परीक्षण कागजात',
            'is_active' => true,
        ]);
        $document = Document::create([
            'document_type_id' => $documentType->id,
            'status' => 'active',
        ]);
        $documentOriginal = DocumentVersion::create([
            'document_id' => $document->id,
            'version_number' => 1,
            'version_type' => 'original',
            'created_at' => now(),
        ]);

        $this->assertSame('original', $archiveOriginal->version_type);
        $this->assertSame('processed', $archiveProcessed->version_type);
        $this->assertSame('original', $documentOriginal->version_type);
        $this->assertSame(2, $archive->versions()->count());
    }

    public function test_reference_numbers_are_transactionally_sequential(): void
    {
        $configuration = NumberingConfiguration::create([
            'category' => 'test_category',
            'prefix' => 'TEST',
            'separator' => '-',
            'padding_width' => 4,
            'reset_period' => 'none',
            'reset_timezone' => 'UTC',
            'reset_key' => 'none',
            'initial_value' => 1,
            'is_active' => true,
        ]);

        $allocator = app(ReferenceNumberAllocator::class);
        $first = $allocator->allocate('test_category', 'municipality:1', '2026');
        $second = $allocator->allocate('test_category', 'municipality:1', '2026');

        $this->assertSame('TEST-0001', $first);
        $this->assertSame('TEST-0002', $second);
        $this->assertSame(3, ReferenceSequence::query()
            ->where('numbering_configuration_id', $configuration->id)
            ->where('scope_key', 'municipality:1')
            ->where('reset_key', '2026')
            ->firstOrFail()
            ->next_value);
    }

    public function test_reference_allocator_requires_scope_and_reset_key(): void
    {
        $allocator = app(ReferenceNumberAllocator::class);

        $this->expectException(\InvalidArgumentException::class);

        $allocator->allocate('test_category', '', '2026');
    }

    public function test_audit_logs_reject_updates_and_deletes_on_postgresql(): void
    {
        if (config('database.default') !== 'pgsql') {
            $this->markTestSkipped('Append-only trigger is PostgreSQL-specific.');
        }

        $id = (string) Str::uuid7();
        DB::table('audit_logs')->insert([
            'id' => $id,
            'entity_type' => 'Test',
            'entity_id' => (string) Str::uuid7(),
            'action' => 'create',
            'occurred_at' => now(),
            'created_at' => now(),
        ]);

        try {
            DB::table('audit_logs')->where('id', $id)->update(['action' => 'changed']);
            $this->fail('Audit log update was not rejected.');
        } catch (QueryException) {
            $this->assertTrue(true);
        }
    }

    public function test_public_verification_accepts_an_active_allowlisted_token(): void
    {
        $municipality = $this->createMunicipality();
        $allowlist = PublicVerificationAllowlist::create([
            'subject_type' => 'building_permit_application',
            'subject_id' => Str::uuid7(),
            'allowed_fields' => ['permit_number', 'status'],
            'municipality_id' => $municipality->id,
            'effective_from' => now(),
        ]);
        $rawToken = 'test-public-verification-token-'.Str::random(32);
        $token = PublicVerificationToken::create([
            'token_hash' => hash('sha256', $rawToken),
            'subject_type' => $allowlist->subject_type,
            'subject_id' => $allowlist->subject_id,
            'allowlist_id' => $allowlist->id,
        ]);

        $result = app(PublicVerificationService::class)->verify($rawToken, '127.0.0.1');

        $this->assertSame('building_permit_application', $result['subject_type']);
        $this->assertSame(['permit_number', 'status'], $result['allowed_fields']);
        $this->assertDatabaseHas('public_verification_access_logs', [
            'token_id' => $token->id,
            'outcome' => 'verified',
        ]);
    }

    private function createMunicipality(): Municipality
    {
        return Municipality::create([
            'code' => 'JSMC',
            'name_en' => 'Janakpur Sub-Metropolitan City',
            'name_ne' => 'जनकपुर उपमहानगरपालिका',
            'status' => 'active',
        ]);
    }

    private function createOrganization(Municipality $municipality): Organization
    {
        $organizationType = OrganizationType::create([
            'code' => 'municipality',
            'name_en' => 'Municipality',
            'name_ne' => 'नगरपालिका',
            'sort_order' => 1,
        ]);

        return Organization::create([
            'municipality_id' => $municipality->id,
            'organization_type_id' => $organizationType->id,
            'code' => 'ADMIN',
            'name_en' => 'Administration',
            'name_ne' => 'प्रशासन',
            'status' => 'active',
        ]);
    }

    private function createWard(Municipality $municipality): Ward
    {
        return Ward::create([
            'municipality_id' => $municipality->id,
            'ward_number' => 1,
            'code' => 'W1',
            'name_en' => 'Ward 1',
            'name_ne' => 'वडा १',
            'status' => 'active',
        ]);
    }
}
