<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nbm')->nullable()->unique()->after('email')->comment('Nomor Baku Muhammadiyah');
            $table->foreignId('ortom_id')->nullable()->constrained('ortoms')->nullOnDelete()->after('nbm');
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete()->after('ortom_id');
            $table->boolean('is_active')->default(true)->after('role_id');
            $table->index(['ortom_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['ortom_id']);
            $table->dropForeign(['role_id']);
            $table->dropIndex(['ortom_id', 'is_active']);
            $table->dropColumn(['nbm', 'ortom_id', 'role_id', 'is_active']);
        });
    }
};
