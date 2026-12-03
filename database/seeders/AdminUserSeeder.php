<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Dipertahankan agar perintah lama tetap jalan: kini memanggil UserSeeder (admin + operator). */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
    }
}
