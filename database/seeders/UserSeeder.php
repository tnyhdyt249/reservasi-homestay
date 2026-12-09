<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@hotel.com',
            'no_hp' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Resepsionis Pagi',
            'email' => 'resepsionis@hotel.com',
            'no_hp' => '081234567891',
            'role' => 'resepsionis',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Budi Tamu',
            'email' => 'tamu@hotel.com',
            'no_hp' => '081234567892',
            'role' => 'tamu',
            'password' => Hash::make('password'),
        ]);
    }
}