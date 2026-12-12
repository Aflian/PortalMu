<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'super-admin' => 'Super Admin',
            'editor-mpi' => 'Editor MPI',
            'admin-ortom' => 'Admin Ortom',
            'kontributor' => 'Kontributor',
            'publik' => 'Publik',
        ] as $name => $displayName) {
            Role::query()->updateOrCreate(['name' => $name], ['display_name' => $displayName]);
        }
    }
}
