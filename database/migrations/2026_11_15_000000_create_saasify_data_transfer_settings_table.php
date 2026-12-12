<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saasify_data_transfer_settings', function (Blueprint $table): void {
            $table->string('key', 64)->primary();
            $table->jsonb('settings');
            $table->timestamps();
        });

        Schema::create('saasify_data_transfer_resources', function (Blueprint $table): void {
            $table->id();
            $table->string('panel', 64)->default('admin');
            $table->string('resource');
            $table->string('model');
            $table->boolean('import_enabled')->default(true);
            $table->boolean('export_enabled')->default(true);
            $table->string('export_format', 16)->nullable();
            $table->string('duplicate_strategy', 16)->default('update');
            $table->jsonb('unique_columns')->nullable();
            $table->jsonb('import_columns')->nullable();
            $table->jsonb('export_columns')->nullable();
            $table->timestamps();

            $table->unique(['panel', 'resource']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saasify_data_transfer_resources');
        Schema::dropIfExists('saasify_data_transfer_settings');
    }
};
