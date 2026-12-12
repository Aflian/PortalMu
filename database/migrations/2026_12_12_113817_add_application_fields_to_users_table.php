<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->after('role_id');
            $table->enum('application_status', ['pending', 'approved', 'rejected'])->default('pending')->after('whatsapp_number');
            $table->string('application_note')->nullable()->after('application_status');
            $table->timestamp('application_processed_at')->nullable()->after('application_note');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_number',
                'application_status',
                'application_note',
                'application_processed_at',
            ]);
        });
    }
};
