<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('user_statuses')->where('code', 'suspended')->exists();

        if (! $exists) {
            DB::table('user_statuses')->insert([
                'id' => (string) Str::uuid7(),
                'code' => 'suspended',
                'name_en' => 'Suspended',
                'name_ne' => 'निलम्बित',
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('user_statuses')->where('code', 'suspended')->delete();
    }
};
