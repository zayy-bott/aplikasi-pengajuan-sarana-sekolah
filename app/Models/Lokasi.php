<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    /** @use HasFactory<\Database\Factories\LokasiFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
    ];

    public function laporanPengaduans()
    {
        return $this->hasMany(LaporanPengaduan::class);
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
