<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin utama
        User::updateOrCreate(
            ['email' => 'admin@kantin.test'],
            [
                'nama'     => 'Admin Kantin',
                'password' => Hash::make('12345678'), // ganti kalau mau
                'role'     => 'admin',
            ]
        );

        // Kasir contoh
        User::updateOrCreate(
            ['email' => 'kasir@kantin.test'],
            [
                'nama'     => 'Kasir Kantin',
                'password' => Hash::make('12345678'), // sama, bisa diganti
                'role'     => 'kasir',
            ]
        );
    }
}
