<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX IF NOT EXISTS stations_location_gist_idx ON stations USING GIST (location);');
            DB::statement('CREATE INDEX IF NOT EXISTS fuel_prices_lookup_idx ON fuel_prices (station_id, fuel_type, is_deleted, updated_at DESC);');
            DB::statement('CREATE INDEX IF NOT EXISTS refuel_logs_fleet_vehicle_idx ON refuel_logs (fleet_id, vehicle_id, created_at DESC);');

            return;
        }

        Schema::table('fuel_prices', function (Blueprint $table): void {
            $table->index(['station_id', 'fuel_type', 'is_deleted', 'updated_at'], 'fuel_prices_lookup_idx');
        });

        Schema::table('refuel_logs', function (Blueprint $table): void {
            $table->index(['fleet_id', 'vehicle_id', 'created_at'], 'refuel_logs_fleet_vehicle_idx');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS refuel_logs_fleet_vehicle_idx;');
            DB::statement('DROP INDEX IF EXISTS fuel_prices_lookup_idx;');
            DB::statement('DROP INDEX IF EXISTS stations_location_gist_idx;');

            return;
        }

        Schema::table('refuel_logs', function (Blueprint $table): void {
            $table->dropIndex('refuel_logs_fleet_vehicle_idx');
        });

        Schema::table('fuel_prices', function (Blueprint $table): void {
            $table->dropIndex('fuel_prices_lookup_idx');
        });
    }
};
