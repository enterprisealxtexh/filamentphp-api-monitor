<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('filament-api-monitor.table_prefix') . 'request_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_key_id')->nullable()->constrained('api_keys')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('endpoint')->index();
            $table->string('method')->index();
            $table->integer('status_code')->index();
            $table->decimal('response_time_ms', 10, 2)->default(0);
            $table->ipAddress('request_ip')->index();
            $table->longText('request_headers')->nullable();
            $table->longText('response_body')->nullable();
            $table->timestamps();

            // Composite index for common queries
            $table->index(['user_id', 'status_code']);
            $table->index(['api_key_id', 'status_code']);
            $table->index(['created_at', 'status_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('filament-api-monitor.table_prefix') . 'request_logs');
    }
};
