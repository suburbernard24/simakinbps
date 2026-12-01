<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HariKerjaAktif extends Model
{
    use HasFactory;

    protected $table = 'hari_kerja_aktifs';

    protected $fillable = [
        'tahun',
        'bulan',
        'jumlah_hari_kerja',
        'jam_kerja_per_hari',
        'keterangan',
    ];

    protected $casts = [
        'tahun'              => 'integer',
        'bulan'              => 'integer',
        'jumlah_hari_kerja'  => 'integer',
        'jam_kerja_per_hari' => 'decimal:2',
    ];

    /**
     * Hitung detail kalender, jumlah hari kerja aktif, dan total jam kerja aktif
     * (memperhitungkan jam kerja khusus per tanggal seperti bulan Ramadhan).
     */
    public static function hitungStatistikBulan(int $tahun, int $bulan, ?float $jamDefault = null): array
    {
        $start = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $end   = $start->copy()->endOfMonth()->startOfDay();
        $totalHariBulan = $start->daysInMonth;

        $record     = static::where('tahun', $tahun)->where('bulan', $bulan)->first();
        $jamStandar = $jamDefault ?? ($record ? (float) $record->jam_kerja_per_hari : 7.50);

        $overrides = HariKerjaKalender::whereBetween('tanggal', [
            $start->toDateString(),
            $end->toDateString(),
        ])->get()->keyBy(fn ($item) => $item->tanggal->toDateString());

        $days                    = [];
        $hariKerjaReguler        = 0;
        $totalHariLibur          = 0;
        $totalHariLiburKhusus    = 0;
        $totalHariKerjaKhusus    = 0;
        $totalHariKerjaAktif     = 0;
        $totalJamKerjaAktif      = 0.0;

        for ($d = 1; $d <= $totalHariBulan; $d++) {
            $date      = Carbon::createFromDate($tahun, $bulan, $d);
            $dateStr   = $date->toDateString();
            $isWeekend = $date->isWeekend(); // Sabtu (6) atau Minggu (0)
            $override  = $overrides->get($dateStr);

            if (! $isWeekend) {
                $hariKerjaReguler++;
            }

            if ($override) {
                $status      = $override->status_hari; // 'kerja', 'libur', 'kerja_khusus'
                $jenisLibur  = $override->jenis_libur;
                $keterangan  = $override->keterangan;
                $isOverride  = true;
            } else {
                $status      = $isWeekend ? 'libur' : 'kerja';
                $jenisLibur  = null;
                $keterangan  = $isWeekend ? 'Akhir Pekan' : null;
                $isOverride  = false;
            }

            if ($status === 'libur') {
                $jamHari = 0.0;
                $totalHariLibur++;
                if (! $isWeekend && $isOverride) {
                    $totalHariLiburKhusus++;
                }
            } elseif ($status === 'kerja_khusus') {
                $jamHari = ($override && $override->jam_kerja !== null) ? (float) $override->jam_kerja : $jamStandar;
                $totalHariKerjaKhusus++;
                $totalHariKerjaAktif++;
                $totalJamKerjaAktif += $jamHari;
            } else {
                // 'kerja'
                $jamHari = ($override && $override->jam_kerja !== null) ? (float) $override->jam_kerja : $jamStandar;
                $totalHariKerjaAktif++;
                $totalJamKerjaAktif += $jamHari;
            }

            $days[] = [
                'tanggal'      => $dateStr,
                'hari'         => $d,
                'day_of_week'  => $date->dayOfWeekIso, // 1 = Senin .. 7 = Minggu
                'is_weekend'   => $isWeekend,
                'status_hari'  => $status,
                'jam_kerja'    => round($jamHari, 2),
                'jenis_libur'  => $jenisLibur,
                'keterangan'   => $keterangan,
                'is_override'  => $isOverride,
            ];
        }

        $jamEfektifPerHari = $totalHariKerjaAktif > 0
            ? round($totalJamKerjaAktif / $totalHariKerjaAktif, 2)
            : $jamStandar;

        return [
            'tahun'                    => $tahun,
            'bulan'                    => $bulan,
            'jam_standar'              => $jamStandar,
            'jam_efektif_per_hari'     => $jamEfektifPerHari,
            'total_hari_bulan'         => $totalHariBulan,
            'hari_kerja_reguler'       => $hariKerjaReguler,
            'total_hari_libur'         => $totalHariLibur,
            'total_hari_libur_khusus'  => $totalHariLiburKhusus,
            'total_hari_kerja_khusus'  => $totalHariKerjaKhusus,
            'total_hari_kerja_aktif'   => $totalHariKerjaAktif,
            'total_jam_kerja_aktif'    => round($totalJamKerjaAktif, 2),
            'has_kalender_override'    => $overrides->isNotEmpty(),
            'days'                     => $days,
        ];
    }

    /**
     * Sinkronisasi jumlah_hari_kerja pada tabel ringkasan bulanan `hari_kerja_aktifs`
     * dari pengaturan kalender tanggal bulan tersebut.
     */
    public static function syncBulanDariKalender(int $tahun, int $bulan, ?float $jamPerHari = null, ?string $keterangan = null): self
    {
        $stats    = static::hitungStatistikBulan($tahun, $bulan, $jamPerHari);
        $existing = static::where('tahun', $tahun)->where('bulan', $bulan)->first();

        $jam = $jamPerHari ?? ($existing ? (float) $existing->jam_kerja_per_hari : 7.50);
        $ket = $keterangan ?? ($existing ? $existing->keterangan : null);

        if ($stats['has_kalender_override'] && empty($ket)) {
            $ket = 'Terintegrasi kalender (' . $stats['total_hari_libur_khusus'] . ' libur, ' . $stats['total_hari_kerja_khusus'] . ' kerja khusus)';
        }

        return static::updateOrCreate(
            ['tahun' => $tahun, 'bulan' => $bulan],
            [
                'jumlah_hari_kerja'  => $stats['total_hari_kerja_aktif'],
                'jam_kerja_per_hari' => $jam,
                'keterangan'         => $ket,
            ]
        );
    }

    /**
     * Hitung total jam kerja aktif bulanan atau tahunan untuk periode tertentu.
     * Otomatis menjumlahkan jam kerja khusus (misal Ramadhan) per tanggal jika kalender diatur.
     */
    public static function getJamKerjaAktif(int $tahun, $bulan): float
    {
        if ($bulan === 'all' || $bulan === null || $bulan === 0) {
            $totalJam = 0.0;
            for ($m = 1; $m <= 12; $m++) {
                $totalJam += static::getJamKerjaAktif($tahun, $m);
            }
            return (float) $totalJam;
        }

        $bulanInt = (int) $bulan;
        $stats    = static::hitungStatistikBulan($tahun, $bulanInt);

        if ($stats['has_kalender_override']) {
            return (float) $stats['total_jam_kerja_aktif'];
        }

        $record = static::where('tahun', $tahun)->where('bulan', $bulanInt)->first();
        if ($record) {
            return (float) ($record->jumlah_hari_kerja * $record->jam_kerja_per_hari);
        }

        return (float) $stats['total_jam_kerja_aktif'];
    }

    /**
     * Dapatkan jumlah hari kerja aktif.
     */
    public static function getHariKerja(int $tahun, $bulan): int
    {
        if ($bulan === 'all' || $bulan === null || $bulan === 0) {
            $totalHari = 0;
            for ($m = 1; $m <= 12; $m++) {
                $totalHari += static::getHariKerja($tahun, $m);
            }
            return $totalHari;
        }

        $bulanInt = (int) $bulan;
        $stats    = static::hitungStatistikBulan($tahun, $bulanInt);

        if ($stats['has_kalender_override']) {
            return (int) $stats['total_hari_kerja_aktif'];
        }

        $record = static::where('tahun', $tahun)->where('bulan', $bulanInt)->first();
        if ($record) {
            return (int) $record->jumlah_hari_kerja;
        }

        return (int) $stats['total_hari_kerja_aktif'];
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

    public function getTotalJamAttribute(): float
    {
        return round($this->jumlah_hari_kerja * $this->jam_kerja_per_hari, 1);
    }
}
