<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            $table->string('group', 100)
                ->default('general')
                ->index();

            $table->string('key', 150)
                ->unique();

            $table->longText('value')->nullable();

            $table->string('type', 30)
                ->default('string');

            $table->text('description')->nullable();

            $table->boolean('is_public')
                ->default(false);

            $table->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};