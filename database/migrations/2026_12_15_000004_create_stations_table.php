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
        Schema::create('stations', function (Blueprint $table): void {
            $table->id();
            $table->string('google_place_id')->nullable()->unique();
            $table->string('name');
            $table->string('brand', 100)->index();
            $table->string('address');
            $table->string('city', 120)->index();
            $table->string('province', 120)->nullable()->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            if (DB::getDriverName() !== 'pgsql') {
                $table->text('location')->nullable();
            }

            $table->boolean('is_partner_verified')->default(false)->index();
            $table->boolean('is_24_hours')->default(false)->index();
            $table->json('amenities_json')->nullable();
            $table->json('payment_methods_json')->nullable();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestampTz('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE stations ADD COLUMN location GEOGRAPHY(POINT, 4326);');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
