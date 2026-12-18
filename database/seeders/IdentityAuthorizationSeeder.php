<?php

namespace Database\Seeders;

use App\Models\Modules\Identity\Models\Permission;
use App\Models\Modules\Identity\Models\Role;
use Illuminate\Database\Seeder;

class IdentityAuthorizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.activate', 'users.deactivate',
            'users.suspend', 'users.unlock', 'users.lock',
            'roles.view', 'roles.assign', 'permissions.view', 'permissions.assign',
            'organizations.view', 'organizations.assign',
            'wards.view', 'wards.assign',
            'citizens.view', 'citizens.create', 'citizens.update',
            'properties.view', 'properties.create', 'properties.update',
            'buildings.view', 'buildings.create', 'buildings.update',
            'archives.view', 'archives.upload', 'archives.verify',
            'documents.view', 'documents.upload',
            'approvals.view', 'approvals.approve',
            'reports.view', 'reports.export',
            'audit_logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $rolePermissions = [
            'Super Admin' => $permissions,
            'Municipal Administrator' => [
                'users.view', 'users.create', 'users.update', 'users.activate', 'users.deactivate',
                'users.suspend', 'users.unlock', 'users.lock',
                'roles.view', 'roles.assign', 'permissions.view',
                'organizations.view', 'organizations.assign', 'wards.view', 'wards.assign',
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'buildings.view', 'buildings.create', 'buildings.update',
                'archives.view', 'archives.upload', 'archives.verify',
                'documents.view', 'documents.upload',
                'approvals.view', 'approvals.approve',
                'reports.view', 'reports.export', 'audit_logs.view',
            ],
            'Chief Administrative Officer' => [
                'users.view', 'organizations.view', 'wards.view', 'citizens.view',
                'properties.view', 'buildings.view', 'archives.view', 'documents.view',
                'approvals.view', 'approvals.approve', 'reports.view', 'audit_logs.view',
            ],
            'Department Head' => [
                'users.view', 'citizens.view', 'properties.view', 'buildings.view',
                'archives.view', 'documents.view', 'approvals.view', 'approvals.approve', 'reports.view',
            ],
            'Ward Administrator' => [
                'users.view', 'wards.view', 'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'buildings.view', 'buildings.create', 'buildings.update',
                'archives.view', 'documents.view', 'approvals.view', 'reports.view',
            ],
            'Archive Officer' => [
                'archives.view', 'archives.upload', 'archives.verify', 'documents.view', 'documents.upload',
            ],
            'Data Entry Operator' => [
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'buildings.view', 'buildings.create', 'buildings.update',
            ],
            'Technical Engineer' => [
                'properties.view', 'buildings.view', 'buildings.update', 'approvals.view',
            ],
            'Surveyor' => [
                'properties.view', 'properties.update', 'buildings.view', 'reports.view',
            ],
            'Approval Officer' => [
                'properties.view', 'buildings.view', 'approvals.view', 'approvals.approve',
            ],
            'Auditor' => [
                'citizens.view', 'properties.view', 'buildings.view', 'archives.view',
                'documents.view', 'reports.view', 'reports.export', 'audit_logs.view',
            ],
            'Citizen' => [],
        ];

        foreach ($rolePermissions as $roleName => $rolePermissionNames) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissionNames);
        }
    }
}
