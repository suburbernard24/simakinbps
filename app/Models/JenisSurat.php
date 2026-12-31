<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'format_nomor',
        'kode_klasifikasi_default',
        'deskripsi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function templates(): HasMany
    {
        return $this->hasMany(TemplateSurat::class, 'jenis_surat_id');
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'jenis_surat_id');
    }

    public function nomorSurats(): HasMany
    {
        return $this->hasMany(NomorSurat::class, 'jenis_surat_id');
    }

    public static function syncFiveTypes(): void
    {
        $fiveTypes = [
            [
                'kode'                     => 'B',
                'nama'                     => 'Surat Keluar',
                'format_nomor'             => 'B-{nomor_urut}/{kode_satker}/{kode_klasifikasi}/{tahun}',
                'kode_klasifikasi_default' => 'OT.130',
                'deskripsi'                => 'Surat dinas resmi eksternal kepada instansi/lembaga lain',
                'aktif'                    => true,
            ],
            [
                'kode'                     => 'SK',
                'nama'                     => 'SK',
                'format_nomor'             => '{nomor_urut}/{kode_satker}/SK/{tahun}',
                'kode_klasifikasi_default' => 'KP.510',
                'deskripsi'                => 'Surat Keputusan penetapan pimpinan tentang tim kerja atau penunjukan pejabat',
                'aktif'                    => true,
            ],
            [
                'kode'                     => 'SP',
                'nama'                     => 'Surat Pernyataan',
                'format_nomor'             => 'SP-{nomor_urut}/{kode_satker}/{kode_klasifikasi}/{tahun}',
                'kode_klasifikasi_default' => 'KP.630',
                'deskripsi'                => 'Surat pernyataan resmi kedinasan pegawai atau pimpinan',
                'aktif'                    => true,
            ],
            [
                'kode'                     => 'ST',
                'nama'                     => 'Surat Tugas',
                'format_nomor'             => 'B-{nomor_urut}/{kode_satker}/{kode_klasifikasi}/{tahun}',
                'kode_klasifikasi_default' => 'VS.330',
                'deskripsi'                => 'Surat penugasan resmi pegawai untuk dinas lapangan, rapat, atau pelatihan',
                'aktif'                    => true,
            ],
            [
                'kode'                     => 'SPJ',
                'nama'                     => 'SPJ',
                'format_nomor'             => 'SPJ-{nomor_urut}/{kode_satker}/{kode_klasifikasi}/{tahun}',
                'kode_klasifikasi_default' => 'KU.310',
                'deskripsi'                => 'Surat Pertanggungjawaban pelaksanaan kegiatan dan anggaran',
                'aktif'                    => true,
            ],
        ];

        foreach ($fiveTypes as $item) {
            static::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }

        static::whereNotIn('kode', ['B', 'SK', 'SP', 'ST', 'SPJ'])
            ->update(['aktif' => false]);
    }
}
