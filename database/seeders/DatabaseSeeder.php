<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Aspirasi;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\LaporanPengaduan;
use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = Admin::factory()->create([
            'nama' => 'Administrator',
            'username' => 'admin',
        ]);

        // Buat data lokasi default
        $ruangKelas = Lokasi::create(['nama' => 'Ruang Kelas']);
        $lab = Lokasi::create(['nama' => 'Laboratorium']);
        $perpus = Lokasi::create(['nama' => 'Perpustakaan']);
        $toilet = Lokasi::create(['nama' => 'Toilet']);
        $lapangan = Lokasi::create(['nama' => 'Lapangan']);

        // Buat barang per lokasi
        // Ruang Kelas
        Barang::create(['nama' => 'Kursi', 'lokasi_id' => $ruangKelas->id]);
        Barang::create(['nama' => 'Meja', 'lokasi_id' => $ruangKelas->id]);
        Barang::create(['nama' => 'Papan Tulis', 'lokasi_id' => $ruangKelas->id]);

        // Laboratorium
        Barang::create(['nama' => 'Mikroskop', 'lokasi_id' => $lab->id]);
        Barang::create(['nama' => 'Bunsen Burner', 'lokasi_id' => $lab->id]);
        Barang::create(['nama' => 'Alat Ukur', 'lokasi_id' => $lab->id]);

        // Perpustakaan
        Barang::create(['nama' => 'Lemari Buku', 'lokasi_id' => $perpus->id]);
        Barang::create(['nama' => 'Meja Baca', 'lokasi_id' => $perpus->id]);
        Barang::create(['nama' => 'Koleksi Buku', 'lokasi_id' => $perpus->id]);

        // Toilet
        Barang::create(['nama' => 'Wastafel', 'lokasi_id' => $toilet->id]);
        Barang::create(['nama' => 'Cermin', 'lokasi_id' => $toilet->id]);

        // Lapangan
        Barang::create(['nama' => 'Tiang Bendera', 'lokasi_id' => $lapangan->id]);
        Barang::create(['nama' => 'Peralatan Olahraga', 'lokasi_id' => $lapangan->id]);
    }
}
