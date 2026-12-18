<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuditLogger
{
    public function record(
        ?string $actorUserId,
        string $entityType,
        ?string $entityId,
        string $action,
        ?string $municipalityId = null,
        ?string $organizationId = null,
        ?string $wardId = null,
        ?array $metadata = null,
        ?string $ipAddress = null,
    ): void {
        if (! Schema::hasTable('audit_logs')) {
            return;
        }

        DB::table('audit_logs')->insert([
            'id' => (string) Str::uuid7(),
            'audit_event_id' => null,
            'actor_user_id' => $actorUserId,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'municipality_id' => $municipalityId,
            'organization_id' => $organizationId,
            'ward_id' => $wardId,
            'metadata' => $metadata === null ? null : json_encode($metadata),
            'ip_address' => $ipAddress,
            'occurred_at' => now(),
            'created_at' => now(),
        ]);
    }
}
