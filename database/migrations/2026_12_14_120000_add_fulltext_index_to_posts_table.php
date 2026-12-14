<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('posts', function (Blueprint $table): void {
            $table->fullText(['title', 'excerpt', 'content'], 'ft_posts_search');
        });
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropFullText('ft_posts_search');
        });
    }
};
