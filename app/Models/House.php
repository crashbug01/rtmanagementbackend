<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_rumah',
        'status', // 'dihuni' atau 'tidak dihuni'
    ];

    // Relasi: Satu rumah bisa memiliki banyak catatan histori (siapa saja yang pernah menghuni)
    public function histories()
    {
        return $this->hasMany(HouseHistory::class);
    }

    // Relasi: Satu rumah bisa memiliki banyak riwayat pembayaran
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Custom Relasi: Mengambil data penghuni SAAT INI (yang tanggal selesainya masih kosong/null)
    public function currentResident()
    {
        return $this->hasOne(HouseHistory::class)->whereNull('tanggal_selesai')->latest();
    }
}
