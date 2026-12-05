<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Tips Nyaman Bepergian dengan Kereta Api',
                'slug' => 'tips-nyaman-bepergian-dengan-kereta-api',
                'isi' => "Agar perjalanan dengan kereta api terasa nyaman, datanglah ke stasiun lebih awal dan pastikan tiket serta identitas diri sudah siap.\n\nPeriksa kembali jadwal dan peron keberangkatan melalui kanal resmi, bawa barang secukupnya, dan jaga barang bawaan selama perjalanan.",
                'gambar' => 'images/layanan/KERETA API JARAK JAUH.jpg',
                'status' => 'Terbit',
            ],
            [
                'judul' => 'Mengenal Ragam Layanan Kereta Api',
                'slug' => 'mengenal-ragam-layanan-kereta-api',
                'isi' => "Layanan kereta api mencakup perjalanan antarkota, kereta komuter di kawasan perkotaan, kereta bandara, kereta wisata, hingga angkutan barang.\n\nSetiap layanan memiliki rute dan jadwal yang berbeda, sehingga pengguna dapat memilih sesuai kebutuhan perjalanan.",
                'gambar' => 'images/layanan/KAI COMMUTER.jpg',
                'status' => 'Terbit',
            ],
            [
                'judul' => 'Fasilitas Layanan Pelanggan di Stasiun',
                'slug' => 'fasilitas-layanan-pelanggan-di-stasiun',
                'isi' => "Stasiun menyediakan berbagai fasilitas pendukung bagi pelanggan, seperti loket, area tunggu, dan petugas layanan pelanggan.\n\nPelanggan dapat memanfaatkan layanan informasi untuk menanyakan jadwal, tiket, maupun bantuan perjalanan lainnya.",
                'gambar' => 'images/layanan/LAYANAN STASIUN KAI.jpg',
                'status' => 'Draft',
            ],
        ];

        foreach ($data as $item) {
            Artikel::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
