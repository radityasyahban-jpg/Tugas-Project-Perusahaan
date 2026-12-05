<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileUpload
{
    /**
     * Simpan file ke public/uploads/{folder} dan kembalikan path relatif
     * (cocok dipakai dengan asset()). Tidak perlu `php artisan storage:link`.
     */
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $ekstensi = $file->guessExtension() ?: $file->extension();
        $nama = Str::uuid() . '.' . $ekstensi;

        $file->move(public_path('uploads/' . $folder), $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    /**
     * Hapus file lama. Hanya file di folder uploads/ yang boleh dihapus,
     * sehingga gambar bawaan project (images/layanan/...) tetap aman.
     */
    public static function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $lengkap = public_path($path);
            if (is_file($lengkap)) {
                @unlink($lengkap);
            }
        }
    }
}
