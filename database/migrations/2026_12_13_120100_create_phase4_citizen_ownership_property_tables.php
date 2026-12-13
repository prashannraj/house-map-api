<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 30)->unique();
            $table->string('name_en', 100);
            $table->string('name_ne', 100);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('citizens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('status_id')->nullable()->constrained('citizen_statuses')->restrictOnDelete();
            $table->string('full_name_en');
            $table->string('full_name_ne')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 30)->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['status_id', 'deleted_at']);
        });

        Schema::create('citizen_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->string('address_type', 30);
            $table->text('address_en')->nullable();
            $table->text('address_ne')->nullable();
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->index(['citizen_id', 'address_type']);
        });

        Schema::create('citizen_contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->string('contact_type', 30);
            $table->string('value');
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->unique(['citizen_id', 'contact_type', 'value']);
        });

        Schema::create('citizen_identity_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->string('reference_type', 50);
            $table->text('reference_value');
            $table->timestampTz('observed_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->index(['citizen_id', 'reference_type']);
            $table->index(['reference_type', 'reference_value']);
        });

        Schema::create('citizen_user_mappings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignUuid('user_id')->unique()->constrained()->restrictOnDelete();
            $table->timestampTz('mapped_at');
            $table->timestampTz('unmapped_at')->nullable();
            $table->foreignUuid('mapped_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
        });

        Schema::create('citizen_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->constrained()->cascadeOnDelete();
            $table->string('document_type', 50);
            $table->string('reference_number', 100)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->index(['citizen_id', 'document_type']);
        });

        Schema::create('legal_entities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->text('name_en');
            $table->text('name_ne')->nullable();
            $table->string('legal_identifier_type', 50)->nullable();
            $table->text('legal_identifier_value')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['municipality_id', 'status']);
            $table->index(['status', 'deleted_at']);
        });

        Schema::create('ownership_parties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('citizen_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignUuid('legal_entity_id')->nullable()->unique()->constrained('legal_entities')->restrictOnDelete();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE ownership_parties ADD CONSTRAINT ownership_parties_exactly_one_source CHECK ((citizen_id IS NOT NULL AND legal_entity_id IS NULL) OR (citizen_id IS NULL AND legal_entity_id IS NOT NULL))');
            DB::statement('CREATE UNIQUE INDEX ownership_parties_citizen_unique ON ownership_parties (citizen_id) WHERE citizen_id IS NOT NULL');
            DB::statement('CREATE UNIQUE INDEX ownership_parties_legal_entity_unique ON ownership_parties (legal_entity_id) WHERE legal_entity_id IS NOT NULL');
        }

        Schema::create('properties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('reference_number', 100)->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['municipality_id', 'organization_id', 'ward_id']);
            $table->index(['status', 'deleted_at']);
        });

        Schema::create('land_parcels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('municipality_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ward_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('reference_number', 100)->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['municipality_id', 'ward_id']);
        });

        Schema::create('property_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->cascadeOnDelete();
            $table->string('address_type', 30);
            $table->text('address_en')->nullable();
            $table->text('address_ne')->nullable();
            $table->foreignUuid('ward_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
        });

        Schema::create('property_locations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->cascadeOnDelete();
            $table->string('location_type', 50);
            $table->text('location_text')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
        });

        Schema::create('property_registration_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->cascadeOnDelete();
            $table->string('source_system', 100);
            $table->string('source_reference', 255);
            $table->timestampTz('observed_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
            $table->unique(['source_system', 'source_reference']);
        });

        Schema::create('property_historical_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->timestampTz('effective_at');
            $table->jsonb('snapshot');
            $table->timestampsTz();
            $table->index(['property_id', 'effective_at']);
        });

        Schema::create('property_owner_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ownership_party_id')->constrained('ownership_parties')->restrictOnDelete();
            $table->decimal('share_numerator', 20, 10)->nullable();
            $table->decimal('share_denominator', 20, 10)->nullable();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->index(['property_id', 'effective_to']);
            $table->index(['ownership_party_id', 'effective_to']);
            $table->index(['property_id', 'ownership_party_id', 'effective_to']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE property_owner_relationships ADD CONSTRAINT ownership_share_values_check CHECK ((share_numerator IS NULL AND share_denominator IS NULL) OR (share_numerator IS NOT NULL AND share_denominator IS NOT NULL AND share_numerator >= 0 AND share_denominator > 0))');
        }

        Schema::create('property_parcel_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('land_parcel_id')->constrained()->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_current')->default(true);
            $table->timestampsTz();
            $table->index(['property_id', 'effective_to']);
            $table->index(['land_parcel_id', 'effective_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_parcel_relationships');
        Schema::dropIfExists('property_owner_relationships');
        Schema::dropIfExists('property_historical_records');
        Schema::dropIfExists('property_registration_references');
        Schema::dropIfExists('property_locations');
        Schema::dropIfExists('property_addresses');
        Schema::dropIfExists('land_parcels');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('ownership_parties');
        Schema::dropIfExists('legal_entities');
        Schema::dropIfExists('citizen_documents');
        Schema::dropIfExists('citizen_user_mappings');
        Schema::dropIfExists('citizen_identity_references');
        Schema::dropIfExists('citizen_contacts');
        Schema::dropIfExists('citizen_addresses');
        Schema::dropIfExists('citizens');
        Schema::dropIfExists('citizen_statuses');
    }
};
