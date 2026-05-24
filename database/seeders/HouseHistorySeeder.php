<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HouseHistory;
use Carbon\Carbon;

class HouseHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ==========================================
        // SKENARIO 1: HISTORI MASA LALU (MANTAN PENGHUNI)
        // ==========================================

        // Blok A-01 pernah dihuni Siti Aminah (Warga ID: 3) sebelum digantikan Budi
        HouseHistory::create([
            'house_id' => 1,       // Blok A-01
            'resident_id' => 3,    // Siti Aminah
            'tanggal_mulai' => Carbon::create(2023, 1, 1),
            'tanggal_selesai' => Carbon::create(2023, 12, 31),
        ]);

        // Blok B-01 pernah dihuni Andi Darmawan (Warga ID: 2) sebelum pindah rumah
        HouseHistory::create([
            'house_id' => 6,       // Blok B-01
            'resident_id' => 2,    // Andi Darmawan
            'tanggal_mulai' => Carbon::create(2023, 5, 10),
            'tanggal_selesai' => Carbon::create(2024, 1, 15),
        ]);


        // ==========================================
        // SKENARIO 2: PENGHUNI AKTIF SAAT INI (TANGGAL SELESAI = NULL)
        // Memetakan 15 Warga ke 15 Rumah Berstatus 'dihuni'
        // ==========================================

        // --- BLOK A (Semua Dihuni: Rumah ID 1 - 5) ---
        HouseHistory::create([
            'house_id' => 1,
            'resident_id' => 1, // Budi Santoso di Blok A-01
            'tanggal_mulai' => Carbon::create(2024, 1, 1),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 2,
            'resident_id' => 2, // Andi Darmawan di Blok A-02
            'tanggal_mulai' => Carbon::create(2024, 2, 1),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 3,
            'resident_id' => 4, // Eko Prasetyo di Blok A-03
            'tanggal_mulai' => Carbon::create(2022, 3, 15),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 4,
            'resident_id' => 5, // Dewi Lestari di Blok A-04
            'tanggal_mulai' => Carbon::create(2021, 11, 20),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 5,
            'resident_id' => 6, // Rian Hidayat di Blok A-05
            'tanggal_mulai' => Carbon::create(2024, 5, 1),
            'tanggal_selesai' => null,
        ]);

        // --- BLOK B (Rumah Dihuni: ID 6, 8, 9, 10 | ID 7 Kosong) ---
        HouseHistory::create([
            'house_id' => 6,
            'resident_id' => 7, // Ahmad Fauzi di Blok B-01
            'tanggal_mulai' => Carbon::create(2023, 8, 12),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 8,
            'resident_id' => 8, // Rina Wijaya di Blok B-03
            'tanggal_mulai' => Carbon::create(2022, 1, 10),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 9,
            'resident_id' => 9, // Hendra Wijaya di Blok B-04
            'tanggal_mulai' => Carbon::create(2024, 3, 1),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 10,
            'resident_id' => 10, // Mega Utami di Blok B-05
            'tanggal_mulai' => Carbon::create(2024, 6, 15),
            'tanggal_selesai' => null,
        ]);

        // --- BLOK C (Rumah Dihuni: ID 11, 12, 14 | ID 13, 15 Kosong) ---
        HouseHistory::create([
            'house_id' => 11,
            'resident_id' => 11, // Joko Widodo di Blok C-01
            'tanggal_mulai' => Carbon::create(2020, 5, 20),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 12,
            'resident_id' => 12, // Sri Wahyuni di Blok C-02
            'tanggal_mulai' => Carbon::create(2024, 1, 10),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 14,
            'resident_id' => 13, // Rudi Hermawan di Blok C-04
            'tanggal_mulai' => Carbon::create(2021, 9, 1),
            'tanggal_selesai' => null,
        ]);

        // --- BLOK D (Rumah Dihuni: ID 16, 18, 20 | ID 17, 19 Kosong) ---
        HouseHistory::create([
            'house_id' => 16,
            'resident_id' => 14, // Indah Permatasari di Blok D-01
            'tanggal_mulai' => Carbon::create(2024, 4, 18),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 18,
            'resident_id' => 15, // Dedi Kurniawan di Blok D-03
            'tanggal_mulai' => Carbon::create(2022, 12, 25),
            'tanggal_selesai' => null,
        ]);
        HouseHistory::create([
            'house_id' => 20,
            'resident_id' => 16, // Fitriani di Blok D-05
            'tanggal_mulai' => Carbon::create(2023, 2, 14),
            'tanggal_selesai' => null,
        ]);

        // Sisa Warga ID: 17, 18, 19, 20 sengaja tidak dimasukkan ke rumah manapun 
        // agar status mereka menjadi warga mandiri yang bisa dipilih di dropdown "Assign Warga".
    }
}