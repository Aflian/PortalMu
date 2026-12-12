<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ortoms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Kode singkatan, mis. PCM, PM, ASY, IPM, IMM, NA, TS, HW, PRM-PL, AUM');
            $table->string('name');
            $table->enum('type', ['pcm', 'ortom', 'ranting', 'aum'])->default('ortom');
            $table->foreignId('parent_id')->nullable()->constrained('ortoms')->nullOnDelete();
            $table->string('badge_color', 7)->nullable()->comment('Hex color untuk badge identitas unit');
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'is_active']);
            $table->index(['parent_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ortoms');
    }
};
