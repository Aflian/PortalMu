<?php

namespace Database\Seeders;

use App\Models\CadreMember;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class CadreMemberSeeder extends Seeder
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
            ['full_name' => 'Contoh Kader Demo 1', 'gender' => 'L', 'position' => 'Pengurus (Demo)'],
            ['full_name' => 'Contoh Kader Demo 2', 'gender' => 'P', 'position' => 'Anggota (Demo)'],
        ] as $index => $item) {
            CadreMember::query()->updateOrCreate(
                ['nbm' => 'DEMO-NBM-'.($index + 1)],
                [
                    ...$item,
                    'ortom_id' => $ortom->id,
                    'user_id' => null,
                    'birth_date' => null,
                    'phone' => null,
                    'address' => 'Data demonstrasi',
                    'join_year' => (int) now()->year - 1,
                    'is_active' => true,
                    'created_by' => $creator->id,
                ],
            );
        }
    }
}
