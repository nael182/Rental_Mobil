<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';
    public $timestamps = true;

    protected $fillable = [
        'nama_mobil',
        'plat_nomor',
        'harga_per_hari',
        'status',
        'image',
        'deskripsi'
    ];
}
