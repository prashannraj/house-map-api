<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION protect_append_only_audit_logs()
            RETURNS trigger
            LANGUAGE plpgsql
            AS $$
            BEGIN
                RAISE EXCEPTION 'audit_logs is append-only';
            END;
            $$;
        SQL);

        DB::unprepared(<<<'SQL'
            DROP TRIGGER IF EXISTS audit_logs_append_only_update ON audit_logs;
            CREATE TRIGGER audit_logs_append_only_update
            BEFORE UPDATE ON audit_logs
            FOR EACH ROW EXECUTE FUNCTION protect_append_only_audit_logs();
        SQL);

        DB::unprepared(<<<'SQL'
            DROP TRIGGER IF EXISTS audit_logs_append_only_delete ON audit_logs;
            CREATE TRIGGER audit_logs_append_only_delete
            BEFORE DELETE ON audit_logs
            FOR EACH ROW EXECUTE FUNCTION protect_append_only_audit_logs();
        SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS audit_logs_append_only_update ON audit_logs');
        DB::unprepared('DROP TRIGGER IF EXISTS audit_logs_append_only_delete ON audit_logs');
        DB::unprepared('DROP FUNCTION IF EXISTS protect_append_only_audit_logs()');
    }
};
