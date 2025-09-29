<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data kriteria berdasarkan dokumen PDF
        $criterias = [
            [
                'code' => 'C1',
                'name' => 'Tekanan Darah',
                'type' => 'benefit',
                'weight' => 0.25, // 25%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C2',
                'name' => 'Berat Badan',
                'type' => 'benefit',
                'weight' => 0.15, // 15%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C3',
                'name' => 'Hemoglobin',
                'type' => 'benefit',
                'weight' => 0.25, // 25%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C4',
                'name' => 'Tidak Konsumsi Obat',
                'type' => 'benefit',
                'weight' => 0.15, // 15%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C5',
                'name' => 'Umur',
                'type' => 'cost',
                'weight' => 0.10, // 10%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C6',
                'name' => 'Lamanya Terakhir Tidur',
                'type' => 'benefit',
                'weight' => 0.05, // 5%
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C7',
                'name' => 'Riwayat Penyakit',
                'type' => 'benefit',
                'weight' => 0.05, // 5%
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert data kriteria
        DB::table('criterias')->insert($criterias);
    }
}