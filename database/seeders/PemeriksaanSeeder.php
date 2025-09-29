<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PemeriksaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data pemeriksaan berdasarkan Tabel 3 dari dokumen PDF
        // A1: 113/82, 58kg, 12.5, 3 hari, 37 tahun, 8 jam, Tidak
        // A2: 150/95, 60kg, 14.5, 2 hari, 36 tahun, 7 jam, Ya
        // A3: 120/80, 57kg, 13.5, 7 hari, 19 tahun, 5 jam, Tidak
        // A4: 100/70, 55kg, 15.3, 5 hari, 47 tahun, 6 jam, Tidak
        // A5: 110/70, 81kg, 15.2, 3 hari, 50 tahun, 4 jam, Tidak

        $examinations = [
            // A1 - Ahmad Rizki
            [
                'event_id' => 1,
                'donor_id' => 1,
                'petugas_id' => 2, // Petugas001
                'examination_date' => '2024-01-15',
                'status' => 'Layak',
                'final_score' => 0.375, // Berdasarkan hasil perhitungan MOORA di dokumen
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // A2 - Siti Nurhaliza
            [
                'event_id' => 1,
                'donor_id' => 2,
                'petugas_id' => 2, // Petugas001
                'examination_date' => '2024-01-15',
                'status' => 'Tidak Layak',
                'final_score' => 0.288,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // A3 - Budi Santoso (Ranking 1 dengan nilai tertinggi)
            [
                'event_id' => 1,
                'donor_id' => 3,
                'petugas_id' => 3, // Petugas002
                'examination_date' => '2024-01-15',
                'status' => 'Layak',
                'final_score' => 0.446,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // A4 - Dewi Sartika
            [
                'event_id' => 1,
                'donor_id' => 4,
                'petugas_id' => 3, // Petugas002
                'examination_date' => '2024-01-15',
                'status' => 'Tidak Layak',
                'final_score' => 0.299,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // A5 - Andi Wijaya
            [
                'event_id' => 1,
                'donor_id' => 5,
                'petugas_id' => 4, // Petugas003
                'examination_date' => '2024-01-15',
                'status' => 'Layak',
                'final_score' => 0.309,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert data examinations
        foreach ($examinations as $exam) {
            $examination_id = DB::table('examinations')->insertGetId($exam);

            // Insert examination details berdasarkan data di dokumen
            $details = $this->getExaminationDetails($examination_id, $exam['donor_id']);
            DB::table('examination_details')->insert($details);
        }
    }

    private function getExaminationDetails($examination_id, $donor_id)
    {
        $data = [
            1 => [ // Ahmad Rizki - A1
                'C1' => '113/82', // Tekanan Darah Normal (3 poin)
                'C2' => '58', // Berat Badan Sedang (4 poin)
                'C3' => '12.5', // Hemoglobin Normal (3 poin)
                'C4' => '3', // Tidak Konsumsi Obat 3 hari
                'C5' => '37', // Umur 37 tahun
                'C6' => '8', // Lama Tidur 8 jam
                'C7' => '0', // Riwayat Penyakit: Tidak
            ],
            2 => [ // Siti Nurhaliza - A2
                'C1' => '150/95', // Tekanan Darah Tinggi (2 poin)
                'C2' => '60', // Berat Badan Sedang (4 poin)
                'C3' => '14.5', // Hemoglobin Normal (3 poin)
                'C4' => '2', // Tidak Konsumsi Obat 2 hari
                'C5' => '36', // Umur 36 tahun
                'C6' => '7', // Lama Tidur 7 jam
                'C7' => '1', // Riwayat Penyakit: Ya
            ],
            3 => [ // Budi Santoso - A3 (Ranking 1)
                'C1' => '120/80', // Tekanan Darah Normal (3 poin)
                'C2' => '57', // Berat Badan Sedang (4 poin)
                'C3' => '13.5', // Hemoglobin Normal (3 poin)
                'C4' => '7', // Tidak Konsumsi Obat 7 hari
                'C5' => '19', // Umur 19 tahun
                'C6' => '5', // Lama Tidur 5 jam
                'C7' => '0', // Riwayat Penyakit: Tidak
            ],
            4 => [ // Dewi Sartika - A4
                'C1' => '100/70', // Tekanan Darah Rendah (1 poin)
                'C2' => '55', // Berat Badan Sedang (4 poin)
                'C3' => '15.3', // Hemoglobin Normal (3 poin)
                'C4' => '5', // Tidak Konsumsi Obat 5 hari
                'C5' => '47', // Umur 47 tahun
                'C6' => '6', // Lama Tidur 6 jam
                'C7' => '0', // Riwayat Penyakit: Tidak
            ],
            5 => [ // Andi Wijaya - A5
                'C1' => '110/70', // Tekanan Darah Normal (3 poin)
                'C2' => '81', // Berat Badan Obesitas (2 poin)
                'C3' => '15.2', // Hemoglobin Normal (3 poin)
                'C4' => '3', // Tidak Konsumsi Obat 3 hari
                'C5' => '50', // Umur 50 tahun
                'C6' => '4', // Lama Tidur 4 jam
                'C7' => '0', // Riwayat Penyakit: Tidak
            ],
        ];

        $details = [];
        $criteriaData = $data[$donor_id];

        foreach ($criteriaData as $criteria_code => $value) {
            $criteria_id = DB::table('criterias')->where('code', $criteria_code)->value('id');
            $details[] = [
                'examination_id' => $examination_id,
                'criteria_id' => $criteria_id,
                'sub_criteria_id' => null,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $details;
    }
}