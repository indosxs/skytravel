<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Schedule;
use App\Models\Option;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User (upsert agar tidak error jika sudah ada)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin SkyTravel',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Schedules: campuran data MASA LALU dan MASA DEPAN
        //    Agar Admin Panel punya riwayat penerbangan, dan publik punya pilihan aktif
        $schedules = [
            // --- MASA LALU (untuk riwayat di admin) ---
            [
                'flight_number' => 'GA-9010',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Yogyakarta (JOG)',
                'departure_time' => Carbon::now()->subDays(3)->setHour(6)->setMinute(0)->setSecond(0),
                'arrival_time' => Carbon::now()->subDays(3)->setHour(7)->setMinute(15)->setSecond(0),
                'price' => 800000,
                'seat_capacity' => 160,
            ],
            [
                'flight_number' => 'LA-4411',
                'origin' => 'Bali (DPS)',
                'destination' => 'Surabaya (SUB)',
                'departure_time' => Carbon::now()->subDays(1)->setHour(9)->setMinute(30)->setSecond(0),
                'arrival_time' => Carbon::now()->subDays(1)->setHour(10)->setMinute(45)->setSecond(0),
                'price' => 750000,
                'seat_capacity' => 140,
            ],
            // --- MASA DEPAN (untuk booking publik) ---
            [
                'flight_number' => 'GA-1001',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Bali (DPS)',
                'departure_time' => Carbon::now()->addDays(2)->setHour(8)->setMinute(0)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(2)->setHour(10)->setMinute(50)->setSecond(0),
                'price' => 1500000,
                'seat_capacity' => 120,
            ],
            [
                'flight_number' => 'LA-9920',
                'origin' => 'Surabaya (SUB)',
                'destination' => 'Jakarta (CGK)',
                'departure_time' => Carbon::now()->addDays(3)->setHour(14)->setMinute(30)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(3)->setHour(16)->setMinute(0)->setSecond(0),
                'price' => 950000,
                'seat_capacity' => 150,
            ],
            [
                'flight_number' => 'GA-1033',
                'origin' => 'Medan (KNO)',
                'destination' => 'Jakarta (CGK)',
                'departure_time' => Carbon::now()->addDays(1)->setHour(7)->setMinute(15)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(1)->setHour(9)->setMinute(45)->setSecond(0),
                'price' => 2100000,
                'seat_capacity' => 180,
            ],
            [
                'flight_number' => 'QG-8801',
                'origin' => 'Jakarta (CGK)',
                'destination' => 'Makassar (UPG)',
                'departure_time' => Carbon::now()->addDays(5)->setHour(11)->setMinute(0)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(5)->setHour(13)->setMinute(30)->setSecond(0),
                'price' => 1200000,
                'seat_capacity' => 200,
            ],
            // --- TAMBAHAN DOMESTIK BARU ---
            [
                'flight_number' => 'ID-7722',
                'origin' => 'Bandung (BDO)',
                'destination' => 'Denpasar (DPS)',
                'departure_time' => Carbon::now()->addDays(2)->setHour(13)->setMinute(15)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(2)->setHour(15)->setMinute(50)->setSecond(0),
                'price' => 1350000,
                'seat_capacity' => 110,
            ],
            [
                'flight_number' => 'GA-3011',
                'origin' => 'Balikpapan (BPN)',
                'destination' => 'Surabaya (SUB)',
                'departure_time' => Carbon::now()->addDays(4)->setHour(10)->setMinute(0)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(4)->setHour(11)->setMinute(25)->setSecond(0),
                'price' => 980000,
                'seat_capacity' => 135,
            ],
            [
                'flight_number' => 'JT-5510',
                'origin' => 'Padang (PDG)',
                'destination' => 'Jakarta (CGK)',
                'departure_time' => Carbon::now()->addDays(6)->setHour(16)->setMinute(30)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(6)->setHour(18)->setMinute(15)->setSecond(0),
                'price' => 850000,
                'seat_capacity' => 180,
            ],
            [
                'flight_number' => 'SJ-2290',
                'origin' => 'Semarang (SRG)',
                'destination' => 'Lombok (LOP)',
                'departure_time' => Carbon::now()->addDays(7)->setHour(8)->setMinute(45)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(7)->setHour(11)->setMinute(10)->setSecond(0),
                'price' => 1150000,
                'seat_capacity' => 120,
            ],
            [
                'flight_number' => 'IW-1122',
                'origin' => 'Palembang (PLM)',
                'destination' => 'Jakarta (CGK)',
                'departure_time' => Carbon::now()->addDays(2)->setHour(19)->setMinute(0)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(2)->setHour(20)->setMinute(15)->setSecond(0),
                'price' => 650000,
                'seat_capacity' => 100,
            ],
            [
                'flight_number' => 'QZ-9669',
                'origin' => 'Manado (MDC)',
                'destination' => 'Denpasar (DPS)',
                'departure_time' => Carbon::now()->addDays(5)->setHour(6)->setMinute(30)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(5)->setHour(9)->setMinute(10)->setSecond(0),
                'price' => 1850000,
                'seat_capacity' => 180,
            ],
            [
                'flight_number' => 'ID-6631',
                'origin' => 'Batam (BTH)',
                'destination' => 'Medan (KNO)',
                'departure_time' => Carbon::now()->addDays(3)->setHour(13)->setMinute(45)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(3)->setHour(15)->setMinute(0)->setSecond(0),
                'price' => 750000,
                'seat_capacity' => 150,
            ],
            [
                'flight_number' => 'GA-4422',
                'origin' => 'Pontianak (PNK)',
                'destination' => 'Balikpapan (BPN)',
                'departure_time' => Carbon::now()->addDays(8)->setHour(14)->setMinute(15)->setSecond(0),
                'arrival_time' => Carbon::now()->addDays(8)->setHour(16)->setMinute(30)->setSecond(0),
                'price' => 1100000,
                'seat_capacity' => 90,
            ],
        ];

        foreach ($schedules as $sched) {
            // Menggunakan updateOrCreate agar jika di-seed ulang besok, TANGGALNYA IKUT TER-UPDATE!
            Schedule::updateOrCreate(
                ['flight_number' => $sched['flight_number']],
                $sched
            );
        }

        // 3. Options / Add-ons
        $options = [
            [
                'name' => 'Nasi Goreng Spesial',
                'category' => 'meal',
                'price' => 50000,
                'description' => 'Nasi goreng dengan ayam dan telur urai.',
            ],
            [
                'name' => 'Sate Ayam Madura',
                'category' => 'meal',
                'price' => 60000,
                'description' => 'Sate khas Madura dengan bumbu kacang lumer.',
            ],
            [
                'name' => 'Movies Premium',
                'category' => 'entertainment',
                'price' => 75000,
                'description' => 'Akses lengkap ke ratusan film box office terbaru.',
            ],
            [
                'name' => 'Extra Baggage 10kg',
                'category' => 'baggage',
                'price' => 200000,
                'description' => 'Tambahan bagasi ekstra 10 kilogram.',
            ],
            [
                'name' => 'Extra Baggage 20kg',
                'category' => 'baggage',
                'price' => 350000,
                'description' => 'Tambahan bagasi ekstra 20 kilogram (lebih hemat).',
            ],
        ];

        foreach ($options as $opt) {
            Option::firstOrCreate(['name' => $opt['name']], $opt);
        }
    }
}
