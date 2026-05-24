<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Resident;

class ResidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Resident::insert([
            [
                'nama_lengkap' => 'Budi Santoso',
                'foto_ktp' => 'ktp_budi.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081234567890',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Andi Darmawan',
                'foto_ktp' => 'ktp_andi.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '081987654321',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Siti Aminah',
                'foto_ktp' => 'ktp_siti.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '081555666777',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Eko Prasetyo',
                'foto_ktp' => 'ktp_eko.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081211223344',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Dewi Lestari',
                'foto_ktp' => 'ktp_dewi.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081344556677',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Rian Hidayat',
                'foto_ktp' => 'ktp_rian.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '085799887766',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Ahmad Fauzi',
                'foto_ktp' => 'ktp_ahmad.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081122334455',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Rina Wijaya',
                'foto_ktp' => 'ktp_rina.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081266778899',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Hendra Wijaya',
                'foto_ktp' => 'ktp_hendra.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '081399887744',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Mega Utami',
                'foto_ktp' => 'ktp_mega.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '085611223344',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Joko Widodo',
                'foto_ktp' => 'ktp_joko.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081255443322',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Sri Wahyuni',
                'foto_ktp' => 'ktp_sri.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '081922334455',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Rudi Hermawan',
                'foto_ktp' => 'ktp_rudi.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081288990011',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Indah Permatasari',
                'foto_ktp' => 'ktp_indah.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '085233445566',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Dedi Kurniawan',
                'foto_ktp' => 'ktp_dedi.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081377889900',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Fitriani',
                'foto_ktp' => 'ktp_fitri.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081244332211',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Bambang Pamungkas',
                'foto_ktp' => 'ktp_bambang.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '081877665544',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Susi Susanti',
                'foto_ktp' => 'ktp_susi.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081255667788',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Taufik Hidayat',
                'foto_ktp' => 'ktp_taufik.jpg',
                'status_penghuni' => 'kontrak',
                'nomor_telepon' => '085311223344',
                'sudah_menikah' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lengkap' => 'Yuni Shara',
                'foto_ktp' => 'ktp_yuni.jpg',
                'status_penghuni' => 'tetap',
                'nomor_telepon' => '081299001122',
                'sudah_menikah' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}