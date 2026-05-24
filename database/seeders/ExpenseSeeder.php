<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expense;
use Carbon\Carbon;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahun = 2026;

        Expense::insert([
            [
                'keterangan' => 'Gaji Satpam Bulan Januari',
                'jumlah' => 3000000,
                'tanggal_pengeluaran' => Carbon::create($tahun, 1, 28),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keterangan' => 'Perbaikan Lampu Jalan Blok A',
                'jumlah' => 150000,
                'tanggal_pengeluaran' => Carbon::create($tahun, 1, 15),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keterangan' => 'Gaji Satpam Bulan Februari',
                'jumlah' => 3000000,
                'tanggal_pengeluaran' => Carbon::create($tahun, 2, 28),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'keterangan' => 'Beli Tempat Sampah Baru',
                'jumlah' => 450000,
                'tanggal_pengeluaran' => Carbon::create($tahun, 2, 10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
