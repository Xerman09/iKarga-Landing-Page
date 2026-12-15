<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS postgis;');
        }
    }

    public function down(): void
    {
        // Intentionally left non-destructive on rollback so shared PostGIS extensions
        // or dependent spatial columns are not dropped unexpectedly during rollbacks.
    }
};
