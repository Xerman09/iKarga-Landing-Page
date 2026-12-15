<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fleet_whitelisted_stations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fleet_id')->constrained('fleets');
            $table->foreignId('station_id')->constrained('stations');
            $table->string('corridor_name', 140);
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestampTz('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();

            $table->index(['fleet_id', 'station_id', 'is_deleted'], 'fleet_whitelist_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fleet_whitelisted_stations');
    }
};
