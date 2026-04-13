<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPengaduan extends Model
{
    /** @use HasFactory<\Database\Factories\LaporanPengaduanFactory> */
    use HasFactory;

    protected $fillable = [
        "siswa_id",
        "kategori_id",
        "lokasi_id",
        "barang_id",
        "ket",
        "bukti",
    ];

    public function siswa()
     {
        return $this->belongsTo(Siswa::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'laporan_id');
    }
}
