<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('timezone', 64)->default('Asia/Manila')->after('password');
            $table->string('currency', 3)->default('PHP')->after('timezone');
            $table->string('default_fuel_type', 32)->default('diesel')->after('currency');
            $table->unsignedInteger('reward_points')->default(0)->after('default_fuel_type');
            $table->unsignedBigInteger('fleet_id')->nullable()->index()->after('reward_points');
            $table->unsignedBigInteger('station_id')->nullable()->index()->after('fleet_id');
            $table->boolean('is_deleted')->default(false)->index()->after('remember_token');
            $table->timestampTz('deleted_at')->nullable()->after('is_deleted');
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->unsignedBigInteger('created_by')->nullable()->after('deleted_by');
            $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['fleet_id']);
            $table->dropIndex(['station_id']);
            $table->dropIndex(['is_deleted']);
            $table->dropColumn([
                'timezone',
                'currency',
                'default_fuel_type',
                'reward_points',
                'fleet_id',
                'station_id',
                'is_deleted',
                'deleted_at',
                'deleted_by',
                'created_by',
                'updated_by',
            ]);
        });
    }
};
