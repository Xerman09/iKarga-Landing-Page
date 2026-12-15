<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('price_reports', function (Blueprint $table): void {
            $table->string('idempotency_key', 128)->nullable()->unique()->after('status');
            $table->unsignedInteger('reward_points_awarded')->default(0)->after('idempotency_key');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_banned')->default(false)->index()->after('station_id');
            $table->timestampTz('banned_at')->nullable()->after('is_banned');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['is_banned']);
            $table->dropColumn(['is_banned', 'banned_at']);
        });

        Schema::table('price_reports', function (Blueprint $table): void {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn(['idempotency_key', 'reward_points_awarded']);
        });
    }
};
