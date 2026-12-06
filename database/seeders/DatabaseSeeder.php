<?php

namespace Database\Seeders;

use App\Models\Mechanic;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
            ['Ganti Oli Mesin', 'Penggantian oli mesin + cek filter.', 75000, 30, 'ganti-oli.jpg'],
            ['Tune Up', 'Pembersihan karburator/injektor, busi, dan setel mesin.', 150000, 90, 'tune-up.jpg'],
            ['Service Rem', 'Pemeriksaan dan penggantian kampas rem.', 120000, 60, 'service-rem.jpg'],
            ['Service Besar', 'Overhaul mesin menyeluruh.', 650000, 240, 'service-besar.jpg'],
            ['Ganti Ban', 'Pemasangan dan balancing ban.', 90000, 45, 'ganti-ban.jpg'],
        ];
        foreach ($services as [$name, $desc, $price, $dur, $img]) {
            ServiceType::create([
                'name' => $name, 'description' => $desc, 'price' => $price, 'duration_minutes' => $dur,
                'image' => $this->copyImage($img, 'service-types'),
            ]);
        }

        $mechanics = [
            ['Budi Santoso', 'Mesin', 5, 'budi.jpg'],
            ['Andi Wijaya', 'Kelistrikan', 4, 'andi.jpg'],
            ['Rudi Hartono', 'Rem & Suspensi', 6, 'rudi.jpg'],
        ];
        foreach ($mechanics as [$name, $spec, $quota, $img]) {
            Mechanic::create([
                'name' => $name, 'specialty' => $spec, 'daily_quota' => $quota, 'is_active' => true,
                'photo' => $this->copyImage($img, 'mechanics'),
            ]);
        }
    }


    private function copyImage(string $file, string $folder): ?string
    {
        $source = database_path('seeders/images/'.$file);
        if (! is_file($source)) {
            return null;
        }

        $dest = $folder.'/'.$file;
        Storage::disk('public')->put($dest, file_get_contents($source));

        return $dest;
    }
}
