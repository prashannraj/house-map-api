<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archive_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('archive_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('archive_classifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('house_map_archives', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained('archive_categories')->restrictOnDelete();
            $table->foreignUuid('status_id')->constrained('archive_statuses')->restrictOnDelete();
            $table->foreignUuid('classification_id')->nullable()->constrained('archive_classifications')->restrictOnDelete();
            $table->string('archive_number', 100)->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['organization_id', 'ward_id', 'status_id', 'created_at']);
        });

        Schema::create('archive_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->restrictOnDelete();
            $table->foreignUuid('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('registered_at');
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->index(['archive_id', 'registered_at']);
        });

        Schema::create('archive_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->cascadeOnDelete();
            $table->string('reference_type', 50);
            $table->string('source_system', 100);
            $table->string('source_reference', 255);
            $table->timestampTz('observed_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->unique(['source_system', 'source_reference']);
            $table->index(['archive_id', 'reference_type']);
        });

        Schema::create('archive_metadata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->cascadeOnDelete();
            $table->string('key', 100);
            $table->jsonb('value');
            $table->timestampsTz();
            $table->unique(['archive_id', 'key']);
        });

        Schema::create('archive_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('version_type', 30)->default('original');
            $table->timestampTz('created_at');
            $table->timestampTz('updated_at')->nullable();
            $table->unique(['archive_id', 'version_number']);
            $table->index(['archive_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE archive_versions ADD CONSTRAINT archive_versions_type_check CHECK (version_type IN ('original', 'processed'))");
        }

        Schema::create('archive_property_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->restrictOnDelete();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestampsTz();
            $table->unique(['archive_id', 'property_id', 'effective_from']);
            $table->index(['archive_id', 'effective_to']);
            $table->index(['property_id', 'effective_to']);
        });

        Schema::create('archive_building_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->restrictOnDelete();
            $table->foreignUuid('building_id')->constrained()->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestampsTz();
            $table->unique(['archive_id', 'building_id', 'effective_from']);
            $table->index(['archive_id', 'effective_to']);
            $table->index(['building_id', 'effective_to']);
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('document_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_type_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('document_category_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('document_number', 100)->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['document_type_id', 'status']);
        });

        Schema::create('document_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('version_type', 30)->default('original');
            $table->timestampTz('created_at');
            $table->timestampTz('updated_at')->nullable();
            $table->unique(['document_id', 'version_number']);
            $table->index(['document_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE document_versions ADD CONSTRAINT document_versions_type_check CHECK (version_type IN ('original', 'processed'))");
        }

        Schema::create('document_metadata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->string('key', 100);
            $table->jsonb('value');
            $table->timestampsTz();
            $table->unique(['document_id', 'key']);
        });

        Schema::create('document_storage_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_version_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('bucket', 255);
            $table->text('object_key');
            $table->text('object_version_id')->nullable();
            $table->timestampsTz();
            $table->unique(['bucket', 'object_key', 'object_version_id']);
        });

        Schema::create('document_checksums', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_version_id')->constrained()->cascadeOnDelete();
            $table->string('algorithm', 30);
            $table->string('checksum', 255);
            $table->timestampsTz();
            $table->unique(['document_version_id', 'algorithm', 'checksum']);
        });

        Schema::create('document_access_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('role_id')->nullable()->constrained('roles')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('permission', 50);
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE document_access_permissions ADD CONSTRAINT document_access_one_actor_check CHECK ((role_id IS NOT NULL AND user_id IS NULL) OR (role_id IS NULL AND user_id IS NOT NULL) OR (role_id IS NULL AND user_id IS NULL))');
        }

        Schema::create('document_download_activity', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('occurred_at');
            $table->ipAddress('ip_address')->nullable();
            $table->timestampsTz();
            $table->index(['document_id', 'occurred_at']);
            $table->index(['actor_user_id', 'occurred_at']);
        });

        Schema::create('archive_document_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('archive_id')->constrained('house_map_archives')->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['archive_id', 'document_id']);
        });

        Schema::create('property_document_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['property_id', 'document_id']);
        });

        Schema::create('building_document_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['building_id', 'document_id']);
        });

        Schema::create('citizen_document_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('document_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();
            $table->unique(['citizen_id', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_document_references');
        Schema::dropIfExists('building_document_references');
        Schema::dropIfExists('property_document_references');
        Schema::dropIfExists('archive_document_references');
        Schema::dropIfExists('document_download_activity');
        Schema::dropIfExists('document_access_permissions');
        Schema::dropIfExists('document_checksums');
        Schema::dropIfExists('document_storage_references');
        Schema::dropIfExists('document_metadata');
        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_categories');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('archive_building_relationships');
        Schema::dropIfExists('archive_property_relationships');
        Schema::dropIfExists('archive_versions');
        Schema::dropIfExists('archive_metadata');
        Schema::dropIfExists('archive_references');
        Schema::dropIfExists('archive_registrations');
        Schema::dropIfExists('house_map_archives');
        Schema::dropIfExists('archive_classifications');
        Schema::dropIfExists('archive_statuses');
        Schema::dropIfExists('archive_categories');
    }
};
