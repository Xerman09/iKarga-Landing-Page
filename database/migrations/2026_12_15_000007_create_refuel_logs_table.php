<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refuel_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('fleet_id')->nullable()->constrained('fleets');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles');
            $table->foreignId('station_id')->constrained('stations');
            $table->string('fuel_type', 32);
            $table->decimal('liters', 10, 2);
            $table->decimal('price_per_liter', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('baseline_price', 10, 2)->default(0.00);
            $table->decimal('savings_amount', 10, 2)->default(0.00);
            $table->unsignedInteger('odometer_km')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('idempotency_key', 128)->nullable()->unique();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestampTz('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refuel_logs');
    }
};
