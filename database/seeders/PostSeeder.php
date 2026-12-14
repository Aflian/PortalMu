<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ortom;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $editor = User::query()->where('email', 'editor@example.com')->first();
        $kontributorPm = User::query()->where('email', 'kontributor.pm@example.com')->first();
        $author = $editor ?? $kontributorPm ?? User::query()->first();

        if (! $author) {
            return;
        }

        $categories = Category::query()->pluck('id', 'slug');
        $tags = Tag::query()->pluck('id', 'slug');
        $ortoms = Ortom::query()->pluck('id', 'code');

        $items = [
            [
                'title' => 'PCM Bangkinang Kota Gelar Pengajian Ahad Pagi',
                'slug' => 'pcm-bangkinang-kota-gelar-pengajian-ahad-pagi',
                'excerpt' => 'Jamaah memadati pengajian ahad pagi dengan tema penguatan ukhuwah dan khidmat persyarikatan.',
                'content' => "Pimpinan Cabang Muhammadiyah (PCM) Bangkinang Kota menggelar pengajian ahad pagi bersama jamaah dan warga sekitar.\n\nKajian menekankan pentingnya ukhuwah, kepedulian sosial, dan konsistensi amal usaha Muhammadiyah di tingkat ranting.\n\nPCM mengajak seluruh anggota untuk menjaga semangat dakwah yang mencerahkan serta memperkuat layanan kepada masyarakat.",
                'status' => 'published',
                'published_at' => now()->subHours(2),
                'ortom_code' => 'PCM',
                'category_slug' => 'dakwah',
                'tag_slugs' => ['kajianahdan'],
                'author' => $editor ?? $author,
            ],
            [
                'title' => 'IPM Bangkinang Kota Adakan Pelatihan Jurnalistik Pelajar',
                'slug' => 'ipm-bangkinang-kota-adakan-pelatihan-jurnalistik-pelajar',
                'excerpt' => 'Pelajar kader IPM belajar dasar reportase, penulisan berita, dan etika media.',
                'content' => "Ikatan Pelajar Muhammadiyah (IPM) Bangkinang Kota menyelenggarakan pelatihan jurnalistik untuk kader pelajar.\n\nMateri mencakup teknik wawancara, penulisan lead berita, verifikasi informasi, dan etika publikasi.\n\nKegiatan ini diharapkan melahirkan kader yang cakap menyampaikan kabar persyarikatan secara santun dan akurat.",
                'status' => 'published',
                'published_at' => now()->subHours(5),
                'ortom_code' => 'IPM',
                'category_slug' => 'pendidikan',
                'tag_slugs' => ['aum'],
                'author' => $kontributorPm ?? $author,
            ],
            [
                'title' => 'Lazismu Salurkan Paket Sembako untuk Warga Duafa',
                'slug' => 'lazismu-salurkan-paket-sembako-untuk-warga-duafa',
                'excerpt' => 'Penyaluran bantuan dilakukan bersama relawan untuk warga yang membutuhkan di Bangkinang Kota.',
                'content' => "Lazismu PCM Bangkinang Kota menyalurkan paket sembako kepada warga duafa.\n\nProgram ini merupakan bagian dari gerakan solidaritas persyarikatan untuk meringankan kebutuhan dasar keluarga penerima manfaat.\n\nRelawan mencatat penyaluran secara tertib agar bantuan tepat sasaran dan terdokumentasi.",
                'status' => 'published',
                'published_at' => now()->subDay(),
                'ortom_code' => 'PCM',
                'category_slug' => 'sosial-lazismu',
                'tag_slugs' => ['lazismu'],
                'author' => $editor ?? $author,
            ],
            [
                'title' => 'Pemuda Muhammadiyah Rapat Koordinasi Program Kerja',
                'slug' => 'pemuda-muhammadiyah-rapat-koordinasi-program-kerja',
                'excerpt' => 'Rapat membahas agenda dakwah, kaderisasi, dan kolaborasi kegiatan sosial.',
                'content' => "Pemuda Muhammadiyah Bangkinang Kota mengadakan rapat koordinasi program kerja periode berjalan.\n\nAgenda mencakup penguatan kajian kader, kegiatan olahraga, serta aksi sosial bersama Lazismu.\n\nPeserta sepakat menyusun kalender kegiatan yang realistis dan mudah dipantau.",
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'ortom_code' => 'PM',
                'category_slug' => 'rilis-cabang',
                'tag_slugs' => ['musycabbangkinang'],
                'author' => $kontributorPm ?? $author,
            ],
            [
                'title' => 'Aisyiyah Bangkinang Kota Bahas Penguatan Keluarga Sakinah',
                'slug' => 'aisyiyah-bangkinang-kota-bahas-penguatan-keluarga-sakinah',
                'excerpt' => 'Majelis kajian membahas peran keluarga dalam pendidikan karakter dan ketahanan sosial.',
                'content' => "'Aisyiyah Bangkinang Kota mengadakan majelis kajian dengan fokus penguatan keluarga sakinah.\n\nPeserta berdiskusi tentang pendampingan anak, literasi keluarga, dan peran perempuan dalam dakwah kemasyarakatan.\n\nKegiatan ditutup dengan rencana tindak lanjut di tingkat ranting.",
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'ortom_code' => 'ASY',
                'category_slug' => 'dakwah',
                'tag_slugs' => ['hut-muhammadiyah'],
                'author' => $editor ?? $author,
            ],
            [
                'title' => 'Refleksi Milad Muhammadiyah: Merawat Amal Usaha yang Mencerahkan',
                'slug' => 'refleksi-milad-muhammadiyah-merawat-amal-usaha-yang-mencerahkan',
                'excerpt' => 'Tulisan opini tentang konsistensi amal usaha dan layanan persyarikatan bagi warga.',
                'content' => "Muhammadiyah tumbuh melalui kerja nyata: sekolah, layanan kesehatan, panti asuhan, dan gerakan sosial.\n\nDi Bangkinang Kota, tantangan berikutnya adalah memastikan setiap amal usaha terkelola rapi, terbuka, dan memberi manfaat yang mudah dirasakan warga.\n\nMomentum milad menjadi pengingat bahwa dakwah bukan hanya ucapan, tetapi layanan yang konsisten.",
                'status' => 'published',
                'published_at' => now()->subDays(4),
                'ortom_code' => 'PCM',
                'category_slug' => 'opini',
                'tag_slugs' => ['hut-muhammadiyah', 'aum'],
                'author' => $editor ?? $author,
            ],
        ];

        foreach ($items as $item) {
            $ortomId = $ortoms[$item['ortom_code']] ?? null;
            $categoryId = $categories[$item['category_slug']] ?? null;
            $author = $item['author'];

            if (! $ortomId) {
                continue;
            }

            $post = Post::query()->withoutGlobalScope('ortom')->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $author->id,
                    'ortom_id' => $ortomId,
                    'category_id' => $categoryId,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'status' => $item['status'],
                    'published_at' => $item['published_at'],
                    'views_count' => 0,
                ]
            );

            $tagIds = collect($item['tag_slugs'])
                ->map(fn (string $slug) => $tags[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $post->tags()->sync($tagIds);
        }
    }
}
