<?php

namespace Database\Seeders;

use App\Models\MemberStatistic;
use App\Models\Ortom;
use App\Models\User;
use Illuminate\Database\Seeder;

class MemberStatisticsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $ortom = Ortom::query()->where('code', 'PCM')->first();
        $submitter = User::query()->where('email', 'editor@example.com')->first();

        if (! $ortom || ! $submitter) {
            return;
        }

        MemberStatistic::query()->updateOrCreate(
            ['ortom_id' => $ortom->id, 'period_year' => 2025, 'period_semester' => 1],
            [
                'warga_male' => 120,
                'warga_female' => 135,
                'kader_male' => 45,
                'kader_female' => 38,
                'status' => 'draft',
                'note' => 'Data demonstrasi, bukan laporan resmi.',
                'submitted_by' => $submitter->id,
                'verified_by' => null,
                'verified_at' => null,
            ],
        );
    }
}
