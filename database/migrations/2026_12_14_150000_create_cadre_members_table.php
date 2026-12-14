<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cadre_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ortom_id')->constrained('ortoms');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nbm', 25)->nullable()->unique('uq_cadre_nbm');
            $table->string('full_name', 150);
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('position', 100)->nullable();
            $table->unsignedSmallInteger('join_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['ortom_id', 'is_active', 'deleted_at'], 'idx_cadre_ortom');
            $table->index('user_id', 'idx_cadre_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cadre_members');
    }
};
