<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahun = 2026;

        // Fungsi pembantu untuk menentukan status
        $getStatus = function ($jenis, $jumlah) {
            if ($jenis === 'satpam') {
                return $jumlah >= 100000 ? 'lunas' : 'belum';
            }
            if ($jenis === 'kebersihan') {
                return $jumlah >= 15000 ? 'lunas' : 'belum';
            }
            return 'belum';
        };

        // 1. Contoh Data Lunas (Kebersihan = 25.000, Satpam = 100.000)
        // Budi (House 1) - Bayar Lunas Januari 2024
        foreach (['kebersihan', 'satpam'] as $jenis) {
            $jumlah = ($jenis === 'kebersihan') ? 25000 : 100000;
            Payment::create([
                'house_id' => 1,
                'resident_id' => 1,
                'jenis_iuran' => $jenis,
                'bulan' => 1,
                'tahun' => $tahun,
                'jumlah' => $jumlah,
                'status' => $getStatus($jenis, $jumlah),
                'tanggal_bayar' => Carbon::create($tahun, 1, 5),
            ]);
        }

        // 2. Contoh Data Belum Lunas (Nilai di bawah ketentuan)
        // Andi (House 2) - Bayar Satpam cuma 50.000 (Belum Lunas)
        Payment::create([
            'house_id' => 2,
            'resident_id' => 2,
            'jenis_iuran' => 'satpam',
            'bulan' => 1,
            'tahun' => $tahun,
            'jumlah' => 50000, // < 100.000
            'status' => $getStatus('satpam', 50000),
            'tanggal_bayar' => Carbon::create($tahun, 1, 5),
        ]);

        // Eko (House 3) - Bayar Kebersihan cuma 10.000 (Belum Lunas)
        Payment::create([
            'house_id' => 3,
            'resident_id' => 4,
            'jenis_iuran' => 'kebersihan',
            'bulan' => 1,
            'tahun' => $tahun,
            'jumlah' => 10000, // < 15.000
            'status' => $getStatus('kebersihan', 10000),
            'tanggal_bayar' => Carbon::create($tahun, 1, 5),
        ]);

        // 3. Contoh Data Belum Lunas (Sama sekali belum bayar/input)
        // Siti (House 4) - Belum ada record pembayaran sama sekali
        Payment::create([
            'house_id' => 4,
            'resident_id' => 3,
            'jenis_iuran' => 'satpam',
            'bulan' => 1,
            'tahun' => $tahun,
            'jumlah' => 0,
            'status' => 'belum',
            'tanggal_bayar' => Carbon::create($tahun, 1, 5),
        ]);
    }
}