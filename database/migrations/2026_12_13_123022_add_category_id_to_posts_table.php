<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('ortom_id')->constrained()->nullOnDelete();
            $table->index(['category_id', 'status', 'deleted_at', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['category_id', 'status', 'deleted_at', 'published_at']);
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
