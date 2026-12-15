<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('station_id')->constrained('stations');
            $table->string('fuel_type', 32)->nullable();
            $table->decimal('reported_price', 10, 2)->nullable();
            $table->json('extracted_prices_json')->nullable();
            $table->string('source', 32)->default('crowdsourced');
            $table->string('image_path')->nullable();
            $table->decimal('confidence_score', 5, 4)->nullable();
            $table->string('status', 24)->default('pending')->index();
            $table->string('moderation_notes')->nullable();
            $table->unsignedBigInteger('moderated_by')->nullable();
            $table->timestampTz('moderated_at')->nullable();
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
        Schema::dropIfExists('price_reports');
    }
};
