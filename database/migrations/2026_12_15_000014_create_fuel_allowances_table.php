<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_allowances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fleet_id')->constrained('fleets');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles');
            $table->foreignId('driver_id')->constrained('users');
            $table->string('voucher_code', 32)->unique();
            $table->decimal('amount', 10, 2);
            $table->decimal('liquidated_amount', 10, 2)->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('status', 24)->default('issued')->index();
            $table->string('idempotency_key', 128)->unique();
            $table->string('liquidation_idempotency_key', 128)->nullable()->unique();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestampTz('approved_at')->nullable();
            $table->string('notes')->nullable();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestampTz('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();

            $table->index(['fleet_id', 'status', 'created_at'], 'fuel_allowances_fleet_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_allowances');
    }
};
