<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('building_usage_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('building_classifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_en');
            $table->string('name_ne');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('buildings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('usage_type_id')->nullable()->constrained('building_usage_types')->restrictOnDelete();
            $table->foreignUuid('classification_id')->nullable()->constrained('building_classifications')->restrictOnDelete();
            $table->string('reference_number', 100)->nullable();
            $table->string('status', 30)->default('active');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['status', 'deleted_at']);
        });

        Schema::create('building_property_relationships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('property_id')->constrained()->restrictOnDelete();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_current')->default(true);
            $table->timestampsTz();
            $table->unique(['building_id', 'property_id', 'effective_from']);
            $table->index(['building_id', 'is_current']);
            $table->index(['property_id', 'is_current']);
            $table->index(['building_id', 'effective_to']);
            $table->index(['property_id', 'effective_to']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE building_property_relationships ADD CONSTRAINT building_property_effective_dates_check CHECK (effective_to IS NULL OR effective_to >= effective_from)');
        }

        Schema::create('building_structures', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->string('structure_type', 50)->nullable();
            $table->text('description')->nullable();
            $table->timestampsTz();
            $table->index('building_id');
        });

        Schema::create('building_floors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->string('floor_number', 30);
            $table->string('name_en')->nullable();
            $table->string('name_ne')->nullable();
            $table->timestampsTz();
            $table->unique(['building_id', 'floor_number']);
        });

        Schema::create('building_units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('floor_id')->nullable()->constrained('building_floors')->nullOnDelete();
            $table->string('unit_number', 50);
            $table->foreignUuid('usage_type_id')->nullable()->constrained('building_usage_types')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['building_id', 'unit_number']);
        });

        Schema::create('building_construction_information', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->jsonb('data');
            $table->timestampTz('effective_at');
            $table->timestampsTz();
            $table->index(['building_id', 'effective_at']);
        });

        Schema::create('building_historical_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->restrictOnDelete();
            $table->timestampTz('effective_at');
            $table->jsonb('snapshot');
            $table->timestampsTz();
            $table->index(['building_id', 'effective_at']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('building_historical_records');
        Schema::dropIfExists('building_construction_information');
        Schema::dropIfExists('building_units');
        Schema::dropIfExists('building_floors');
        Schema::dropIfExists('building_structures');
        Schema::dropIfExists('building_property_relationships');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('building_classifications');
        Schema::dropIfExists('building_usage_types');
    }
};
