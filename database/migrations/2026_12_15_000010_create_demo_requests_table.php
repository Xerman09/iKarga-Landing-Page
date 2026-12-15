<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 120);
            $table->string('email');
            $table->string('organization', 160);
            $table->string('inquiry_type', 40)->index();
            $table->string('city', 120)->nullable();
            $table->unsignedInteger('fleet_size')->nullable();
            $table->text('message')->nullable();
            $table->boolean('consent_accepted')->default(false);
            $table->string('ip_address', 45)->nullable();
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
        Schema::dropIfExists('demo_requests');
    }
};
