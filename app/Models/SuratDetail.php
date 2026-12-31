<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_id',
        'jenis_st',
        'sppd_data',
        'tanggal_kegiatan',
        'tanggal_selesai',
        'tempat_kegiatan',
        'tujuan_kegiatan',
        'uraian_kegiatan',
        'nomor_sk',
        'tanggal_sk',
        'pejabat_penetap',
        'dasar_penetapan',
        'pihak_pertama',
        'pihak_kedua',
        'jabatan_pihak_pertama',
        'jabatan_pihak_kedua',
        'keterangan',
    ];

    public static function ensureSppdColumn(): void
    {
        if (
            !\Illuminate\Support\Facades\Schema::hasColumn('surat_details', 'jenis_st') ||
            !\Illuminate\Support\Facades\Schema::hasColumn('surat_details', 'sppd_data')
        ) {
            \Illuminate\Support\Facades\Schema::table('surat_details', function (\Illuminate\Database\Schema\Blueprint $table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('surat_details', 'jenis_st')) {
                    $table->string('jenis_st', 30)->nullable()->after('surat_id');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('surat_details', 'sppd_data')) {
                    $table->text('sppd_data')->nullable()->after('jenis_st');
                }
            });
        }
    }

    protected function casts(): array
    {
        return [
            'sppd_data'        => 'array',
            'tanggal_kegiatan' => 'date',
            'tanggal_selesai'  => 'date',
            'tanggal_sk'       => 'date',
        ];
    }

    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class, 'surat_id');
    }
}
