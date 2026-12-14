<?php

namespace Database\Seeders;

use App\Models\Ortom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            OrtomSeeder::class,
            PermissionSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
        ]);

        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => 'superadmin@example.com'],
            ['name' => 'Super Admin', 'nbm' => 'NBM-000001', 'password' => 'password', 'role_id' => Role::query()->where('name', 'super-admin')->value('id'), 'is_active' => true],
        );

        User::query()->updateOrCreate(
            ['email' => 'kontributor.pm@example.com'],
            ['name' => 'Kontributor PM', 'nbm' => 'NBM-100001', 'password' => 'password', 'ortom_id' => Ortom::query()->where('code', 'PM')->value('id'), 'role_id' => Role::query()->where('name', 'kontributor')->value('id'), 'is_active' => true],
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@example.com'],
            ['name' => 'Editor MPI', 'nbm' => 'NBM-200001', 'password' => 'password', 'role_id' => Role::query()->where('name', 'editor-mpi')->value('id'), 'is_active' => true],
        );

        if (app()->environment('local')) {
            $this->call([
                PostSeeder::class,
            ]);
        }
    }
}
