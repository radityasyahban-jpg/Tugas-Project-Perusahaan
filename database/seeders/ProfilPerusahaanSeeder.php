<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh untuk tugas akademik. Silakan verifikasi/sesuaikan lewat halaman admin.
        ProfilPerusahaan::updateOrCreate(
            ['nama_perusahaan' => 'PT Kereta Api Indonesia (Persero)'],
            [
                'tagline' => 'Melaju untuk Indonesia',
                'deskripsi' => "PT Kereta Api Indonesia (Persero) merupakan badan usaha milik negara yang bergerak di bidang jasa transportasi perkeretaapian. KAI menyediakan layanan angkutan penumpang dan barang serta terus mendukung perkembangan transportasi berbasis rel.\n\nMelalui operasional perjalanan dan pelayanan di stasiun, KAI berperan dalam membantu masyarakat bepergian dan mendukung aktivitas ekonomi.",
                'visi' => 'Mendukung transportasi publik yang andal dan berorientasi pada kebutuhan pelanggan.',
                'misi' => "Mengutamakan keselamatan perjalanan\nMeningkatkan kualitas pelayanan pelanggan\nMengembangkan layanan dan konektivitas antarmoda secara berkelanjutan",
                'alamat' => 'Jl. Perintis Kemerdekaan No. 1, Bandung',
                'telepon' => '121',
                'email' => null,
                'website' => 'https://www.kai.id/',
            ]
        );
    }
}
