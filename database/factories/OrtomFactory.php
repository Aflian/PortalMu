<?php

namespace Database\Factories;

use App\Models\Ortom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ortom>
 */
class OrtomFactory extends Factory
{
    protected $model = Ortom::class;

    public function definition(): array
    {
        $ortoms = [
            ['code' => 'PCM', 'name' => 'PCM Bangkinang Kota', 'type' => 'pcm', 'badge_color' => '#006837', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'PM', 'name' => 'Pemuda Muhammadiyah', 'type' => 'ortom', 'badge_color' => '#0B5FA5', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'ASY', 'name' => '\'Aisyiyah Bangkinang Kota', 'type' => 'ortom', 'badge_color' => '#064E3B', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'IPM', 'name' => 'Ikatan Pelajar Muhammadiyah', 'type' => 'ortom', 'badge_color' => '#D4AF37', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'IMM', 'name' => 'Ikatan Mahasiswa Muhammadiyah', 'type' => 'ortom', 'badge_color' => '#B91C1C', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'NA', 'name' => 'Nasyiatul \'Aisyiyah', 'type' => 'ortom', 'badge_color' => '#0D9488', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'TS', 'name' => 'Tapak Suci Putera Muhammadiyah', 'type' => 'ortom', 'badge_color' => '#991B1B', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'HW', 'name' => 'Hizbul Wathan', 'type' => 'ortom', 'badge_color' => '#15803D', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
            ['code' => 'PRM-PL', 'name' => 'Pimpinan Ranting Pulau Lawas', 'type' => 'ranting', 'badge_color' => '#1D4ED8', 'kecamatan' => 'Pulau Lawas', 'kelurahan' => 'Pulau Lawas'],
            ['code' => 'AUM', 'name' => 'Amal Usaha Muhammadiyah', 'type' => 'aum', 'badge_color' => '#4338CA', 'kecamatan' => 'Bangkinang', 'kelurahan' => 'Bangkinang'],
        ];

        static $index = 0;
        $data = $ortoms[$index % count($ortoms)];
        $index++;

        return [
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'parent_id' => $data['type'] === 'pcm' ? null : 1,
            'badge_color' => $data['badge_color'],
            'kecamatan' => $data['kecamatan'],
            'kelurahan' => $data['kelurahan'],
            'description' => null,
            'is_active' => true,
        ];
    }
}
