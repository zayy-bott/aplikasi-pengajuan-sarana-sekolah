<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Siswa;
use App\Models\LaporanPengaduan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaporanPengaduan>
 */
class LaporanPengaduanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lokasi = Lokasi::factory()->create();
        return [
            'siswa_id'=>Siswa::factory(),
            'kategori_id'=> Kategori::factory(),
            'lokasi_id'=> $lokasi->id,
            'barang_id'=> Barang::factory()->create(['lokasi_id' => $lokasi->id])->id,
            'ket'=>$this->faker->sentence(12),
        ];
    }
}
