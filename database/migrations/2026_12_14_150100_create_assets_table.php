<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ortom_id')->constrained('ortoms');
            $table->foreignId('aum_location_id')->nullable()->constrained('aum_locations')->nullOnDelete();
            $table->string('asset_type', 20);
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->decimal('area_m2', 14, 2)->nullable();
            $table->string('vehicle_kind', 60)->nullable();
            $table->string('wakaf_status', 20)->default('belum');
            $table->string('certificate_number', 100)->nullable();
            $table->decimal('estimated_value', 16, 2)->nullable();
            $table->unsignedSmallInteger('acquired_year')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_verified', 'deleted_at', 'asset_type'], 'idx_assets_public');
            $table->index('ortom_id', 'idx_assets_ortom');
            $table->index('aum_location_id', 'idx_assets_location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
