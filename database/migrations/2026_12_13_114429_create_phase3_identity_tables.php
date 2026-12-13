<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 30)->unique();
            $table->string('name_en', 100);
            $table->string('name_ne', 100);
            $table->boolean('is_active')->default(false);
            $table->timestampsTz();
        });

        DB::table('user_statuses')->insert([
            ['id' => (string) Str::uuid7(), 'code' => 'pending', 'name_en' => 'Pending', 'name_ne' => 'पेन्डिङ', 'is_active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid7(), 'code' => 'active', 'name_en' => 'Active', 'name_ne' => 'सक्रिय', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid7(), 'code' => 'inactive', 'name_en' => 'Inactive', 'name_ne' => 'निष्क्रिय', 'is_active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid7(), 'code' => 'locked', 'name_en' => 'Locked', 'name_ne' => 'लक गरिएको', 'is_active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid7(), 'code' => 'disabled', 'name_en' => 'Disabled', 'name_ne' => 'असक्षम', 'is_active' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignUuid('status_id')->nullable()->after('password');
            $table->timestampTz('activated_at')->nullable()->after('remember_token');
            $table->timestampTz('deactivated_at')->nullable()->after('activated_at');
            $table->timestampTz('last_login_at')->nullable()->after('deactivated_at');
        });

        $activeStatusId = DB::table('user_statuses')->where('code', 'active')->value('id');
        DB::table('users')->whereNull('status_id')->update(['status_id' => $activeStatusId]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('status_id')->references('id')->on('user_statuses')->restrictOnDelete();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users ALTER COLUMN status_id SET NOT NULL');
        }

        Schema::create('user_status_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('status_id')->constrained('user_statuses')->restrictOnDelete();
            $table->text('reason')->nullable();
            $table->foreignUuid('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('effective_at');
            $table->timestampsTz();
            $table->index(['user_id', 'effective_at']);
            $table->index(['status_id', 'effective_at']);
        });

        Schema::create('user_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('preferred_locale', 5)->default('en');
            $table->string('phone', 30)->nullable();
            $table->string('avatar_object_key', 1024)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();
        });

        Schema::create('login_activity', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email')->nullable();
            $table->boolean('successful');
            $table->string('failure_reason', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('session_id')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampTz('created_at');
            $table->index(['user_id', 'occurred_at']);
            $table->index(['email', 'occurred_at']);
            $table->index(['successful', 'occurred_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE login_activity ALTER COLUMN ip_address TYPE inet USING NULLIF(ip_address, '')::inet");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_activity');
        Schema::dropIfExists('user_profiles');
        Schema::dropIfExists('user_status_histories');

        if (Schema::hasColumn('users', 'status_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['status_id']);
                $table->dropColumn(['status_id', 'activated_at', 'deactivated_at', 'last_login_at']);
            });
        }

        Schema::dropIfExists('user_statuses');
    }
};
