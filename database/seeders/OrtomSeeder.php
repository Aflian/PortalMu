<?php

namespace Database\Seeders;

use App\Models\Ortom;
use Illuminate\Database\Seeder;

class OrtomSeeder extends Seeder
{
    public function run(): void
    {
        $pcm = Ortom::query()->updateOrCreate(
            ['code' => 'PCM'],
            ['name' => 'PCM Bangkinang Kota', 'type' => 'pcm', 'parent_id' => null, 'badge_color' => '#006837', 'kecamatan' => 'Bangkinang Kota', 'kelurahan' => null, 'is_active' => true],
        );

        foreach ([
            ['PM', 'Pemuda Muhammadiyah', '#0B5FA5'],
            ['ASY', "'Aisyiyah Bangkinang Kota", '#064E3B'],
            ['IPM', 'Ikatan Pelajar Muhammadiyah', '#D4AF37'],
            ['IMM', 'Ikatan Mahasiswa Muhammadiyah', '#B91C1C'],
            ['NA', "Nasyiatul 'Aisyiyah", '#0D9488'],
            ['TS', 'Tapak Suci Putera Muhammadiyah', '#991B1B'],
            ['HW', 'Hizbul Wathan', '#15803D'],
        ] as [$code, $name, $badgeColor]) {
            Ortom::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'type' => 'ortom', 'parent_id' => $pcm->id, 'badge_color' => $badgeColor, 'is_active' => true],
            );
        }

        Ortom::query()->updateOrCreate(
            ['code' => 'PRM-PL'],
            ['name' => 'Pimpinan Ranting Pulau Lawas', 'type' => 'ranting', 'parent_id' => $pcm->id, 'badge_color' => '#1D4ED8', 'kecamatan' => 'Bangkinang Kota', 'kelurahan' => 'Pulau Lawas', 'is_active' => true],
        );

        Ortom::query()->updateOrCreate(
            ['code' => 'AUM'],
            ['name' => 'Amal Usaha Muhammadiyah', 'type' => 'aum', 'parent_id' => $pcm->id, 'badge_color' => '#4338CA', 'is_active' => true],
        );
    }
}
