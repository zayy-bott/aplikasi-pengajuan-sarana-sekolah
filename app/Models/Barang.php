<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    /** @use HasFactory<\Database\Factories\BarangFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
        'lokasi_id',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function laporanPengaduans()
    {
        return $this->hasMany(LaporanPengaduan::class);
    }
}
