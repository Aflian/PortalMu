<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ortom_id')->constrained('ortoms');
            $table->foreignId('aum_location_id')->nullable()->constrained('aum_locations')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('description')->nullable();
            $table->string('event_type', 30)->default('pengajian');
            $table->string('location_name', 180)->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->string('recurrence', 20)->default('none');
            $table->date('recurrence_until')->nullable();
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'deleted_at', 'start_time'], 'idx_events_upcoming');
            $table->index('ortom_id', 'idx_events_ortom');
            $table->index('aum_location_id', 'idx_events_aum');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
