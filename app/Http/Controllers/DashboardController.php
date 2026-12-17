<?php

namespace App\Http\Controllers;

use App\Models\AlokasiPekerjaan;
use App\Models\CkpApproval;
use App\Models\HariKerjaAktif;
use App\Models\Team;
use App\Models\User;
use App\Services\KinerjaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Jika Admin -> Redirect ke Dashboard Admin
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $bulanInput = $request->input('bulan', Carbon::now()->month);
        $currentMonth = $bulanInput === 'all' ? 'all' : (int) $bulanInput;

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = ['all' => 'Seluruh Bulan'] + $this->getDaftarBulan();

        // Global Chart & Calendar Data
        $calendarTasksQuery = AlokasiPekerjaan::with(['pegawai.tim', 'tim'])
            ->where(function ($q) use ($currentYear, $currentMonth) {
                if ($currentMonth === 'all') {
                    $q->where(function ($sq) use ($currentYear) {
                        $sq->where('tahun', $currentYear);
                    })->orWhere(function ($sq) use ($currentYear) {
                        $sq->whereNull('tahun')
                           ->whereYear('tanggal_mulai', $currentYear);
                    });
                } else {
                    $q->where(function ($sq) use ($currentYear, $currentMonth) {
                        $sq->where('tahun', $currentYear)->where('bulan', $currentMonth);
                    })->orWhere(function ($sq) use ($currentYear, $currentMonth) {
                        $sq->whereNull('tahun')
                           ->whereYear('tanggal_mulai', $currentYear)
                           ->whereMonth('tanggal_mulai', $currentMonth);
                    });
                }
            })->get();

        $calendarEvents = [];
        foreach ($calendarTasksQuery as $task) {
            if ($task->tanggal_mulai) {
                $endDate = $task->tanggal_selesai ? (clone $task->tanggal_selesai)->addDay() : (clone $task->tanggal_mulai)->addDay();
                $asalTim = $task->asal_tim ?: ($task->tim ? $task->tim->nama_tim : ($task->pegawai && $task->pegawai->tim ? $task->pegawai->tim->nama_tim : '-'));
                $calendarEvents[] = [
                    'id' => $task->id,
                    'title' => $task->nama_kegiatan,
                    'start' => $task->tanggal_mulai->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                    'pegawai' => $task->pegawai ? $task->pegawai->name : 'Unknown',
                    'asal_tim' => $asalTim,
                    'pekerjaan' => $task->nama_kegiatan,
                ];
            }
        }

        $globalRekapPegawai = KinerjaService::rekapKinerjaSemuaPegawai($currentYear, $currentMonth);
        $globalChartLabels = [];
        $globalChartPekerjaan = [];
        $globalChartKinerja = [];
        foreach ($globalRekapPegawai as $rp) {
            $globalChartLabels[] = $rp['pegawai']->name;
            $globalChartPekerjaan[] = $rp['total_pekerjaan'];
            $globalChartKinerja[] = $rp['skor_kinerja'];
        }

        // 2. DASHBOARD KEPALA BPS
        if ($user->isKepala()) {
            $totalPegawai = User::where('is_active', true)->whereNotIn('role', ['admin', 'kepala_bps'])->count();
            $totalTim = Team::forYear($currentYear)->where('is_active', true)->count();
            if ($totalTim === 0) {
                $totalTim = Team::where('is_active', true)->count();
            }

            $allTasks = AlokasiPekerjaan::where(function ($q) use ($currentYear, $currentMonth) {
                $q->where(function ($sq) use ($currentYear, $currentMonth) {
                    $sq->where('tahun', $currentYear)->where('bulan', $currentMonth);
                })->orWhere(function ($sq) use ($currentYear, $currentMonth) {
                    $sq->whereNull('tahun')
                       ->whereYear('tanggal_mulai', $currentYear)
                       ->whereMonth('tanggal_mulai', $currentMonth);
                });
            })->get();

            $totalPekerjaan = $allTasks->count();
            $pekerjaanSelesai = $allTasks->filter(function ($t) {
                return $t->status === 'selesai'
                    || $t->status_waktu === 'selesai'
                    || ($t->target_kuantitas > 0 && $t->realisasi_kuantitas >= $t->target_kuantitas);
            })->count();
            $pekerjaanBerjalan = $allTasks->filter(function ($t) {
                $isSelesai = $t->status === 'selesai'
                    || $t->status_waktu === 'selesai'
                    || ($t->target_kuantitas > 0 && $t->realisasi_kuantitas >= $t->target_kuantitas);
                return ! $isSelesai && ($t->status === 'berjalan' || $t->status_waktu === 'berjalan');
            })->count();

            // Rekap kinerja seluruh pegawai
            $rekapPegawai = KinerjaService::rekapKinerjaSemuaPegawai($currentYear, $currentMonth);
            $rekapTim = KinerjaService::rekapKinerjaTim($currentYear, $currentMonth);

            $avgSkorKinerja = count($rekapPegawai) > 0 ? round(collect($rekapPegawai)->avg('skor_kinerja'), 2) : 0;
            $avgCkp = count($rekapPegawai) > 0 ? round(collect($rekapPegawai)->avg('nilai_ckp'), 2) : 0;

            $pendingCkpApprovals = CkpApproval::where('status', CkpApproval::STATUS_MENUNGGU)->count();
            $pendingTambahanCount = AlokasiPekerjaan::where('jenis_pekerjaan', 'tambahan')
                ->where(function ($q) {
                    $q->whereNull('status_penilaian')
                      ->orWhere('status_penilaian', 'belum_dinilai');
                })
                ->count();

            // Chart data: Pegawai
            $chartPegawaiLabels = [];
            $chartPegawaiScores = [];
            $chartPegawaiCkps   = [];
            foreach (array_slice($rekapPegawai, 0, 10) as $rp) {
                $chartPegawaiLabels[] = $rp['pegawai']->name;
                $chartPegawaiScores[] = $rp['skor_kinerja'];
                $chartPegawaiCkps[]   = $rp['nilai_ckp'];
            }

            // Chart data: Tim
            $chartTimLabels = [];
            $chartTimScores = [];
            $chartTimCkps   = [];
            foreach ($rekapTim as $rt) {
                $chartTimLabels[] = $rt['tim']->singkatan ?? $rt['tim']->nama_tim;
                $chartTimScores[] = $rt['skor_kinerja'];
                $chartTimCkps[]   = $rt['avg_ckp'];
            }

            return Inertia::render('Dashboard/Index', [
                'currentYear' => $currentYear,
                'currentMonth' => $currentMonth,
                'stats' => [
                    'avgCkp' => $avgCkp ?? '—',
                    'totalTasks' => $totalPekerjaan ?? 0,
                    'completedTasks' => $pekerjaanSelesai ?? 0,
                    'inProgressTasks' => $pekerjaanBerjalan ?? 0,
                    'pendingApprovals' => $pendingCkpApprovals ?? 0,
                    'activeUsers' => $totalPegawai ?? 0,
                ],
                'rekapPegawai' => array_slice($rekapPegawai ?? [], 0, 10),
                'shortcuts' => [
                    ['href' => route('ckp.approval.index'), 'title' => 'Approve CKP', 'description' => 'Periksa dan setujui pengajuan CKP pegawai.'],
                    ['href' => route('ckp.nilai', ['jenis_pekerjaan' => 'tambahan']), 'title' => 'Penilaian Kinerja', 'description' => 'Lakukan penilaian pekerjaan tambahan pegawai.'],
                    ['href' => route('alokasi.tim'), 'title' => 'Alokasi Tim', 'description' => 'Pantau dan distribusikan pekerjaan tim.'],
                ],
            ]);
        }

        // 3. DASHBOARD KETUA TIM
        if ($user->isKetuaTim()) {
            $tim = $user->tim;
            $timId = $tim ? $tim->id : null;

            // Kinerja pribadi ketua tim (user itu sendiri)
            $kinerja = KinerjaService::hitungKinerjaPegawai($user->id, $currentYear, $currentMonth);
            $personalTasks = $kinerja['items'];

            // Tugas tim
            $teamTasks = AlokasiPekerjaan::where(function ($q) use ($currentYear, $currentMonth) {
                $q->where(function ($sq) use ($currentYear, $currentMonth) {
                    $sq->where('tahun', $currentYear)->where('bulan', $currentMonth);
                })->orWhere(function ($sq) use ($currentYear, $currentMonth) {
                    $sq->whereNull('tahun')
                       ->whereYear('tanggal_mulai', $currentYear)
                       ->whereMonth('tanggal_mulai', $currentMonth);
                });
            })->where(function ($q) use ($timId, $user) {
                if ($timId) {
                    $q->where('tim_id', $timId)->orWhere('created_by', $user->id);
                } else {
                    $q->where('created_by', $user->id);
                }
            })->get();

            $totalUtama = $teamTasks->where('jenis_pekerjaan', 'utama')->count();
            $totalTambahan = $teamTasks->where('jenis_pekerjaan', 'tambahan')->count();
            $pekerjaanSelesai = $teamTasks->filter(function ($t) {
                return $t->status === 'selesai'
                    || $t->status_waktu === 'selesai'
                    || ($t->target_kuantitas > 0 && $t->realisasi_kuantitas >= $t->target_kuantitas);
            })->count();
            $pekerjaanBerjalan = $teamTasks->filter(function ($t) {
                $isSelesai = $t->status === 'selesai'
                    || $t->status_waktu === 'selesai'
                    || ($t->target_kuantitas > 0 && $t->realisasi_kuantitas >= $t->target_kuantitas);
                return ! $isSelesai && ($t->status === 'berjalan' || $t->status_waktu === 'berjalan');
            })->count();
            $totalTarget = (float) $teamTasks->sum('target_kuantitas');
            $totalRealisasi = (float) $teamTasks->sum('realisasi_kuantitas');

            // Kinerja anggota dalam tim
            $rekapTimPegawai = KinerjaService::rekapKinerjaSemuaPegawai($currentYear, $currentMonth, $timId);

            $timSkorKinerja = count($rekapTimPegawai) > 0 ? round(collect($rekapTimPegawai)->avg('skor_kinerja'), 2) : 0;
            $timCkp = count($rekapTimPegawai) > 0 ? round(collect($rekapTimPegawai)->avg('nilai_ckp'), 2) : 0;

            $pendingPenilaianKetua = $teamTasks->where('jenis_pekerjaan', 'utama')
                ->where('pegawai_id', '!=', $user->id)
                ->filter(fn ($t) => empty($t->status_penilaian) || $t->status_penilaian === 'belum_dinilai')
                ->count();

            // Chart data
            $chartLabels = [];
            $chartScores = [];
            $chartCkps   = [];
            foreach ($rekapTimPegawai as $p) {
                $chartLabels[] = $p['pegawai']->name;
                $chartScores[] = $p['skor_kinerja'];
                $chartCkps[]   = $p['nilai_ckp'];
            }

            return Inertia::render('Dashboard/Index', [
                'currentYear' => $currentYear,
                'currentMonth' => $currentMonth,
                'stats' => [
                    'avgCkp' => $timCkp ?? $kinerja['nilai_ckp'] ?? '—',
                    'totalTasks' => $totalUtama ?? 0,
                    'completedTasks' => $pekerjaanSelesai ?? 0,
                    'inProgressTasks' => $pekerjaanBerjalan ?? 0,
                    'pendingApprovals' => $pendingPenilaianKetua ?? 0,
                    'activeUsers' => count($rekapTimPegawai ?? []),
                ],
                'rekapPegawai' => array_slice($rekapTimPegawai ?? [], 0, 10),
                'shortcuts' => [
                    ['href' => route('alokasi.tim'), 'title' => 'Alokasikan Pekerjaan', 'description' => 'Tambahkan dan distribusikan pekerjaan kepada anggota tim.'],
                    ['href' => route('ckp.index'), 'title' => 'Isi Realisasi', 'description' => 'Input dan perbarui realisasi pekerjaan.'],
                    ['href' => route('ckp.nilai'), 'title' => 'Penilaian Kinerja', 'description' => 'Lakukan penilaian terhadap pekerjaan utama anggota tim.'],
                ],
            ]);
        }

        // 4. DASHBOARD PEGAWAI / ANGGOTA TIM
        $kinerja = KinerjaService::hitungKinerjaPegawai($user->id, $currentYear, $currentMonth);
        $personalTasks = $kinerja['items'];

        // Rekap anggota tim (sama seperti ketua)
        $tim = $user->tim;
        $timId = $tim ? $tim->id : null;
        $rekapTimPegawai = KinerjaService::rekapKinerjaSemuaPegawai($currentYear, $currentMonth, $timId);

        return Inertia::render('Dashboard/Index', [
            'currentYear' => $currentYear,
            'currentMonth' => $currentMonth,
            'stats' => [
                'avgCkp' => $kinerja['nilai_ckp'] ?? '—',
                'totalTasks' => count($personalTasks ?? []),
                'completedTasks' => collect($personalTasks ?? [])->where('status', 'selesai')->count(),
                'inProgressTasks' => collect($personalTasks ?? [])->where('status', '!=', 'selesai')->count(),
                'pendingApprovals' => 0,
                'activeUsers' => count($rekapTimPegawai ?? []),
            ],
            'rekapPegawai' => array_slice($rekapTimPegawai ?? [], 0, 10),
            'shortcuts' => [
                ['href' => route('ckp.index'), 'title' => 'Isi Realisasi', 'description' => 'Input dan perbarui realisasi pekerjaan yang ditugaskan kepada Anda.'],
                ['href' => route('alokasi.pegawai'), 'title' => 'Alokasi Pegawai', 'description' => 'Lihat daftar pekerjaan yang dialokasikan kepada Anda.'],
            ],
        ]);
    }
}
