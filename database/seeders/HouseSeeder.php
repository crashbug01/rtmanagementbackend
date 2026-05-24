<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\House;

class HouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        House::insert([
            // === BLOK A: 5 Rumah (Semua Dihuni) ===
            [
                'kode_rumah' => 'Blok A-01',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok A-02',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok A-03',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok A-04',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok A-05',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // === BLOK B: 5 Rumah (4 Dihuni, 1 Kosong) ===
            [
                'kode_rumah' => 'Blok B-01',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok B-02',
                'status' => 'tidak dihuni', // Kosong #1
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok B-03',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok B-04',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok B-05',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // === BLOK C: 5 Rumah (3 Dihuni, 2 Kosong) ===
            [
                'kode_rumah' => 'Blok C-01',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok C-02',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok C-03',
                'status' => 'tidak dihuni', // Kosong #2
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok C-04',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok C-05',
                'status' => 'tidak dihuni', // Kosong #3
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // === BLOK D: 5 Rumah (3 Dihuni, 2 Kosong) ===
            [
                'kode_rumah' => 'Blok D-01',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok D-02',
                'status' => 'tidak dihuni', // Kosong #4
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok D-03',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok D-04',
                'status' => 'tidak dihuni', // Kosong #5
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_rumah' => 'Blok D-05',
                'status' => 'dihuni',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}