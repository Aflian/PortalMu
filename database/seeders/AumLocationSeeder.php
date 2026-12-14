<?php

namespace Database\Seeders;

use App\Models\AumLocation;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class AumLocationSeeder extends Seeder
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
            ['name' => 'Demo Masjid Muhammadiyah', 'slug' => 'demo-masjid-muhammadiyah', 'aum_category' => 'masjid', 'latitude' => 0.34521000, 'longitude' => 101.02472000],
            ['name' => 'Demo Sekolah Muhammadiyah', 'slug' => 'demo-sekolah-muhammadiyah', 'aum_category' => 'sekolah', 'latitude' => 0.34185000, 'longitude' => 101.02012000],
            ['name' => 'Demo Klinik Muhammadiyah', 'slug' => 'demo-klinik-muhammadiyah', 'aum_category' => 'klinik', 'latitude' => 0.34876000, 'longitude' => 101.03214000],
        ] as $item) {
            AumLocation::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'ortom_id' => $ortom->id,
                    'kecamatan' => 'Bangkinang Kota',
                    'kelurahan' => 'Contoh (Demo)',
                    'address' => 'Alamat demonstrasi — bukan lokasi riil',
                    'description' => 'Data demonstrasi untuk pengembangan lokal; bukan data lokasi terverifikasi.',
                    'is_verified' => false,
                    'created_by' => $creator->id,
                ],
            );
        }
    }
}
