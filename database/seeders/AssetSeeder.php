<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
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
            ['name' => 'Demo Tanah Wakaf', 'asset_type' => 'tanah', 'area_m2' => 500, 'wakaf_status' => 'proses'],
            ['name' => 'Demo Gedung Pertemuan', 'asset_type' => 'gedung', 'area_m2' => 180, 'wakaf_status' => 'belum'],
            ['name' => 'Demo Kendaraan Operasional', 'asset_type' => 'kendaraan', 'area_m2' => null, 'vehicle_kind' => 'Kendaraan (Demo)', 'wakaf_status' => 'belum'],
        ] as $item) {
            Asset::query()->updateOrCreate(
                ['name' => $item['name'], 'ortom_id' => $ortom->id],
                [
                    ...$item,
                    'description' => 'Data demonstrasi, bukan inventaris resmi.',
                    'certificate_number' => null,
                    'estimated_value' => null,
                    'acquired_year' => null,
                    'is_verified' => false,
                    'verified_by' => null,
                    'verified_at' => null,
                    'created_by' => $creator->id,
                ],
            );
        }
    }
}
