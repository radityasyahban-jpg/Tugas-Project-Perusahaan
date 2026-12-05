<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['judul' => 'Kereta Api Jarak Jauh', 'deskripsi' => 'Perjalanan antarkota dengan berbagai pilihan kelas.', 'gambar' => 'images/layanan/KERETA API JARAK JAUH.jpg'],
            ['judul' => 'KA Commuter Line', 'deskripsi' => 'Mobilitas harian masyarakat perkotaan.', 'gambar' => 'images/layanan/KAI COMMUTER.jpg'],
            ['judul' => 'KA Bandara', 'deskripsi' => 'Akses kereta menuju dan dari bandara.', 'gambar' => 'images/layanan/KA BANDARA.jpg'],
            ['judul' => 'Kereta Wisata', 'deskripsi' => 'Perjalanan wisata dengan fasilitas khusus.', 'gambar' => 'images/layanan/KERETA WISATA.jpg'],
            ['judul' => 'Loket Tiket', 'deskripsi' => 'Layanan pembelian tiket di stasiun.', 'gambar' => 'images/layanan/LOKET KAI.jpg'],
            ['judul' => 'Angkutan Barang', 'deskripsi' => 'Layanan logistik berbasis kereta api.', 'gambar' => 'images/layanan/KAI LOGISTIK.jpg'],
        ];

        foreach ($data as $item) {
            Galeri::updateOrCreate(['judul' => $item['judul']], $item);
        }
    }
}
