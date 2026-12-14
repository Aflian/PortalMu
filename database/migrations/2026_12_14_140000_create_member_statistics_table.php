<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ortom_id')->constrained('ortoms');
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_semester');
            $table->unsignedInteger('warga_male')->default(0);
            $table->unsignedInteger('warga_female')->default(0);
            $table->unsignedInteger('kader_male')->default(0);
            $table->unsignedInteger('kader_female')->default(0);
            $table->string('status', 20)->default('draft');
            $table->string('note', 255)->nullable();
            $table->foreignId('submitted_by')->constrained('users');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['ortom_id', 'period_year', 'period_semester'], 'uq_ms_period');
            $table->index(['status', 'period_year', 'period_semester'], 'idx_ms_public');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_statistics');
    }
};
