<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $ortom = Ortom::query()->where('code', 'PCM')->first();
        $creator = User::query()->where('email', 'editor@example.com')->first();

        if (! $ortom || ! $creator) {
            return;
        }

        foreach ([
            ['slug' => 'demo-panduan-dakwah', 'title' => 'Demo: Panduan Dakwah', 'category' => 'Panduan'],
            ['slug' => 'demo-laporan-kegiatan', 'title' => 'Demo: Laporan Kegiatan', 'category' => 'Laporan'],
        ] as $item) {
            Document::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'user_id' => $creator->id,
                    'created_by' => $creator->id,
                    'ortom_id' => $ortom->id,
                    'description' => 'Metadata demonstrasi. Berkas belum disediakan; dokumen ini tidak dipublikasikan.',
                    'file_path' => 'demo/'.$item['slug'].'.pdf',
                    'file_name' => $item['slug'].'.pdf',
                    'mime_type' => 'application/pdf',
                    'file_size' => null,
                    'download_count' => 0,
                    'is_published' => false,
                    'published_at' => null,
                ],
            );
        }
    }
}
