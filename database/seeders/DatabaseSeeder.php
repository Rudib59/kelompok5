<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            KategoriSeeder::class,
            UserSeeder::class,
            KampanyeSeeder::class,
            PenggalangDemoSeeder::class,   // akun penggalang demo lengkap dengan kampanye & donasi
            DonasiSeeder::class,      // hanya berjalan bila SEED_DEMO_DONASI=true
        ]);
    }
}
