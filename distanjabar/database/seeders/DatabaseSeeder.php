<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Users
        User::factory()->create([
            'name' => 'Super Admin Distan',
            'email' => 'superadmin@jabarprov.go.id',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        User::factory()->create([
            'name' => 'Admin Pertanian',
            'email' => 'admin@jabarprov.go.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Sample Regencies Data in West Java
        $regencies = [
            ['name' => 'Bogor', 'type' => 'Kabupaten', 'sawah_area' => 45000, 'penyuluh_count' => 120, 'popt_count' => 30, 'pbt_count' => 25, 'fertilizer_amount' => 5000, 'irrigation_count' => 150],
            ['name' => 'Sukabumi', 'type' => 'Kabupaten', 'sawah_area' => 62000, 'penyuluh_count' => 140, 'popt_count' => 35, 'pbt_count' => 28, 'fertilizer_amount' => 7000, 'irrigation_count' => 200],
            ['name' => 'Cianjur', 'type' => 'Kabupaten', 'sawah_area' => 68000, 'penyuluh_count' => 150, 'popt_count' => 40, 'pbt_count' => 30, 'fertilizer_amount' => 8500, 'irrigation_count' => 220],
            ['name' => 'Bandung', 'type' => 'Kabupaten', 'sawah_area' => 35000, 'penyuluh_count' => 110, 'popt_count' => 25, 'pbt_count' => 20, 'fertilizer_amount' => 4500, 'irrigation_count' => 130],
            ['name' => 'Garut', 'type' => 'Kabupaten', 'sawah_area' => 42000, 'penyuluh_count' => 115, 'popt_count' => 28, 'pbt_count' => 22, 'fertilizer_amount' => 5200, 'irrigation_count' => 145],
            ['name' => 'Tasikmalaya', 'type' => 'Kabupaten', 'sawah_area' => 55000, 'penyuluh_count' => 130, 'popt_count' => 32, 'pbt_count' => 27, 'fertilizer_amount' => 6500, 'irrigation_count' => 180],
            ['name' => 'Ciamis', 'type' => 'Kabupaten', 'sawah_area' => 48000, 'penyuluh_count' => 125, 'popt_count' => 30, 'pbt_count' => 25, 'fertilizer_amount' => 5800, 'irrigation_count' => 160],
            ['name' => 'Kuningan', 'type' => 'Kabupaten', 'sawah_area' => 28000, 'penyuluh_count' => 95, 'popt_count' => 20, 'pbt_count' => 18, 'fertilizer_amount' => 3800, 'irrigation_count' => 110],
            ['name' => 'Cirebon', 'type' => 'Kabupaten', 'sawah_area' => 53000, 'penyuluh_count' => 135, 'popt_count' => 34, 'pbt_count' => 29, 'fertilizer_amount' => 6800, 'irrigation_count' => 190],
            ['name' => 'Majalengka', 'type' => 'Kabupaten', 'sawah_area' => 51000, 'penyuluh_count' => 128, 'popt_count' => 31, 'pbt_count' => 26, 'fertilizer_amount' => 6200, 'irrigation_count' => 175],
            ['name' => 'Sumedang', 'type' => 'Kabupaten', 'sawah_area' => 32000, 'penyuluh_count' => 105, 'popt_count' => 24, 'pbt_count' => 21, 'fertilizer_amount' => 4200, 'irrigation_count' => 125],
            ['name' => 'Indramayu', 'type' => 'Kabupaten', 'sawah_area' => 110000, 'penyuluh_count' => 180, 'popt_count' => 55, 'pbt_count' => 45, 'fertilizer_amount' => 15000, 'irrigation_count' => 350],
            ['name' => 'Subang', 'type' => 'Kabupaten', 'sawah_area' => 85000, 'penyuluh_count' => 160, 'popt_count' => 48, 'pbt_count' => 38, 'fertilizer_amount' => 11000, 'irrigation_count' => 280],
            ['name' => 'Purwakarta', 'type' => 'Kabupaten', 'sawah_area' => 18000, 'penyuluh_count' => 80, 'popt_count' => 15, 'pbt_count' => 12, 'fertilizer_amount' => 2500, 'irrigation_count' => 90],
            ['name' => 'Karawang', 'type' => 'Kabupaten', 'sawah_area' => 95000, 'penyuluh_count' => 170, 'popt_count' => 52, 'pbt_count' => 42, 'fertilizer_amount' => 13000, 'irrigation_count' => 320],
            ['name' => 'Bekasi', 'type' => 'Kabupaten', 'sawah_area' => 41000, 'penyuluh_count' => 118, 'popt_count' => 27, 'pbt_count' => 23, 'fertilizer_amount' => 5100, 'irrigation_count' => 140],
            ['name' => 'Bandung Barat', 'type' => 'Kabupaten', 'sawah_area' => 22000, 'penyuluh_count' => 85, 'popt_count' => 18, 'pbt_count' => 15, 'fertilizer_amount' => 3000, 'irrigation_count' => 100],
            ['name' => 'Pangandaran', 'type' => 'Kabupaten', 'sawah_area' => 15000, 'penyuluh_count' => 75, 'popt_count' => 12, 'pbt_count' => 10, 'fertilizer_amount' => 2200, 'irrigation_count' => 70],
        ];

        foreach ($regencies as $data) {
            \App\Models\Regency::create($data);
        }
    }
}
