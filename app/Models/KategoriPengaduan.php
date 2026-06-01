<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPengaduan extends Model
{
    protected $illable = [
        'namakategori', 'deskripsi'
    ];
    protected $table = 'kategoripengaduan';
    // Relasi ke table pengaduan
    public function pengaduan()
    {
        return $this->hasMany('pengaduan', 'kategori_id', 'id');
    }
}
