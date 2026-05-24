<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Resident extends Model
{
    use HasFactory;

    // Field yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'nama_lengkap',
        'foto_ktp',
        'status_penghuni', // 'kontrak' atau 'tetap'
        'nomor_telepon',
        'sudah_menikah',
    ];

    // Casting tipe data agar 'sudah_menikah' otomatis menjadi boolean (true/false)
    protected $casts = [
        'sudah_menikah' => 'boolean',
    ];

    // Relasi: Satu penghuni bisa memiliki banyak histori menempati rumah
    public function houseHistories()
    {
        return $this->hasMany(HouseHistory::class);
    }

    // Relasi: Satu penghuni bisa memiliki banyak data pembayaran
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getFotoKtpAttribute($value)
    {
        // Pastikan file memang ada di storage
        if ($value && Storage::disk('public')->exists($value)) {
            return asset(Storage::url($value));
        }
        return null;
    }
}
