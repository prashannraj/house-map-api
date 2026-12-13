<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digitization_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('batch_number', 100)->nullable();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('status', 30);
            $table->timestampTz('started_at');
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();
            $table->index(['organization_id', 'ward_id', 'status']);
            $table->index(['status', 'started_at']);
        });

        Schema::create('digitization_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('batch_id')->constrained('digitization_batches')->cascadeOnDelete();
            $table->text('source_object_key')->nullable();
            $table->text('source_checksum')->nullable();
            $table->string('status', 30);
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->foreignUuid('archive_id')->nullable()->constrained('house_map_archives')->nullOnDelete();
            $table->foreignUuid('archive_version_id')->nullable()->constrained('archive_versions')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['batch_id', 'status']);
            $table->index('archive_id');
            $table->index('archive_version_id');
        });

        Schema::create('digitization_source_mappings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('job_id')->constrained('digitization_jobs')->cascadeOnDelete();
            $table->string('source_system', 100);
            $table->string('source_reference', 255);
            $table->string('target_entity_type', 100);
            $table->uuid('target_entity_id');
            $table->timestampTz('mapped_at');
            $table->decimal('confidence', 5, 4)->nullable();
            $table->timestampsTz();
            $table->unique(['job_id', 'source_system', 'source_reference', 'target_entity_type', 'target_entity_id']);
            $table->index(['source_system', 'source_reference']);
            $table->index(['target_entity_type', 'target_entity_id']);
        });

        Schema::create('digitization_errors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('job_id')->constrained('digitization_jobs')->cascadeOnDelete();
            $table->string('error_code', 100);
            $table->text('error_message');
            $table->jsonb('payload')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampsTz();
            $table->index(['job_id', 'occurred_at']);
            $table->index(['error_code', 'occurred_at']);
        });

        Schema::create('ocr_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_version_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 100);
            $table->string('model_identifier', 255)->nullable();
            $table->string('status', 30);
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->text('input_checksum')->nullable();
            $table->timestampsTz();
            $table->index(['document_version_id', 'status']);
            $table->index(['status', 'started_at']);
        });

        Schema::create('ocr_results', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ocr_job_id')->constrained()->cascadeOnDelete();
            $table->jsonb('raw_payload')->nullable();
            $table->jsonb('normalized_payload')->nullable();
            $table->text('result_checksum')->nullable();
            $table->timestampsTz();
            $table->index('ocr_job_id');
        });

        Schema::create('ocr_extracted_fields', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ocr_result_id')->constrained()->cascadeOnDelete();
            $table->string('field_name', 100);
            $table->text('field_value')->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->jsonb('bbox')->nullable();
            $table->boolean('is_canonical')->default(false);
            $table->timestampsTz();
            $table->index(['ocr_result_id', 'field_name']);
            $table->index(['ocr_result_id', 'is_canonical']);
        });

        Schema::create('ocr_human_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ocr_result_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('reviewer_user_id')->constrained('users')->restrictOnDelete();
            $table->string('review_status', 30);
            $table->jsonb('corrections')->nullable();
            $table->timestampTz('reviewed_at');
            $table->timestampsTz();
            $table->index(['ocr_result_id', 'review_status']);
            $table->index(['reviewer_user_id', 'reviewed_at']);
        });

        Schema::create('citizen_portal_preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('preferred_locale', 5)->default('en');
            $table->jsonb('notification_preferences')->nullable();
            $table->timestampsTz();
        });

        Schema::create('citizen_portal_drafts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->string('draft_type', 100);
            $table->jsonb('payload');
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();
            $table->index(['citizen_id', 'draft_type']);
            $table->index('expires_at');
        });

        Schema::create('citizen_portal_access_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('resource_type', 100)->nullable();
            $table->uuid('resource_id')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampsTz();
            $table->index(['citizen_id', 'occurred_at']);
            $table->index(['user_id', 'occurred_at']);
            $table->index(['resource_type', 'resource_id', 'occurred_at']);
        });

        Schema::create('public_verification_allowlists', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('subject_type', 100);
            $table->uuid('subject_id');
            $table->jsonb('allowed_fields');
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['subject_type', 'subject_id', 'effective_from']);
            $table->index(['municipality_id', 'effective_to']);
        });

        Schema::create('public_verification_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('token_hash', 64)->unique();
            $table->string('subject_type', 100);
            $table->uuid('subject_id');
            $table->foreignUuid('allowlist_id')->constrained('public_verification_allowlists')->restrictOnDelete();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampTz('revoked_at')->nullable();
            $table->timestampsTz();
            $table->index(['subject_type', 'subject_id']);
            $table->index('allowlist_id');
            $table->index('expires_at');
            $table->index('revoked_at');
        });

        Schema::create('public_verification_access_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('token_id')->nullable()->constrained('public_verification_tokens')->nullOnDelete();
            $table->string('subject_type', 100);
            $table->uuid('subject_id');
            $table->string('outcome', 50);
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('accessed_at');
            $table->timestampsTz();
            $table->index(['token_id', 'accessed_at']);
            $table->index(['subject_type', 'subject_id', 'accessed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_verification_access_logs');
        Schema::dropIfExists('public_verification_tokens');
        Schema::dropIfExists('public_verification_allowlists');
        Schema::dropIfExists('citizen_portal_access_logs');
        Schema::dropIfExists('citizen_portal_drafts');
        Schema::dropIfExists('citizen_portal_preferences');
        Schema::dropIfExists('ocr_human_reviews');
        Schema::dropIfExists('ocr_extracted_fields');
        Schema::dropIfExists('ocr_results');
        Schema::dropIfExists('ocr_jobs');
        Schema::dropIfExists('digitization_errors');
        Schema::dropIfExists('digitization_source_mappings');
        Schema::dropIfExists('digitization_jobs');
        Schema::dropIfExists('digitization_batches');
    }
};
