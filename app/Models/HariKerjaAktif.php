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
     * Hitung detail kalender & statistik hari kerja aktif untuk satu bulan tertentu.
     */
    public static function hitungStatistikBulan(int $tahun, int $bulan): array
    {
        $start = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $end   = $start->copy()->endOfMonth()->startOfDay();
        $totalHariBulan = $start->daysInMonth;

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
                $totalHariLibur++;
                if (! $isWeekend && $isOverride) {
                    $totalHariLiburKhusus++;
                }
            } elseif ($status === 'kerja_khusus') {
                $totalHariKerjaKhusus++;
                $totalHariKerjaAktif++;
            } else {
                // 'kerja'
                $totalHariKerjaAktif++;
            }

            $days[] = [
                'tanggal'      => $dateStr,
                'hari'         => $d,
                'day_of_week'  => $date->dayOfWeekIso, // 1 = Senin .. 7 = Minggu
                'is_weekend'   => $isWeekend,
                'status_hari'  => $status,
                'jenis_libur'  => $jenisLibur,
                'keterangan'   => $keterangan,
                'is_override'  => $isOverride,
            ];
        }

        return [
            'tahun'                    => $tahun,
            'bulan'                    => $bulan,
            'total_hari_bulan'         => $totalHariBulan,
            'hari_kerja_reguler'       => $hariKerjaReguler,
            'total_hari_libur'         => $totalHariLibur,
            'total_hari_libur_khusus'  => $totalHariLiburKhusus,
            'total_hari_kerja_khusus'  => $totalHariKerjaKhusus,
            'total_hari_kerja_aktif'   => $totalHariKerjaAktif,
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
        $stats    = static::hitungStatistikBulan($tahun, $bulan);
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
        $hari     = static::getHariKerja($tahun, $bulanInt);
        $record   = static::where('tahun', $tahun)->where('bulan', $bulanInt)->first();
        $jamPerHari = $record ? (float) $record->jam_kerja_per_hari : 7.50;

        return (float) ($hari * $jamPerHari);
    }

    /**
     * Dapatkan jumlah hari kerja aktif.
     * Prioritas:
     * 1. Jika ada pengaturan tanggal di `hari_kerja_kalenders` -> hitung dari kalender.
     * 2. Jika belum ada pengaturan kalender tapi ada record historis di `hari_kerja_aktifs` -> pakai record tersebut.
     * 3. Jika belum ada keduanya -> hitung otomatis hari kerja reguler (Senin-Jumat) dari kalender.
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
