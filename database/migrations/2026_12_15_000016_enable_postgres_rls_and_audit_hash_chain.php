<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** @var list<string> */
    private const RLS_TABLES = [
        'vehicles',
        'refuel_logs',
        'fuel_allowances',
        'fleet_whitelisted_stations',
        'fuel_anomalies',
    ];

    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->string('previous_hash', 64)->nullable()->after('correlation_id');
            $table->string('entry_hash', 64)->nullable()->index()->after('previous_hash');
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach (self::RLS_TABLES as $table) {
                DB::statement("ALTER TABLE {$table} ENABLE ROW LEVEL SECURITY;");
                DB::statement("DROP POLICY IF EXISTS {$table}_fleet_isolation_policy ON {$table};");
                DB::statement(<<<SQL
                    CREATE POLICY {$table}_fleet_isolation_policy ON {$table}
                    USING (
                        current_setting('app.current_role', true) = 'super_admin'
                        OR fleet_id IS NULL
                        OR fleet_id = NULLIF(current_setting('app.current_fleet_id', true), '')::bigint
                    );
                SQL);
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            foreach (self::RLS_TABLES as $table) {
                DB::statement("DROP POLICY IF EXISTS {$table}_fleet_isolation_policy ON {$table};");
                DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY;");
            }
        }

        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->dropIndex(['entry_hash']);
            $table->dropColumn(['previous_hash', 'entry_hash']);
        });
    }
};
