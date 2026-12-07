<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun administrator awal. Segera ganti password setelah login.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fuaditechcare.com'],
            [
                'name'     => 'Admin Fuadi Tech Care',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
