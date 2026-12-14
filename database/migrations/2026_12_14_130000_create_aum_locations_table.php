<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aum_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ortom_id')->constrained('ortoms');
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('aum_category', 30);
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->text('description')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_verified', 'deleted_at', 'aum_category', 'kelurahan'], 'idx_aum_map');
            $table->index('ortom_id', 'idx_aum_ortom');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aum_locations');
    }
};
