<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PendonorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data pendonor sampel berdasarkan dokumen PDF (Tabel 3)
        $donors = [
            [
                'nik' => '3404010101870001',
                'name' => 'Ahmad Rizki',
                'blood_type' => 'A',
                'rhesus' => '+',
                'birth_date' => Carbon::now()->subYears(37)->format('Y-m-d'),
                'gender' => 'Laki-laki',
                'address' => 'Jl. Merdeka No. 1, Yogyakarta',
                'phone_number' => '081234567801',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '3404010202880002',
                'name' => 'Siti Nurhaliza',
                'blood_type' => 'B',
                'rhesus' => '+',
                'birth_date' => Carbon::now()->subYears(36)->format('Y-m-d'),
                'gender' => 'Perempuan',
                'address' => 'Jl. Sudirman No. 15, Yogyakarta',
                'phone_number' => '081234567802',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '3404010303050003',
                'name' => 'Budi Santoso',
                'blood_type' => 'O',
                'rhesus' => '+',
                'birth_date' => Carbon::now()->subYears(19)->format('Y-m-d'),
                'gender' => 'Laki-laki',
                'address' => 'Jl. Thamrin No. 22, Yogyakarta',
                'phone_number' => '081234567803',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '3404010404770004',
                'name' => 'Dewi Sartika',
                'blood_type' => 'AB',
                'rhesus' => '+',
                'birth_date' => Carbon::now()->subYears(47)->format('Y-m-d'),
                'gender' => 'Perempuan',
                'address' => 'Jl. Diponegoro No. 8, Yogyakarta',
                'phone_number' => '081234567804',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nik' => '3404010505740005',
                'name' => 'Andi Wijaya',
                'blood_type' => 'A',
                'rhesus' => '+',
                'birth_date' => Carbon::now()->subYears(50)->format('Y-m-d'),
                'gender' => 'Laki-laki',
                'address' => 'Jl. Malioboro No. 45, Yogyakarta',
                'phone_number' => '081234567805',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert data donors
        DB::table('donors')->insert($donors);
    }
}