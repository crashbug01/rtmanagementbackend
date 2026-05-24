<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HouseHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id',
        'resident_id',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    // Relasi balik (BelongsTo): Histori ini milik rumah yang mana
    public function house()
    {
        return $this->belongsTo(House::class);
    }

    // Relasi balik (BelongsTo): Histori ini milik penghuni yang mana
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}
