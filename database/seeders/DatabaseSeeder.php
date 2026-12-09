<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        Room::create([
            'nomor_kamar' => '101',
            'tipe_kamar' => 'Standard',
            'harga_per_malam' => 250000,
            'kapasitas' => 2,
            'deskripsi' => 'Kasur Queen, AC, WiFi, Kamar Mandi Dalam, TV.',
            'status' => 'tersedia',
        ]);

        Room::create([
            'nomor_kamar' => '102',
            'tipe_kamar' => 'Deluxe',
            'harga_per_malam' => 400000,
            'kapasitas' => 3,
            'deskripsi' => 'Kasur King, AC, WiFi, Air Hangat, Sarapan Pagi, Balkon.',
            'status' => 'tersedia',
        ]);

        Room::create([
            'nomor_kamar' => '201',
            'tipe_kamar' => 'Suite',
            'harga_per_malam' => 650000,
            'kapasitas' => 4,
            'deskripsi' => '2 Kasur King, Ruang Tamu, Smart TV, Kulkas Mini, Sarapan Pagi.',
            'status' => 'tersedia',
        ]);
    }
}