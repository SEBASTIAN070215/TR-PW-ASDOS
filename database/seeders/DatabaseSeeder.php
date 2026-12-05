<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Bengkel', 'email' => 'admin@bengkel.test',
            'password' => Hash::make('password'), 'role' => 'admin', 'phone' => '081200000001',
        ]);
        User::create([
            'name' => 'Pelanggan Demo', 'email' => 'user@bengkel.test',
            'password' => Hash::make('password'), 'role' => 'user', 'phone' => '081200000002',
        ]);

        $services = [
            ['Ganti Oli Mesin', 'Penggantian oli mesin + cek filter.', 75000, 30],
            ['Tune Up', 'Pembersihan karburator/injektor, busi, dan setel mesin.', 150000, 90],
            ['Service Rem', 'Pemeriksaan dan penggantian kampas rem.', 120000, 60],
            ['Service Besar', 'Overhaul mesin menyeluruh.', 650000, 240],
            ['Ganti Ban', 'Pemasangan dan balancing ban.', 90000, 45],
        ];
        foreach ($services as [$name, $desc, $price, $dur]) {
            ServiceType::create(['name' => $name, 'description' => $desc, 'price' => $price, 'duration_minutes' => $dur]);
        }

        $mechanics = [
            ['Budi Santoso', 'Mesin', 5],
            ['Andi Wijaya', 'Kelistrikan', 4],
            ['Rudi Hartono', 'Rem & Suspensi', 6],
        ];
        foreach ($mechanics as [$name, $spec, $quota]) {
            Mechanic::create(['name' => $name, 'specialty' => $spec, 'daily_quota' => $quota, 'is_active' => true]);
        }
    }
}
