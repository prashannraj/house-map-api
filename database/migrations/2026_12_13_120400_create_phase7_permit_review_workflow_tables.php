<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permit_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('permit_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('building_permit_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('permit_number', 100)->nullable();
            $table->foreignUuid('permit_type_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('status_id')->constrained('permit_statuses')->restrictOnDelete();
            $table->foreignUuid('citizen_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('legal_entity_id')->nullable()->constrained('legal_entities')->restrictOnDelete();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('building_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->timestampTz('submitted_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['organization_id', 'ward_id', 'status_id', 'submitted_at']);
            $table->index(['property_id', 'submitted_at']);
            $table->index(['citizen_id', 'submitted_at']);
            $table->index(['legal_entity_id', 'submitted_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX building_permit_number_unique ON building_permit_applications (municipality_id, permit_number) WHERE permit_number IS NOT NULL');
        }

        Schema::create('permit_applicant_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('citizen_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('legal_entity_id')->nullable()->constrained('legal_entities')->restrictOnDelete();
            $table->string('relationship_type', 50);
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_to')->nullable();
            $table->timestampsTz();
            $table->index(['permit_application_id', 'effective_to']);
            $table->index(['citizen_id', 'effective_to']);
            $table->index(['legal_entity_id', 'effective_to']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE permit_applicant_relationships ADD CONSTRAINT permit_applicant_exactly_one_source CHECK ((citizen_id IS NOT NULL AND legal_entity_id IS NULL) OR (citizen_id IS NULL AND legal_entity_id IS NOT NULL))');
        }

        Schema::create('permit_submission_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('submitted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('submission_type', 50);
            $table->timestampTz('submitted_at');
            $table->jsonb('source_metadata')->nullable();
            $table->timestampsTz();
            $table->index(['permit_application_id', 'submitted_at']);
            $table->index(['submitted_by_user_id', 'submitted_at']);
        });

        Schema::create('permit_decisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('decision_status_id')->constrained('permit_statuses')->restrictOnDelete();
            $table->foreignUuid('decided_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('decided_at');
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index(['permit_application_id', 'decided_at']);
            $table->index(['decided_by_user_id', 'decided_at']);
        });

        Schema::create('permit_application_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->string('source_system', 100);
            $table->string('source_reference', 255);
            $table->timestampTz('observed_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->unique(['source_system', 'source_reference']);
            $table->index(['permit_application_id', 'source_system']);
        });

        Schema::create('workflow_definitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50);
            $table->string('name_en');
            $table->string('name_ne')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->unique(['code', 'version']);
        });

        Schema::create('workflow_stages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_definition_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('name_en');
            $table->string('name_ne')->nullable();
            $table->smallInteger('sort_order');
            $table->timestampsTz();
            $table->unique(['workflow_definition_id', 'code']);
            $table->unique(['workflow_definition_id', 'sort_order']);
        });

        Schema::create('workflow_transitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_definition_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('from_stage_id')->constrained('workflow_stages')->cascadeOnDelete();
            $table->foreignUuid('to_stage_id')->constrained('workflow_stages')->cascadeOnDelete();
            $table->string('action_code', 50);
            $table->timestampsTz();
            $table->unique(['workflow_definition_id', 'from_stage_id', 'to_stage_id', 'action_code']);
        });

        Schema::create('workflow_instances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_definition_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('current_stage_id')->constrained('workflow_stages')->restrictOnDelete();
            $table->string('subject_type', 100);
            $table->uuid('subject_id');
            $table->foreignUuid('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->timestampTz('started_at');
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();
            $table->index(['subject_type', 'subject_id']);
            $table->index(['organization_id', 'ward_id', 'completed_at']);
        });

        Schema::create('workflow_actions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_instance_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('stage_id')->constrained('workflow_stages')->restrictOnDelete();
            $table->foreignUuid('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('actor_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('action_code', 50);
            $table->text('outcome')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampsTz();
            $table->index(['workflow_instance_id', 'occurred_at']);
            $table->index(['stage_id', 'occurred_at']);
            $table->index(['actor_user_id', 'occurred_at']);
        });

        Schema::create('workflow_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_instance_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('from_stage_id')->nullable()->constrained('workflow_stages')->restrictOnDelete();
            $table->foreignUuid('to_stage_id')->constrained('workflow_stages')->restrictOnDelete();
            $table->foreignUuid('workflow_action_id')->nullable()->constrained('workflow_actions')->restrictOnDelete();
            $table->timestampTz('occurred_at');
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index(['workflow_instance_id', 'occurred_at']);
            $table->index(['from_stage_id', 'occurred_at']);
            $table->index(['to_stage_id', 'occurred_at']);
        });

        Schema::create('technical_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('workflow_stage_id')->nullable()->constrained('workflow_stages')->nullOnDelete();
            $table->string('status', 50);
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['permit_application_id', 'status', 'created_at']);
            $table->index(['workflow_stage_id', 'status']);
        });

        Schema::create('review_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('review_id')->constrained('technical_reviews')->cascadeOnDelete();
            $table->foreignUuid('reviewer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('reviewer_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('assigned_at');
            $table->timestampTz('unassigned_at')->nullable();
            $table->timestampsTz();
            $table->index(['review_id', 'assigned_at']);
            $table->index(['reviewer_user_id', 'assigned_at']);
            $table->index(['reviewer_employee_id', 'assigned_at']);
        });

        Schema::create('review_findings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('review_id')->constrained('technical_reviews')->cascadeOnDelete();
            $table->uuid('finding_type_id')->nullable();
            $table->string('severity', 30)->nullable();
            $table->text('finding_text');
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('recorded_at');
            $table->timestampsTz();
            $table->index(['review_id', 'recorded_at']);
        });

        Schema::create('review_comments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('review_id')->constrained('technical_reviews')->cascadeOnDelete();
            $table->foreignUuid('author_user_id')->constrained('users')->restrictOnDelete();
            $table->text('comment');
            $table->timestampsTz();
            $table->index(['review_id', 'created_at']);
        });

        Schema::create('approval_decisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workflow_instance_id')->constrained()->cascadeOnDelete();
            $table->string('subject_type', 100);
            $table->uuid('subject_id');
            $table->foreignUuid('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('outcome', 50);
            $table->timestampTz('decided_at');
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index(['workflow_instance_id', 'decided_at']);
            $table->index(['actor_user_id', 'decided_at']);
            $table->index(['subject_type', 'subject_id', 'decided_at']);
        });

        Schema::create('approval_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('approval_decision_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 50);
            $table->foreignUuid('workflow_instance_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->timestampTz('occurred_at');
            $table->text('reason')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->index(['approval_decision_id', 'occurred_at']);
            $table->index(['workflow_instance_id', 'occurred_at']);
        });

        Schema::create('inspection_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('workflow_instance_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('inspection_type_id')->constrained()->restrictOnDelete();
            $table->string('status', 50);
            $table->timestampTz('scheduled_at')->nullable();
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->foreignUuid('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('assigned_to_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['permit_application_id', 'scheduled_at']);
            $table->index(['assigned_to_user_id', 'scheduled_at']);
            $table->index(['assigned_to_employee_id', 'scheduled_at']);
        });

        Schema::create('inspection_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('inspection_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('reported_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('reported_by_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->text('report_text')->nullable();
            $table->string('result', 50)->nullable();
            $table->timestampTz('reported_at');
            $table->timestampsTz();
            $table->index(['inspection_id', 'reported_at']);
        });

        Schema::create('permit_document_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('permit_application_id')->constrained('building_permit_applications')->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['permit_application_id', 'document_id']);
        });

        Schema::create('review_attachment_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('review_id')->constrained('technical_reviews')->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['review_id', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_attachment_references');
        Schema::dropIfExists('permit_document_references');
        Schema::dropIfExists('inspection_reports');
        Schema::dropIfExists('inspections');
        Schema::dropIfExists('inspection_types');
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_decisions');
        Schema::dropIfExists('review_comments');
        Schema::dropIfExists('review_findings');
        Schema::dropIfExists('review_assignments');
        Schema::dropIfExists('technical_reviews');
        Schema::dropIfExists('workflow_histories');
        Schema::dropIfExists('workflow_actions');
        Schema::dropIfExists('workflow_instances');
        Schema::dropIfExists('workflow_transitions');
        Schema::dropIfExists('workflow_stages');
        Schema::dropIfExists('workflow_definitions');
        Schema::dropIfExists('permit_application_references');
        Schema::dropIfExists('permit_decisions');
        Schema::dropIfExists('permit_submission_histories');
        Schema::dropIfExists('permit_applicant_relationships');
        Schema::dropIfExists('building_permit_applications');
        Schema::dropIfExists('permit_statuses');
        Schema::dropIfExists('permit_types');
    }
};
