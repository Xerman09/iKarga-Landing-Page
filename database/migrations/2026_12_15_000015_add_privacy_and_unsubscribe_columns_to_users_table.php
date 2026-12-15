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
            $table->boolean('marketing_opt_in')->default(false)->after('is_banned');
            $table->timestampTz('email_unsubscribed_at')->nullable()->after('marketing_opt_in');
            $table->string('unsubscribe_token', 64)->nullable()->unique()->after('email_unsubscribed_at');
            $table->timestampTz('anonymized_at')->nullable()->after('unsubscribe_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['unsubscribe_token']);
            $table->dropColumn([
                'marketing_opt_in',
                'email_unsubscribed_at',
                'unsubscribe_token',
                'anonymized_at',
            ]);
        });
    }
};
