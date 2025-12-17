<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('http_audits', function (Blueprint $table) {
            $table->id();
            $table->uuid('request_id')->index();

            // Request
            $table->string('method', 10);
            $table->string('path');
            $table->json('query')->nullable();
            $table->json('request')->nullable();

            // Response
            $table->integer('status')->index();
            $table->json('response')->nullable();

            // Timing
            $table->float('duration_ms');

            // Network
            $table->ipAddress('client_ip')->nullable()->index();
            $table->ipAddress('server_ip')->nullable();
            $table->string('server_name')->nullable();

            // Tenant
            $table->string('tenant_id')->nullable()->index();

            $table->timestamp('created_at')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('http_audits');
    }
};
