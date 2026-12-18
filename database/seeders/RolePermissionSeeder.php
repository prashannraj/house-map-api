<?php

namespace Database\Seeders;

use App\Models\Modules\Identity\Models\Permission;
use App\Models\Modules\Identity\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.activate', 'users.deactivate',
            'users.suspend', 'users.lock', 'users.unlock',
            'roles.view', 'roles.assign', 'permissions.view', 'permissions.assign',
            'organizations.view', 'organizations.create', 'organizations.update', 'organizations.assign',
            'wards.view', 'wards.create', 'wards.update', 'wards.assign',
            'citizens.view', 'citizens.create', 'citizens.update',
            'properties.view', 'properties.create', 'properties.update',
            'land-parcels.view', 'land-parcels.create', 'land-parcels.update',
            'buildings.view', 'buildings.create', 'buildings.update',
            'archives.view', 'archives.upload', 'archives.verify',
            'documents.view', 'documents.upload',
            'permits.view', 'permits.create', 'permits.review',
            'approvals.view', 'approvals.approve',
            'inspections.view', 'inspections.create', 'workflows.view',
            'spatial-features.view', 'gis.view',
            'reports.view', 'reports.export',
            'settings.view', 'settings.update',
            'audit_logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $rolePermissions = [
            'Super Admin' => $permissions,
            'Municipal Administrator' => [
                'users.view', 'users.create', 'users.update', 'users.activate', 'users.deactivate',
                'users.suspend', 'users.lock', 'users.unlock',
                'roles.view', 'roles.assign', 'permissions.view',
                'organizations.view', 'organizations.create', 'organizations.update', 'organizations.assign',
                'wards.view', 'wards.create', 'wards.update', 'wards.assign',
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'land-parcels.view', 'land-parcels.create', 'land-parcels.update',
                'buildings.view', 'buildings.create', 'buildings.update',
                'archives.view', 'archives.upload', 'archives.verify',
                'documents.view', 'documents.upload',
                'permits.view', 'permits.create', 'permits.review',
                'approvals.view', 'approvals.approve',
                'inspections.view', 'inspections.create',
                'workflows.view',
                'spatial-features.view', 'gis.view',
                'reports.view', 'reports.export',
                'settings.view', 'settings.update',
                'audit_logs.view',
            ],
            'Chief Administrative Officer' => [
                'users.view',
                'organizations.view', 'wards.view',
                'citizens.view',
                'properties.view', 'land-parcels.view',
                'buildings.view',
                'archives.view', 'documents.view',
                'permits.view', 'approvals.view', 'approvals.approve',
                'reports.view', 'reports.export',
                'audit_logs.view',
            ],
            'Department Head' => [
                'users.view',
                'organizations.view', 'wards.view',
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'land-parcels.view', 'land-parcels.create', 'land-parcels.update',
                'buildings.view', 'buildings.create', 'buildings.update',
                'archives.view', 'documents.view',
                'permits.view', 'approvals.view', 'approvals.approve',
                'reports.view',
            ],
            'Ward Administrator' => [
                'users.view',
                'wards.view',
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'land-parcels.view', 'land-parcels.create', 'land-parcels.update',
                'buildings.view', 'buildings.create', 'buildings.update',
                'archives.view', 'documents.view',
                'permits.view', 'approvals.view',
                'reports.view',
            ],
            'Archive Officer' => [
                'archives.view', 'archives.upload', 'archives.verify',
                'documents.view', 'documents.upload',
            ],
            'Data Entry Operator' => [
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'land-parcels.view', 'land-parcels.create', 'land-parcels.update',
                'buildings.view', 'buildings.create', 'buildings.update',
            ],
            'Technical Engineer' => [
                'properties.view',
                'land-parcels.view',
                'buildings.view', 'buildings.update',
                'approvals.view',
                'inspections.view', 'inspections.create',
            ],
            'Surveyor' => [
                'properties.view', 'properties.update',
                'land-parcels.view', 'land-parcels.update',
                'buildings.view',
                'reports.view',
            ],
            'Approval Officer' => [
                'properties.view',
                'land-parcels.view',
                'buildings.view',
                'approvals.view', 'approvals.approve',
            ],
            'Inspector' => [
                'inspections.view', 'inspections.create',
                'properties.view',
                'buildings.view',
                'reports.view',
            ],
            'Records Officer' => [
                'citizens.view', 'citizens.create', 'citizens.update',
                'properties.view', 'properties.create', 'properties.update',
                'documents.view', 'documents.upload',
                'archives.view',
            ],
            'Auditor' => [
                'citizens.view',
                'properties.view', 'land-parcels.view',
                'buildings.view',
                'archives.view', 'documents.view',
                'reports.view', 'reports.export',
                'audit_logs.view',
            ],
            'Citizen' => [],
        ];

        foreach ($rolePermissions as $roleName => $rolePermissionNames) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissionNames);
        }

        $this->command->info('Roles and permissions seeded successfully.');
    }
}