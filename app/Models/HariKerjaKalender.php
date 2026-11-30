<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HariKerjaKalender extends Model
{
    protected $table = 'hari_kerja_kalenders';

    protected $fillable = [
        'tanggal',
        'status_hari',
        'jam_kerja',
        'jenis_libur',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tanggal'   => 'date',
        'jam_kerja' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Label manusia untuk status_hari.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_hari) {
            'kerja'        => 'Hari Kerja Aktif',
            'kerja_khusus' => 'Hari Kerja Khusus',
            'libur'        => 'Hari Libur',
            default        => ucfirst($this->status_hari),
        };
    }

    /**
     * Label jenis libur/kerja khusus.
     */
    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis_libur) {
            'libur_nasional' => 'Libur Nasional',
            'cuti_bersama'   => 'Cuti Bersama',
            'libur_khusus'   => 'Libur Khusus',
            'kerja_khusus'   => 'Hari Kerja Khusus',
            default          => $this->jenis_libur ? ucfirst(str_replace('_', ' ', $this->jenis_libur)) : '-',
        };
    }
}
