<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    protected $table = 'artikels';

    protected $fillable = ['judul', 'slug', 'isi', 'gambar', 'status'];

    public function ringkasan(int $batas = 140): string
    {
        return Str::limit(strip_tags($this->isi), $batas);
    }
}
