<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (! Schema::hasColumn('documents', 'slug')) {
                $table->string('slug', 220)->nullable()->unique()->after('title');
            }
            if (! Schema::hasColumn('documents', 'description')) {
                $table->text('description')->nullable()->after('category');
            }
            if (! Schema::hasColumn('documents', 'file_name')) {
                $table->string('file_name', 255)->nullable()->after('file_path');
            }
            if (! Schema::hasColumn('documents', 'mime_type')) {
                $table->string('mime_type', 100)->nullable()->after('file_name');
            }
            if (! Schema::hasColumn('documents', 'file_size')) {
                $table->unsignedInteger('file_size')->nullable()->after('mime_type');
            }
            if (! Schema::hasColumn('documents', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('is_published');
            }
            if (! Schema::hasColumn('documents', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('documents', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // index may already exist; add defensively
        try {
            Schema::table('documents', function (Blueprint $table) {
                $table->index(['is_published', 'deleted_at', 'published_at'], 'idx_docs_public');
            });
        } catch (Throwable) {
            // index already exists
        }
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            try {
                $table->dropIndex('idx_docs_public');
            } catch (Throwable) {
            }
            if (Schema::hasColumn('documents', 'created_by')) {
                $table->dropConstrainedForeignId('created_by');
            }
            $cols = array_values(array_filter(['slug', 'description', 'file_name', 'mime_type', 'file_size', 'published_at', 'deleted_at'], fn ($c) => Schema::hasColumn('documents', $c)));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
