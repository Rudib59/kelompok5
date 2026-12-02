<?php

namespace Database\Seeders;

use App\Models\Donatur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Modul 6 Soal 5: password admin TIDAK lagi "password"; dibaca dari .env (tidak di-commit)
        $passwordAdmin = env('SEED_ADMIN_PASSWORD');
        abort_if(blank($passwordAdmin), 500, 'Isi SEED_ADMIN_PASSWORD di .env sebelum seeding.');

        $passwordPerRole = [
            'super_admin'     => env('SEED_SUPERADMIN_PASSWORD', $passwordAdmin),
            'admin'           => $passwordAdmin,
            'petugas'         => env('SEED_PETUGAS_PASSWORD', 'petugas123'),
            'penggalang_dana' => env('SEED_PENGGALANG_PASSWORD', 'penggalang123'),
            'donatur'         => env('SEED_DONATUR_PASSWORD', 'donatur123'),
        ];

        // Email admin bisa diganti ke email asli (mis. Gmail) lewat .env agar tidak ikut di-commit
        $akun = [
            ['Super Admin',         env('SEED_SUPERADMIN_EMAIL', 'superadmin@gmail.com'), 'super_admin'],
            ['Admin GalangKita',    env('SEED_ADMIN_EMAIL', 'admin@gmail.com'), 'admin'],
            ['Petugas Verifikator', 'petugas@gmail.com',  'petugas'],
            ['Penggalang Demo',     'penggalang@gmail.com', 'penggalang_dana'],
            ['Donatur Satu',        'donatur1@gmail.com', 'donatur'],
            ['Donatur Dua',         'donatur2@gmail.com', 'donatur'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => Hash::make($passwordPerRole[$role])]
            );
            $user->syncRoles($role);

            // Penggalang dana juga bisa berdonasi, jadi tetap punya data donatur
            if (in_array($role, ['donatur', 'penggalang_dana'], true)) {
                Donatur::updateOrCreate(
                    ['email' => $email],
                    ['user_id' => $user->id, 'nama' => $nama, 'no_telepon' => '081234567890']
                );
            }
        }
    }
}
