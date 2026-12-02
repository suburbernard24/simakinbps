<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'kode_tiket',
        'jenis',
        'nama',
        'email',
        'kirim_email',
        'no_telepon',
        'alamat_pelapor',
        'materi_pengaduan',
        'tanggal_kejadian',
        'terlapor',
        'kontak',
        'is_anonim',
        'judul',
        'isi',
        'status',
    ];

    protected $casts = [
        'kirim_email'      => 'boolean',
        'tanggal_kejadian' => 'date',
        'is_anonim'        => 'boolean',
    ];
}
