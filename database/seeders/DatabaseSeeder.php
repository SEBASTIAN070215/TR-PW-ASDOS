<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@bengkel.test',
            'password' => bcrypt('password'),
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@bengkel.test',
            'password' => bcrypt('password'),
            'phone' => '081298765432',
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@bengkel.test',
            'password' => bcrypt('password'),
            'phone' => '081311223344',
            'role' => 'user',
        ]);

        ServiceType::insert([
            [
                'name' => 'Servis Ringan & Ganti Oli',
                'description' => 'Pengecekan standar 15 titik, pembersihan filter udara, dan penggantian oli mesin.',
                'base_price' => 150000,
                'estimated_duration' => 60,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tune Up & Servis Injeksi',
                'description' => 'Pembersihan throttle body, kalibrasi injektor, dan penyetelan performa mesin.',
                'base_price' => 300000,
                'estimated_duration' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Servis Rem & Kaki-Kaki',
                'description' => 'Pengecekan kampas rem depan-belakang, minyak rem, serta suspensi kendaraan.',
                'base_price' => 200000,
                'estimated_duration' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Mechanic::insert([
            [
                'name' => 'Bang Jago',
                'specialty' => 'Mesin & Kelistrikan',
                'daily_quota' => 4,
                'total_handled' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mas Eko',
                'specialty' => 'Kaki-Kaki & Pengereman',
                'daily_quota' => 3,
                'total_handled' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}