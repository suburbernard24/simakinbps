<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlokasiPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'alokasi_pekerjaans';

    protected $fillable = [
        'nama_kegiatan',
        'satuan',
        'jenis_pekerjaan',
        'target_kuantitas',
        'realisasi_kuantitas',
        'persentase_kuantitas',
        'asal_tim',
        'tim_id',
        'pegawai_id',
        'created_by',
        'keterangan',
        'estimasi_waktu',
        'tanggal_mulai',
        'tanggal_selesai',
        'tahun',
        'bulan',
        'status',
        'catatan_realisasi',
        'link_bukti',
        'tanggal_realisasi',
        'kualitas',
        'nilai_ckp',
        'penilai_id',
        'catatan_penilai',
        'tanggal_penilaian',
        'status_penilaian',
    ];

    protected $casts = [
        'tanggal_mulai'        => 'date:Y-m-d',
        'tanggal_selesai'      => 'date:Y-m-d',
        'tanggal_realisasi'    => 'date:Y-m-d',
        'tanggal_penilaian'    => 'datetime',
        'target_kuantitas'     => 'decimal:2',
        'realisasi_kuantitas'  => 'decimal:2',
        'persentase_kuantitas' => 'decimal:2',
        'kualitas'             => 'decimal:2',
        'nilai_ckp'            => 'decimal:2',
        'estimasi_waktu'       => 'decimal:2',
        'tahun'                => 'integer',
        'bulan'                => 'integer',
    ];

    protected $appends = [
        'skor_kinerja',
        'status_waktu',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pegawai_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'tim_id');
    }

    public function scopeUtama($query)
    {
        return $query->where('jenis_pekerjaan', 'utama');
    }

    public function scopeTambahan($query)
    {
        return $query->where('jenis_pekerjaan', 'tambahan');
    }

    public function scopePeriode($query, $tahun = null, $bulan = null)
    {
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($bulan) {
            $query->where('bulan', $bulan);
        }
        return $query;
    }

    public function getNamaBulanAttribute(): string
    {
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $bulanList[$this->bulan] ?? '-';
    }

    /**
     * Hitung status pekerjaan berdasarkan alokasi waktu (tanggal mulai & selesai).
     * Jika sudah melewati tanggal_selesai → 'selesai'
     * Jika sudah melewati tanggal_mulai tapi belum selesai → 'berjalan'
     * Jika belum mencapai tanggal_mulai → 'terjadwal'
     */
    public function getStatusWaktuAttribute(): string
    {
        $now = Carbon::now()->startOfDay();

        if (! $this->tanggal_mulai) {
            return $this->status ?? 'terjadwal';
        }

        $mulai   = Carbon::parse($this->tanggal_mulai)->startOfDay();
        $selesai = $this->tanggal_selesai
            ? Carbon::parse($this->tanggal_selesai)->startOfDay()
            : null;

        if ($selesai && $now->gt($selesai)) {
            return 'selesai';
        }

        if ($now->gte($mulai)) {
            return 'berjalan';
        }

        return 'terjadwal';
    }

    /**
     * Hitung Skor Kinerja berdasarkan rumus:
     * Estimasi Waktu (JAM) / Total Jam Kerja Aktif Bulanan.
     */
    public function getSkorKinerjaAttribute(): float
    {
        $tahun = $this->tahun ?: ($this->tanggal_mulai ? $this->tanggal_mulai->year : Carbon::now()->year);
        $bulan = $this->bulan ?: ($this->tanggal_mulai ? $this->tanggal_mulai->month : Carbon::now()->month);

        $jamAktif = HariKerjaAktif::getJamKerjaAktif($tahun, $bulan);

        if ($jamAktif <= 0) {
            return 0;
        }

        // Estimasi jam / total jam aktif bulanan
        return round(($this->estimasi_waktu / $jamAktif) * 100, 2);
    }

    /**
     * Hitung Persentase Kuantitas CKP:
     * MIN((Realisasi / Target) * 100, 100), aman terhadap target <= 0.
     */
    public static function hitungPersentaseKuantitas(float $realisasi, float $target): float
    {
        if ($target <= 0) {
            return 0.0;
        }

        return min(round(($realisasi / $target) * 100, 2), 100.0);
    }

    protected static function booted()
    {
        static::saving(function ($task) {
            // Set tahun dan bulan jika belum ada
            if (empty($task->tahun) && $task->tanggal_mulai) {
                $task->tahun = Carbon::parse($task->tanggal_mulai)->year;
            }
            if (empty($task->bulan) && $task->tanggal_mulai) {
                $task->bulan = Carbon::parse($task->tanggal_mulai)->month;
            }

            // Hitung Persentase Kuantitas (a) maksimal 100%
            $task->persentase_kuantitas = static::hitungPersentaseKuantitas(
                (float) ($task->realisasi_kuantitas ?? 0),
                (float) ($task->target_kuantitas ?? 0)
            );

            // Hitung CKP jika Kualitas (b) sudah diisi
            if ($task->kualitas > 0) {
                $task->nilai_ckp = round(($task->persentase_kuantitas + $task->kualitas) / 2, 2);
                if (empty($task->status_penilaian) || $task->status_penilaian === 'belum_dinilai') {
                    $task->status_penilaian = 'sudah_dinilai';
                }
            } else {
                $task->nilai_ckp = 0;
                if (empty($task->status_penilaian)) {
                    $task->status_penilaian = 'belum_dinilai';
                }
            }
        });

        static::saved(function ($task) {
            $actor = auth()->user();
            $tahun = $task->tahun ?: ($task->tanggal_mulai ? Carbon::parse($task->tanggal_mulai)->year : null);
            $bulan = $task->bulan ?: ($task->tanggal_mulai ? Carbon::parse($task->tanggal_mulai)->month : null);

            \App\Services\CkpApprovalService::invalidateIfChanged((int) $task->pegawai_id, $tahun, $bulan, 'Data CKP berubah karena pembaruan pekerjaan.', $actor);

            $origPegawai = $task->getOriginal('pegawai_id');
            $origTahun = $task->getOriginal('tahun');
            $origBulan = $task->getOriginal('bulan');
            if ($origPegawai && $origTahun && $origBulan && ($origPegawai != $task->pegawai_id || $origTahun != $tahun || $origBulan != $bulan)) {
                \App\Services\CkpApprovalService::invalidateIfChanged((int) $origPegawai, (int) $origTahun, (int) $origBulan, 'Data CKP berubah karena pemindahan periode/pegawai pekerjaan.', $actor);
            }
        });

        static::deleted(function ($task) {
            $actor = auth()->user();
            $tahun = $task->tahun ?: ($task->tanggal_mulai ? Carbon::parse($task->tanggal_mulai)->year : null);
            $bulan = $task->bulan ?: ($task->tanggal_mulai ? Carbon::parse($task->tanggal_mulai)->month : null);

            \App\Services\CkpApprovalService::invalidateIfChanged((int) $task->pegawai_id, $tahun, $bulan, 'Data CKP berubah karena penghapusan pekerjaan.', $actor);
        });
    }
}
