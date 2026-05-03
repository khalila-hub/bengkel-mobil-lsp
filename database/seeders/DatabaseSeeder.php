<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Sparepart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 5 User Default per Role ─────────────────────────────────────
        $users = [
            ['name' => 'Admin Bengkel',   'email' => 'admin@gmail.com',    'role' => 'admin'],
            ['name' => 'Customer Demo',   'email' => 'customer@gmail.com', 'role' => 'customer'],
            ['name' => 'Mekanik Handal',  'email' => 'mekanik@gmail.com',  'role' => 'mekanik'],
            ['name' => 'Kasir Rapi',      'email' => 'kasir@gmail.com',    'role' => 'kasir'],
            ['name' => 'Owner Utama',     'email' => 'owner@gmail.com',    'role' => 'owner'],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                ['name' => $u['name'], 'password' => Hash::make('123456'), 'role' => $u['role']]
            );
        }

        // ── Services ────────────────────────────────────────────────────
        $services = [
            ['name' => 'Ganti Oli',       'description' => 'Penggantian oli mesin standar',              'price' => 150000],
            ['name' => 'Tune Up',          'description' => 'Servis tune up lengkap mesin',               'price' => 350000],
            ['name' => 'Ganti Ban',        'description' => 'Penggantian ban + balancing',                'price' => 250000],
            ['name' => 'Servis AC',        'description' => 'Pembersihan dan pengisian freon AC',         'price' => 400000],
            ['name' => 'Rem & Kopling',    'description' => 'Pengecekan dan perbaikan sistem rem',        'price' => 300000],
            ['name' => 'Cuci Motor',       'description' => 'Cuci bersih eksterior kendaraan',            'price' =>  50000],
        ];

        foreach ($services as $s) {
            Service::firstOrCreate(['name' => $s['name']], $s);
        }

        // ── Spareparts ───────────────────────────────────────────────────
        $spareparts = [
            ['name' => 'Oli Shell Helix',   'brand' => 'Shell',    'price' =>  85000, 'stock' => 50],
            ['name' => 'Filter Oli',         'brand' => 'Toyota',   'price' =>  35000, 'stock' => 30],
            ['name' => 'Busi NGK',           'brand' => 'NGK',      'price' =>  25000, 'stock' => 60],
            ['name' => 'Kampas Rem Depan',   'brand' => 'Bendix',   'price' => 120000, 'stock' => 15],
            ['name' => 'Aki GS Astra',       'brand' => 'GS',       'price' => 650000, 'stock' =>  8],
            ['name' => 'Filter Udara',       'brand' => 'Honda',    'price' =>  45000, 'stock' =>  4],
            ['name' => 'Freon AC R134a',     'brand' => 'Denso',    'price' => 180000, 'stock' => 20],
            ['name' => 'Timing Belt',        'brand' => 'Gates',    'price' => 320000, 'stock' =>  3],
        ];

        foreach ($spareparts as $sp) {
            Sparepart::firstOrCreate(['name' => $sp['name']], $sp);
        }
    }
}
