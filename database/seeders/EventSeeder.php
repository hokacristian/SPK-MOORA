<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data event donor darah
        $events = [
            [
                'name' => 'Donor Darah PMI Yogyakarta - Januari 2024',
                'location' => 'Gedung PMI Yogyakarta',
                'start_datetime' => '2024-01-15 08:00:00',
                'end_datetime' => '2024-01-15 16:00:00',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Donor Darah UGM - Februari 2024',
                'location' => 'Universitas Gadjah Mada',
                'start_datetime' => '2024-02-20 09:00:00',
                'end_datetime' => '2024-02-20 15:00:00',
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Donor Darah Mall Malioboro - Maret 2024',
                'location' => 'Mall Malioboro',
                'start_datetime' => '2024-03-10 10:00:00',
                'end_datetime' => '2024-03-10 18:00:00',
                'status' => 'planned',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert data events
        DB::table('events')->insert($events);
    }
}