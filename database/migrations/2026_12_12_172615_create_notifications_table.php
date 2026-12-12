<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Database notifications table (same schema Laravel's
     * `notifications:table` command creates). Filament's notification
     * badge/mailbox queries this table on every panel page, so a fresh
     * install without it fails with "no such table: notifications".
     * Guarded with hasTable so apps that already ran their own
     * notifications migration do not crash on a duplicate create.
     */
    public function up(): void
    {
        if (Schema::hasTable('notifications')) {
            return;
        }

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
