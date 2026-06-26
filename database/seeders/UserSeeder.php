<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@klinikbidan.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('super_admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@klinikbidan.id'],
            [
                'name' => 'Admin Klinik',
                'password' => Hash::make('password123'),
                'phone' => '081234567891',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        $pasien = User::firstOrCreate(
            ['email' => 'pasien@klinikbidan.id'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('password123'),
                'phone' => '081234567892',
                'is_active' => true,
            ]
        );
        $pasien->assignRole('pasien');
    }
}
