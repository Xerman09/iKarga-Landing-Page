<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Record who submitted a liquidation so approval can enforce segregation of duties.
     */
    public function up(): void
    {
        Schema::table('fuel_allowances', function (Blueprint $table): void {
            $table->unsignedBigInteger('liquidated_by')->nullable()->after('liquidated_amount');
        });
    }

    public function down(): void
    {
        Schema::table('fuel_allowances', function (Blueprint $table): void {
            $table->dropColumn('liquidated_by');
        });
    }
};
