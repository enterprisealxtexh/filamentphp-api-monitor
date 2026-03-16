<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('filament-api-monitor.table_prefix') . 'blocklist', function (Blueprint $table) {
            $table->id();
            $table->enum('block_type', ['ip', 'key', 'both'])->default('ip');
            $table->string('ip_address')->nullable()->index();
            $table->foreignId('api_key_id')->nullable()->constrained('api_keys')->cascadeOnDelete();
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('unblocked_at')->nullable();
            $table->timestamps();

            $table->unique(['block_type', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('filament-api-monitor.table_prefix') . 'blocklist');
    }
};
