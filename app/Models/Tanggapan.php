<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
   protected $fillable= ['user_id', 'pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
   protected $table = 'tanggapan';
   // Nilai balik relasi ke table pengaduan
   public function pengaduan()
   {
    return $this->belongsoTo('pengaduan', 'pengaduan_id', 'id');
   }
   // Nilai balik Relasi ke tabel user
   public function user()
   {
    return $this->belongsTo('users', 'users_id', 'id');
   }
}
