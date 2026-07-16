<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lapangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Lapangan',
            'email' => 'admin@lapangan.com',
            'role' => 'admin_lapangan',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Member Futsal',
            'email' => 'member@lapangan.com',
            'role' => 'member',
            'password' => Hash::make('12345678'),
        ]);

        Lapangan::create([
            'nama_lapangan' => 'Lapangan Futsal A',
            'harga_per_jam' => 100000,
            'foto_lapangan' => null,
        ]);

        Lapangan::create([
            'nama_lapangan' => 'Lapangan Futsal B',
            'harga_per_jam' => 120000,
            'foto_lapangan' => null,
        ]);
    }
}