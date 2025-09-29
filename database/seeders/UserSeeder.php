<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        User::firstOrCreate(
            ['email' => 'admin@pmi.com'],
            [
                'name' => 'Admin PMI',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // Create Petugas
        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => 'petugas' . str_pad($i, 3, '0', STR_PAD_LEFT) . '@pmi.com'],
                [
                    'name' => 'Petugas ' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'password' => Hash::make('Petugas123!'),
                    'role' => 'petugas',
                    'status' => 'active',
                ]
            );
        }
    }
}
