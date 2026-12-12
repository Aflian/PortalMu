<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'berita.buat' => 'berita',
            'berita.ubah_sendiri' => 'berita',
            'berita.ubah_ortom' => 'berita',
            'berita.moderasi' => 'berita',
            'berita.terbitkan' => 'berita',
            'berita.hapus' => 'berita',
            'media.kelola' => 'media',
            'ortom.kelola' => 'ortom',
            'pengguna.kelola' => 'pengguna',
            'aum.kelola' => 'aum',
            'aum.verifikasi' => 'aum',
            'statistik.kirim' => 'statistik',
            'statistik.verifikasi' => 'statistik',
            'kader.kelola' => 'kader',
            'aset.kelola' => 'aset',
            'aset.verifikasi' => 'aset',
            'agenda.kelola' => 'agenda',
            'dokumen.kelola' => 'dokumen',
            'analitik.lihat' => 'analitik',
            'peran.kelola' => 'peran',
            'kategori.kelola' => 'kategori',
        ];

        foreach ($permissions as $name => $module) {
            Permission::query()->updateOrCreate(['name' => $name], ['module' => $module]);
        }

        $grants = [
            'super-admin' => array_keys($permissions),
            'editor-mpi' => ['berita.buat', 'berita.ubah_sendiri', 'berita.moderasi', 'berita.terbitkan', 'berita.hapus', 'media.kelola', 'aum.kelola', 'aum.verifikasi', 'statistik.verifikasi', 'agenda.kelola', 'dokumen.kelola', 'analitik.lihat', 'kategori.kelola'],
            'admin-ortom' => ['berita.buat', 'berita.ubah_sendiri', 'berita.ubah_ortom', 'berita.hapus', 'media.kelola', 'pengguna.kelola', 'aum.kelola', 'statistik.kirim', 'kader.kelola', 'aset.kelola', 'agenda.kelola', 'dokumen.kelola', 'analitik.lihat'],
            'kontributor' => ['berita.buat', 'berita.ubah_sendiri', 'media.kelola'],
            'publik' => [],
        ];

        foreach ($grants as $roleName => $permissionNames) {
            $role = Role::query()->where('name', $roleName)->firstOrFail();
            $role->permissions()->sync(Permission::query()->whereIn('name', $permissionNames)->pluck('id'));
            $role->clearPermissionCache();
        }
    }
}
