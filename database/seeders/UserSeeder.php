<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun staf awal (password otomatis di-hash oleh cast 'hashed').
     *   Admin    : admin@kursusku.test    / Admin12345
     *   Operator : operator@kursusku.test / Operator12345
     * Aman dijalankan berulang (updateOrCreate pada email).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kursusku.test'],
            [
                'name' => 'Admin KursusKu',
                'username' => 'admin',
                'password' => 'Admin12345',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::updateOrCreate(
            ['email' => 'operator@kursusku.test'],
            [
                'name' => 'Operator KursusKu',
                'username' => 'operator',
                'password' => 'Operator12345',
                'role' => User::ROLE_OPERATOR,
            ],
        );
    }
}
