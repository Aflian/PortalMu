<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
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
            [
                'slug' => 'demo-pengajian-mingguan',
                'title' => 'Demo: Pengajian Mingguan',
                'event_type' => 'pengajian',
                'start_time' => now()->addWeek()->startOfWeek()->addDays(5)->setTime(19, 0),
                'end_time' => now()->addWeek()->startOfWeek()->addDays(5)->setTime(21, 0),
                'recurrence' => 'weekly',
            ],
            [
                'slug' => 'demo-musyawarah-ranting',
                'title' => 'Demo: Musyawarah Ranting',
                'event_type' => 'musyawarah',
                'start_time' => now()->addDays(10)->setTime(14, 0),
                'end_time' => now()->addDays(10)->setTime(16, 0),
                'recurrence' => 'none',
            ],
            [
                'slug' => 'demo-kegiatan-sosial',
                'title' => 'Demo: Kegiatan Sosial',
                'event_type' => 'kegiatan',
                'start_time' => now()->addDays(15)->setTime(8, 0),
                'end_time' => now()->addDays(15)->setTime(12, 0),
                'recurrence' => 'monthly',
            ],
        ] as $item) {
            Event::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'description' => 'Data demonstrasi untuk pengembangan lokal; bukan agenda resmi.',
                    'ortom_id' => $ortom->id,
                    'location_name' => 'Lokasi demonstrasi',
                    'is_published' => true,
                    'created_by' => $creator->id,
                ],
            );
        }
    }
}
