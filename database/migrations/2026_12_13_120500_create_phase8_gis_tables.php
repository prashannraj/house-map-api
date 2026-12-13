<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            $postgis = DB::selectOne("SELECT EXISTS (SELECT 1 FROM pg_extension WHERE extname = 'postgis') AS enabled");
            if (! $postgis || ! $postgis->enabled) {
                throw new RuntimeException('PostGIS is required before GIS tables can be migrated.');
            }
        }

        Schema::create('spatial_reference_system_metadata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('authority');
            $table->integer('srid');
            $table->string('name');
            $table->text('source_version')->nullable();
            $table->timestampsTz();
            $table->unique(['authority', 'srid']);
            $table->index('srid');
        });

        Schema::create('gis_datasets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('source_uri');
            $table->foreignUuid('source_crs_id')->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->foreignUuid('target_crs_id')->nullable()->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->foreignUuid('municipality_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 30)->default('pending');
            $table->timestampsTz();
            $table->index(['municipality_id', 'status']);
            $table->index('source_crs_id');
            $table->index('target_crs_id');
        });

        Schema::create('gis_import_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('dataset_id')->constrained('gis_datasets')->cascadeOnDelete();
            $table->foreignUuid('source_crs_id')->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->foreignUuid('target_crs_id')->nullable()->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->string('status', 30);
            $table->timestampTz('started_at');
            $table->timestampTz('completed_at')->nullable();
            $table->unsignedBigInteger('imported_count')->default(0);
            $table->unsignedBigInteger('rejected_count')->default(0);
            $table->jsonb('errors')->nullable();
            $table->timestampsTz();
            $table->index(['dataset_id', 'started_at']);
            $table->index(['status', 'started_at']);
        });

        Schema::create('spatial_features', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('dataset_id')->nullable()->constrained('gis_datasets')->nullOnDelete();
            $table->foreignUuid('import_history_id')->nullable()->constrained('gis_import_histories')->nullOnDelete();
            $table->foreignUuid('source_crs_id')->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->foreignUuid('target_crs_id')->nullable()->constrained('spatial_reference_system_metadata')->restrictOnDelete();
            $table->string('validity_status', 30)->default('unvalidated');
            $table->jsonb('validation_result')->nullable();
            $table->timestampTz('validated_at')->nullable();
            $table->timestampsTz();
            $table->index('dataset_id');
            $table->index('source_crs_id');
            $table->index('validity_status');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE spatial_features ADD COLUMN geometry geometry');
            DB::statement('ALTER TABLE spatial_features ADD COLUMN geography geography');
            DB::statement('CREATE INDEX spatial_features_geometry_gist ON spatial_features USING GIST (geometry)');
            DB::statement('CREATE INDEX spatial_features_geography_gist ON spatial_features USING GIST (geography)');
        } else {
            Schema::table('spatial_features', function (Blueprint $table) {
                $table->text('geometry')->nullable();
                $table->text('geography')->nullable();
            });
        }

        Schema::create('property_spatial_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('property_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('spatial_feature_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('dataset_id')->nullable()->constrained('gis_datasets')->nullOnDelete();
            $table->boolean('is_current')->default(true);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['property_id', 'spatial_feature_id', 'effective_from']);
            $table->index(['property_id', 'is_current']);
            $table->index('spatial_feature_id');
        });

        Schema::create('building_spatial_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('building_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('spatial_feature_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('dataset_id')->nullable()->constrained('gis_datasets')->nullOnDelete();
            $table->boolean('is_current')->default(true);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['building_id', 'spatial_feature_id', 'effective_from']);
            $table->index(['building_id', 'is_current']);
            $table->index('spatial_feature_id');
        });

        Schema::create('land_parcel_spatial_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('land_parcel_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('spatial_feature_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('dataset_id')->nullable()->constrained('gis_datasets')->nullOnDelete();
            $table->boolean('is_current')->default(true);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
            $table->unique(['land_parcel_id', 'spatial_feature_id', 'effective_from']);
            $table->index(['land_parcel_id', 'is_current']);
            $table->index('spatial_feature_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('land_parcel_spatial_references');
        Schema::dropIfExists('building_spatial_references');
        Schema::dropIfExists('property_spatial_references');
        Schema::dropIfExists('spatial_features');
        Schema::dropIfExists('gis_import_histories');
        Schema::dropIfExists('gis_datasets');
        Schema::dropIfExists('spatial_reference_system_metadata');
    }
};
