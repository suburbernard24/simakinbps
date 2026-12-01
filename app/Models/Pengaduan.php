<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'kode_tiket',
        'jenis',
        'nama',
        'kontak',
        'is_anonim',
        'judul',
        'isi',
        'status',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
    ];
}
