<?php

namespace App\Support;

class PesanValidasi
{
    /** Pesan validasi Laravel dalam Bahasa Indonesia. */
    public static function pesan(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'email' => 'Format :attribute tidak valid.',
            'url' => 'Format :attribute harus berupa URL lengkap (diawali http:// atau https://).',
            'in' => ':Attribute yang dipilih tidak valid.',
            'image' => ':Attribute harus berupa gambar.',
            'mimes' => ':Attribute harus berformat jpg, jpeg, png, atau webp.',
            'uploaded' => ':Attribute gagal diunggah. Pastikan ukuran file tidak melebihi batas.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
        ];
    }
}
