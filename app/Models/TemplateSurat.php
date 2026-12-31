<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_surat_id',
        'nama_template',
        'kode_template',
        'kop_surat',
        'isi_template',
        'penutup',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'template_surat_id');
    }

    public static function ensureRekomendasiTemplate(): void
    {
        $jenisSuratKeluar = JenisSurat::where('kode', 'B')->first();
        if (!$jenisSuratKeluar) {
            return;
        }

        static::firstOrCreate(
            ['kode_template' => 'TPL-B-02'],
            [
                'jenis_surat_id' => $jenisSuratKeluar->id,
                'nama_template'  => 'Surat Keluar Rekomendasi Kegiatan Statistik Sektoral',
                'kop_surat'      => 'BADAN PUSAT STATISTIK KABUPATEN MANGGARAI',
                'isi_template'   => "Sehubungan dengan pengajuan rekomendasi kegiatan statistik sektoral berikut:\nJudul                 : {perihal}\nTahun Kegiatan        : {tanggal_kegiatan}\nPenyelenggara         : {tujuan}\n\ndan setelah memeriksa rancangan yang diajukan, maka kegiatan statistik tersebut:\nDinyatakan            : LAYAK\n                        dengan catatan evaluasi rancangan kegiatan statistik terlampir.\nIdentitas Rekomendasi : {uraian_kegiatan}\n                        Identitas rekomendasi harus dicantumkan pada kuesioner/lembar kerja.\n\nDemikian disampaikan. Atas perhatian dan kerja sama Bapak/Ibu, diucapkan terima kasih.",
                'penutup'        => 'Kepala BPS Kabupaten Manggarai',
                'aktif'          => true,
            ]
        );
    }
}
