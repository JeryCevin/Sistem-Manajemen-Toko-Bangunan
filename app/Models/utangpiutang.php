<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class utangpiutang extends Model
{
    protected $table = 'utangpiutang'; // nama tabel di database

    protected $fillable = [
        'kode_transaksi',
        'total',
        'nama', 
        'no_hp' ,
        'jenis',
        'deskripsi',
        'jenis',
        'jatuh_tempo',
    ];
}
