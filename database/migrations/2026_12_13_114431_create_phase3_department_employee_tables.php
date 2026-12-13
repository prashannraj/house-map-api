<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name_en');
            $table->string('name_ne');
            $table->text('description')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['organization_id', 'code']);
            $table->index(['organization_id', 'status']);
            $table->index('deleted_at');
        });

        Schema::create('department_hierarchies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('department_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('parent_department_id')->constrained('departments')->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['department_id', 'parent_department_id', 'effective_from']);
            $table->index(['department_id', 'effective_to']);
            $table->index(['parent_department_id', 'effective_to']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE department_hierarchies ADD CONSTRAINT department_hierarchy_not_self CHECK (department_id <> parent_department_id)');
        }

        Schema::create('employee_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 30)->unique();
            $table->string('name_en', 100);
            $table->string('name_ne', 100);
            $table->boolean('is_active')->default(false);
            $table->timestampsTz();
        });

        Schema::create('employee_designations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name_en');
            $table->string('name_ne');
            $table->smallInteger('level')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['organization_id', 'code']);
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('employee_number', 50)->unique();
            $table->foreignUuid('status_id')->constrained('employee_statuses')->restrictOnDelete();
            $table->foreignUuid('designation_id')->nullable()->constrained('employee_designations')->restrictOnDelete();
            $table->string('full_name_en');
            $table->string('full_name_ne')->nullable();
            $table->string('gender', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('hire_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['status_id', 'deleted_at']);
            $table->index('designation_id');
        });

        Schema::create('employee_department_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('department_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('designation_id')->nullable()->constrained('employee_designations')->restrictOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['employee_id', 'department_id', 'effective_to']);
            $table->index(['department_id', 'effective_to']);
            $table->index(['employee_id', 'is_primary', 'effective_to']);
        });

        Schema::create('employee_organization_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['employee_id', 'organization_id', 'effective_to']);
            $table->index(['organization_id', 'effective_to']);
        });

        Schema::create('employee_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->cascadeOnDelete();
            $table->string('contact_type', 30);
            $table->string('value');
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->unique(['employee_id', 'contact_type', 'value']);
            $table->index(['employee_id', 'is_primary']);
        });

        Schema::create('employee_status_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('status_id')->constrained('employee_statuses')->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->text('reason')->nullable();
            $table->foreignUuid('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['employee_id', 'effective_from']);
            $table->index(['status_id', 'effective_from']);
        });

        Schema::create('employee_user_account_mappings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('employee_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignUuid('user_id')->unique()->constrained()->restrictOnDelete();
            $table->timestampTz('mapped_at');
            $table->timestampTz('unmapped_at')->nullable();
            $table->foreignUuid('mapped_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_user_account_mappings');
        Schema::dropIfExists('employee_status_histories');
        Schema::dropIfExists('employee_contacts');
        Schema::dropIfExists('employee_organization_assignments');
        Schema::dropIfExists('employee_department_assignments');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('employee_designations');
        Schema::dropIfExists('employee_statuses');
        Schema::dropIfExists('department_hierarchies');
        Schema::dropIfExists('departments');
    }
};
