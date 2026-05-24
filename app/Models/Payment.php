<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id',
        'resident_id',
        'jenis_iuran', // 'kebersihan' atau 'satpam'
        'bulan',
        'tahun',
        'jumlah',
        'status',      // 'lunas' atau 'belum'
        'tanggal_bayar'
    ];

    /**
     * Helper Logic untuk menentukan status pembayaran berdasarkan nominal iuran per bulan
     */
    public static function determineStatus($jenisIuran, $jumlahPerBulan)
    {
        if ($jenisIuran === 'satpam') {
            return $jumlahPerBulan >= 100000 ? 'lunas' : 'belum';
        }

        if ($jenisIuran === 'kebersihan') {
            return $jumlahPerBulan >= 15000 ? 'lunas' : 'belum';
        }

        return 'belum';
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}