<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('province_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('code', 50);
            $table->string('name', 150);

            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'province_id',
                'code',
            ]);

            $table->index([
                'province_id',
                'name',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};