<?php

namespace Tests\Feature;

use App\Models\Modules\HumanResource\Models\Department;
use App\Models\Modules\HumanResource\Models\Employee;
use App\Models\Modules\HumanResource\Models\EmployeeStatus;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\OrganizationType;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FoundationModelsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_foundation_models_persist_uuid_relationships(): void
    {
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

        $organizationType = OrganizationType::create([
            'code' => 'municipality',
            'name_en' => 'Municipality',
            'name_ne' => 'नगरपालिका',
            'sort_order' => 1,
        ]);

        $organization = Organization::create([
            'municipality_id' => $municipality->id,
            'organization_type_id' => $organizationType->id,
            'code' => 'ADMIN',
            'name_en' => 'Administration',
            'name_ne' => 'प्रशासन',
            'status' => 'active',
        ]);

        $department = Department::create([
            'organization_id' => $organization->id,
            'code' => 'IT',
            'name_en' => 'Information Technology',
            'name_ne' => 'सूचना प्रविधि',
            'status' => 'active',
        ]);

        $employeeStatus = EmployeeStatus::create([
            'code' => 'active',
            'name_en' => 'Active',
            'name_ne' => 'सक्रिय',
            'is_active' => true,
        ]);

        $employee = Employee::create([
            'employee_number' => 'EMP-001',
            'status_id' => $employeeStatus->id,
            'full_name_en' => 'Test Employee',
            'full_name_ne' => 'परीक्षण कर्मचारी',
        ]);

        $this->assertTrue(Str::isUuid($municipality->id));
        $this->assertTrue($ward->municipality->is($municipality));
        $this->assertTrue($organization->municipality->is($municipality));
        $this->assertTrue($department->organization->is($organization));
        $this->assertTrue($employee->status->is($employeeStatus));
        $this->assertModelExists($employee);
    }
}
