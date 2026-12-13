<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 100)->unique();
            $table->string('name_en');
            $table->string('name_ne')->nullable();
            $table->jsonb('parameter_schema')->nullable();
            $table->string('query_version', 50);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('report_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('report_definition_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('requested_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->jsonb('parameters')->nullable();
            $table->string('status', 30);
            $table->timestampTz('started_at');
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();
            $table->index(['report_definition_id', 'started_at']);
            $table->index(['requested_by_user_id', 'started_at']);
            $table->index(['municipality_id', 'organization_id', 'ward_id']);
        });

        Schema::create('report_artifacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('report_run_id')->constrained()->cascadeOnDelete();
            $table->string('format', 30);
            $table->string('object_bucket', 255);
            $table->text('object_key');
            $table->text('object_version_id')->nullable();
            $table->unsignedBigInteger('row_count')->nullable();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();
            $table->unique(['object_bucket', 'object_key', 'object_version_id']);
            $table->index('expires_at');
        });

        Schema::create('audit_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 100)->unique();
            $table->text('description')->nullable();
            $table->timestampsTz();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('audit_event_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('entity_type', 100);
            $table->uuid('entity_id')->nullable();
            $table->string('action', 100);
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->jsonb('metadata')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampTz('created_at');
            $table->index(['entity_type', 'entity_id', 'occurred_at']);
            $table->index(['actor_user_id', 'occurred_at']);
            $table->index(['organization_id', 'occurred_at']);
            $table->index(['ward_id', 'occurred_at']);
        });

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 100);
            $table->string('channel', 30);
            $table->string('name_en');
            $table->string('name_ne')->nullable();
            $table->text('subject_template')->nullable();
            $table->text('body_template');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->unique(['code', 'channel']);
        });

        Schema::create('notification_recipients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('template_id')->constrained('notification_templates')->restrictOnDelete();
            $table->string('recipient_type', 30);
            $table->foreignUuid('recipient_citizen_id')->nullable()->constrained('citizens')->nullOnDelete();
            $table->foreignUuid('recipient_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('recipient_address')->nullable();
            $table->text('rendered_subject')->nullable();
            $table->text('rendered_body');
            $table->timestampTz('scheduled_at');
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->timestampsTz();
            $table->index(['template_id', 'scheduled_at']);
            $table->index(['recipient_citizen_id', 'scheduled_at']);
            $table->index(['recipient_user_id', 'scheduled_at']);
        });

        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('recipient_id')->constrained('notification_recipients')->cascadeOnDelete();
            $table->string('provider', 100);
            $table->string('status', 30);
            $table->unsignedSmallInteger('attempt_count')->default(1);
            $table->text('provider_message_id')->nullable();
            $table->timestampTz('attempted_at');
            $table->timestampTz('delivered_at')->nullable();
            $table->text('error_code')->nullable();
            $table->timestampsTz();
            $table->index(['recipient_id', 'attempted_at']);
            $table->index(['status', 'attempted_at']);
        });

        Schema::create('external_systems', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 100)->unique();
            $table->string('name');
            $table->text('base_uri')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['status', 'deleted_at']);
        });

        Schema::create('api_clients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('public_identifier', 255);
            $table->text('credential_reference')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['external_system_id', 'public_identifier']);
            $table->index(['external_system_id', 'status']);
        });

        Schema::create('api_access_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('api_client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('route', 255);
            $table->string('method', 10);
            $table->smallInteger('status_code');
            $table->string('request_id', 100)->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampsTz();
            $table->index(['api_client_id', 'occurred_at']);
            $table->index('request_id');
            $table->index(['occurred_at']);
        });

        Schema::create('webhook_endpoints', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained()->cascadeOnDelete();
            $table->text('url');
            $table->jsonb('event_codes');
            $table->text('secret_reference');
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['external_system_id', 'url']);
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('endpoint_id')->constrained('webhook_endpoints')->cascadeOnDelete();
            $table->string('event_code', 100);
            $table->text('payload_checksum')->nullable();
            $table->string('status', 30);
            $table->unsignedSmallInteger('attempt_count')->default(1);
            $table->timestampTz('attempted_at');
            $table->timestampTz('delivered_at')->nullable();
            $table->smallInteger('response_status')->nullable();
            $table->timestampsTz();
            $table->index(['endpoint_id', 'attempted_at']);
            $table->index(['event_code', 'attempted_at']);
            $table->index(['status', 'attempted_at']);
        });

        Schema::create('integration_sync_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained()->cascadeOnDelete();
            $table->string('sync_type', 100);
            $table->string('status', 30);
            $table->timestampTz('started_at');
            $table->timestampTz('completed_at')->nullable();
            $table->unsignedBigInteger('imported_count')->default(0);
            $table->unsignedBigInteger('rejected_count')->default(0);
            $table->jsonb('error_summary')->nullable();
            $table->timestampsTz();
            $table->index(['external_system_id', 'sync_type', 'started_at']);
            $table->index(['status', 'started_at']);
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('scope_type', 100);
            $table->uuid('scope_id')->nullable();
            $table->string('key', 100);
            $table->jsonb('value');
            $table->string('value_type', 30);
            $table->boolean('is_encrypted')->default(false);
            $table->timestampsTz();
            $table->unique(['scope_type', 'scope_id', 'key']);
        });

        Schema::create('system_setting_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('setting_id')->constrained('system_settings')->cascadeOnDelete();
            $table->jsonb('previous_value')->nullable();
            $table->jsonb('new_value')->nullable();
            $table->foreignUuid('changed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('changed_at');
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index(['setting_id', 'changed_at']);
        });

        Schema::create('numbering_configurations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('category', 100);
            $table->string('prefix', 50)->nullable();
            $table->string('separator', 10)->nullable();
            $table->unsignedSmallInteger('padding_width')->default(1);
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reset_period', 30);
            $table->string('reset_timezone', 50);
            $table->string('reset_key', 20);
            $table->unsignedBigInteger('initial_value')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('effective_from')->nullable();
            $table->timestampTz('effective_to')->nullable();
            $table->timestampsTz();
            $table->index(['category', 'is_active']);
            $table->index(['municipality_id', 'organization_id', 'ward_id']);
        });

        Schema::create('reference_sequences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('numbering_configuration_id')->constrained()->cascadeOnDelete();
            $table->string('scope_key', 255);
            $table->string('reset_key', 50);
            $table->unsignedBigInteger('next_value');
            $table->timestampsTz();
            $table->unique(['numbering_configuration_id', 'scope_key', 'reset_key']);
        });

        Schema::create('localization_strings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('namespace', 100);
            $table->string('key', 100);
            $table->string('locale', 10);
            $table->text('text');
            $table->timestampsTz();
            $table->unique(['namespace', 'key', 'locale']);
        });

        Schema::create('system_feature_flags', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('key', 100);
            $table->string('scope_type', 100);
            $table->uuid('scope_id')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['key', 'scope_type', 'scope_id', 'effective_from']);
            $table->index(['key', 'is_enabled']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_feature_flags');
        Schema::dropIfExists('localization_strings');
        Schema::dropIfExists('reference_sequences');
        Schema::dropIfExists('numbering_configurations');
        Schema::dropIfExists('system_setting_histories');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('integration_sync_runs');
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('webhook_endpoints');
        Schema::dropIfExists('api_access_logs');
        Schema::dropIfExists('api_clients');
        Schema::dropIfExists('external_systems');
        Schema::dropIfExists('notification_deliveries');
        Schema::dropIfExists('notification_recipients');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('report_artifacts');
        Schema::dropIfExists('report_runs');
        Schema::dropIfExists('report_definitions');
    }
};
