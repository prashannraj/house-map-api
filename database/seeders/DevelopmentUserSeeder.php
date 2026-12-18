<?php

namespace Database\Seeders;

use App\Models\Modules\Identity\Models\UserStatus;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\OrganizationType;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\Modules\Organization\Models\UserOrganizationAssignment;
use App\Models\Modules\Organization\Models\UserWardAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DevelopmentUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! App::environment(['local', 'testing'])) {
            $this->command->warn('DevelopmentUserSeeder refused to run: not in local/testing environment.');
            return;
        }

        $activeStatus = UserStatus::query()->where('code', 'active')->firstOrFail();

        $municipalityA = Municipality::query()->firstOrCreate(
            ['code' => 'MUN-A'],
            ['id' => Str::uuid7(), 'name_en' => 'Municipality A', 'name_ne' => 'नगरपालिका A', 'status' => 'active']
        );
        $municipalityB = Municipality::query()->firstOrCreate(
            ['code' => 'MUN-B'],
            ['id' => Str::uuid7(), 'name_en' => 'Municipality B', 'name_ne' => 'नगरपालिका B', 'status' => 'active']
        );

        $orgType = OrganizationType::query()->firstOrCreate(
            ['code' => 'municipal-office'],
            ['id' => Str::uuid7(), 'name_en' => 'Municipal Office', 'name_ne' => 'नगरपालिका कार्यालय', 'sort_order' => 1]
        );

        $orgA1 = Organization::query()->firstOrCreate(
            ['municipality_id' => $municipalityA->id, 'code' => 'ORG-A1'],
            ['id' => Str::uuid7(), 'organization_type_id' => $orgType->id, 'name_en' => 'Municipality A - Main Office', 'name_ne' => 'नगरपालिका A - मुख्य कार्यालय', 'status' => 'active']
        );
        $orgA2 = Organization::query()->firstOrCreate(
            ['municipality_id' => $municipalityA->id, 'code' => 'ORG-A2'],
            ['id' => Str::uuid7(), 'organization_type_id' => $orgType->id, 'name_en' => 'Municipality A - Ward Office 1', 'name_ne' => 'नगरपालिका A - वडा कार्यालय १', 'status' => 'active']
        );
        $orgB1 = Organization::query()->firstOrCreate(
            ['municipality_id' => $municipalityB->id, 'code' => 'ORG-B1'],
            ['id' => Str::uuid7(), 'organization_type_id' => $orgType->id, 'name_en' => 'Municipality B - Main Office', 'name_ne' => 'नगरपालिका B - मुख्य कार्यालय', 'status' => 'active']
        );

        $wardA1 = Ward::query()->firstOrCreate(
            ['municipality_id' => $municipalityA->id, 'ward_number' => 1],
            ['id' => Str::uuid7(), 'code' => 'WARD-A1', 'name_en' => 'Ward 1', 'name_ne' => 'वडा १', 'status' => 'active']
        );
        $wardA2 = Ward::query()->firstOrCreate(
            ['municipality_id' => $municipalityA->id, 'ward_number' => 2],
            ['id' => Str::uuid7(), 'code' => 'WARD-A2', 'name_en' => 'Ward 2', 'name_ne' => 'वडा २', 'status' => 'active']
        );
        $wardB1 = Ward::query()->firstOrCreate(
            ['municipality_id' => $municipalityB->id, 'ward_number' => 1],
            ['id' => Str::uuid7(), 'code' => 'WARD-B1', 'name_en' => 'Ward 1', 'name_ne' => 'वडा १', 'status' => 'active']
        );

        $password = Hash::make('password123');

        $createUser = function (string $email, string $name, array $roles, ?string $statusId = null) use ($password, $activeStatus): User {
            $user = User::query()->firstOrCreate(
                ['email' => $email],
                ['id' => Str::uuid7(), 'name' => $name, 'password' => $password, 'status_id' => $statusId ?? $activeStatus->id, 'email_verified_at' => now()]
            );
            if ($roles) $user->syncRoles($roles);
            $user->profile()->firstOrCreate(['user_id' => $user->id, 'preferred_locale' => 'en']);
            return $user;
        };

        $assignWard = function (User $user, Ward $ward, ?Organization $org = null, bool $isPrimary = true) {
            UserWardAssignment::query()->firstOrCreate(
                ['user_id' => $user->id, 'ward_id' => $ward->id, 'organization_id' => $org?->id],
                ['id' => Str::uuid7(), 'is_primary' => $isPrimary, 'effective_from' => now()->subDay()->toDateString(), 'effective_to' => null, 'assigned_by' => $user->id]
            );
        };

        $assignOrg = function (User $user, Organization $org, ?Ward $ward = null) {
            UserOrganizationAssignment::query()->firstOrCreate(
                ['user_id' => $user->id, 'organization_id' => $org->id],
                ['id' => Str::uuid7(), 'ward_id' => $ward?->id, 'effective_from' => now()->subDay()->toDateString(), 'effective_to' => null, 'assigned_by' => $user->id]
            );
        };

        $adminA = $createUser('admin.test@example.test', 'Municipal Admin A', ['Municipal Administrator']);
        $assignOrg($adminA, $orgA1);
        $assignWard($adminA, $wardA1, $orgA1);
        $assignWard($adminA, $wardA2, $orgA1);

        $orgAdminA = $createUser('orgadmin.test@example.test', 'Org Admin A1', ['Department Head']);
        $assignOrg($orgAdminA, $orgA1);
        $assignWard($orgAdminA, $wardA1, $orgA1);

        $wardUser1 = $createUser('ward1.test@example.test', 'Ward User 1', ['Ward Administrator']);
        $assignOrg($wardUser1, $orgA1);
        $assignWard($wardUser1, $wardA1, $orgA1);

        $wardUser2 = $createUser('ward2.test@example.test', 'Ward User 2', ['Ward Administrator']);
        $assignOrg($wardUser2, $orgA1);
        $assignWard($wardUser2, $wardA2, $orgA1);

        $officerA = $createUser('officer.test@example.test', 'Department Officer A2', ['Data Entry Operator']);
        $assignOrg($officerA, $orgA2);
        $assignWard($officerA, $wardA1, $orgA2);

        $reviewerA = $createUser('reviewer.test@example.test', 'Technical Reviewer A', ['Technical Engineer']);
        $assignOrg($reviewerA, $orgA1);
        $assignWard($reviewerA, $wardA1, $orgA1);

        $archiveA = $createUser('archive.test@example.test', 'Archive Officer A', ['Archive Officer']);
        $assignOrg($archiveA, $orgA1);
        $assignWard($archiveA, $wardA1, $orgA1);

        $recordsA = $createUser('records.test@example.test', 'Records Officer A', ['Records Officer']);
        $assignOrg($recordsA, $orgA1);
        $assignWard($recordsA, $wardA1, $orgA1);

        $inspectorA = $createUser('inspector.test@example.test', 'Inspector A', ['Inspector']);
        $assignOrg($inspectorA, $orgA1);
        $assignWard($inspectorA, $wardA1, $orgA1);

        $citizenA = $createUser('citizen.test@example.test', 'Test Citizen A', ['Citizen']);
        $assignOrg($citizenA, $orgA1);
        $assignWard($citizenA, $wardA1, $orgA1);

        $adminB = $createUser('admin-b.test@example.test', 'Municipal Admin B', ['Municipal Administrator']);
        $assignOrg($adminB, $orgB1);
        $assignWard($adminB, $wardB1, $orgB1);

        $wardUserB = $createUser('ward-b.test@example.test', 'Ward User B', ['Ward Administrator']);
        $assignOrg($wardUserB, $orgB1);
        $assignWard($wardUserB, $wardB1, $orgB1);

        $this->command->info('Development test users created with municipality/ward assignments.');
        $this->command->info('Municipality A: ' . $municipalityA->code . ' (' . $municipalityA->name_en . ')');
        $this->command->info('Municipality B: ' . $municipalityB->code . ' (' . $municipalityB->name_en . ')');
        $this->command->info('Default password for all users: password123');
    }
}