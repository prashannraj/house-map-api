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
        Schema::create('municipalities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['status', 'deleted_at']);
        });

        Schema::create('organization_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->smallInteger('sort_order')->default(0);
            $table->timestampsTz();
        });

        Schema::create('organizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_type_id')->constrained()->restrictOnDelete();
            $table->string('code', 50);
            $table->string('name_en');
            $table->string('name_ne');
            $table->text('description')->nullable();
            $table->string('status', 30)->default('active');
            $table->date('established_on')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['municipality_id', 'code']);
            $table->index(['municipality_id', 'status']);
            $table->index(['organization_type_id', 'status']);
            $table->index('deleted_at');
        });

        Schema::create('organization_hierarchies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('parent_organization_id')->constrained('organizations')->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['organization_id', 'parent_organization_id', 'effective_from']);
            $table->index(['organization_id', 'effective_to']);
            $table->index(['parent_organization_id', 'effective_to']);
        });

        Schema::create('wards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->smallInteger('ward_number');
            $table->string('code', 50)->nullable();
            $table->string('name_en');
            $table->string('name_ne');
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['municipality_id', 'ward_number']);
            $table->unique(['municipality_id', 'code']);
            $table->index(['municipality_id', 'status']);
            $table->index(['municipality_id', 'deleted_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE wards ADD CONSTRAINT wards_ward_number_positive CHECK (ward_number > 0)');
            DB::statement('ALTER TABLE organization_hierarchies ADD CONSTRAINT organization_hierarchy_not_self CHECK (organization_id <> parent_organization_id)');
        }

        Schema::create('organization_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete();
            $table->string('address_type', 30);
            $table->text('address_en')->nullable();
            $table->text('address_ne')->nullable();
            $table->foreignUuid('ward_id')->nullable()->constrained()->nullOnDelete();
            $table->string('postal_code', 20)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->index(['organization_id', 'address_type']);
            $table->index(['organization_id', 'is_primary']);
        });

        Schema::create('organization_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete();
            $table->string('contact_type', 30);
            $table->string('label', 100)->nullable();
            $table->string('value');
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->unique(['organization_id', 'contact_type', 'value']);
        });

        Schema::create('organization_configurations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->cascadeOnDelete();
            $table->string('key', 100);
            $table->jsonb('value');
            $table->timestampsTz();
            $table->unique(['organization_id', 'key']);
        });

        Schema::create('user_organization_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['user_id', 'organization_id', 'effective_to']);
            $table->index(['organization_id', 'ward_id', 'effective_to']);
            $table->index(['ward_id', 'effective_to']);
        });

        Schema::create('user_ward_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['user_id', 'ward_id', 'effective_to']);
            $table->index(['ward_id', 'organization_id', 'effective_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_ward_assignments');
        Schema::dropIfExists('user_organization_assignments');
        Schema::dropIfExists('organization_configurations');
        Schema::dropIfExists('organization_contacts');
        Schema::dropIfExists('organization_addresses');
        Schema::dropIfExists('wards');
        Schema::dropIfExists('organization_hierarchies');
        Schema::dropIfExists('organizations');
        Schema::dropIfExists('organization_types');
        Schema::dropIfExists('municipalities');
    }
};
