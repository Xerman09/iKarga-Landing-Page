<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_anomalies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fleet_id')->constrained('fleets');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles');
            $table->foreignId('refuel_log_id')->constrained('refuel_logs');
            $table->string('anomaly_type', 48)->index();
            $table->string('severity', 16)->default('danger');
            $table->string('summary');
            $table->json('details_json')->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestampTz('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();

            $table->index(['fleet_id', 'resolved_at', 'created_at'], 'fuel_anomalies_fleet_open_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_anomalies');
    }
};
