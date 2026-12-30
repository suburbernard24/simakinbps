<?php

namespace App\Http\Controllers;

use App\Models\AlokasiPekerjaan;
use App\Models\CkpApproval;
use App\Models\HariKerjaAktif;
use App\Models\HariKerjaKalender;
use App\Models\Team;
use App\Models\TeamMembership;
use App\Models\User;
use App\Services\CkpApprovalService;
use App\Services\KinerjaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CkpController extends Controller
{

    // =========================================================================
    // 1. CKP SAYA (Pekerjaan Utama, Pekerjaan Tambahan, Realisasi)
    // =========================================================================

    public function index(Request $request)
    {
        $user = Auth::user();
        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $bulanInput  = $request->input('bulan', Carbon::now()->month);
        $currentMonth = ($bulanInput === '' || $bulanInput === null || $bulanInput === 'all') ? null : (int) $bulanInput;
        $selectedAsalTim = $request->input('asal_tim');
        $selectedJenisPekerjaan = $request->input('jenis_pekerjaan');

        // Ambil data dari KinerjaService untuk konsistensi formula
        $kinerja = KinerjaService::hitungKinerjaPegawai($user->id, $currentYear, $currentMonth ?? 'all');

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();
        $daftarTim = Team::forYear($currentYear)->where('is_active', true)->orderBy('nama_tim')->get();
        if ($daftarTim->isEmpty()) {
            $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->get();
        }

        // Reset asal_tim jika tidak ada di daftar tim tahun terpilih
        if ($selectedAsalTim && !$daftarTim->pluck('nama_tim')->contains($selectedAsalTim)) {
            $selectedAsalTim = null;
        }

        // Untuk kompatibilitas tampilan blade
        $ckp = $kinerja['utama'];
        $ckp_tambahan = $kinerja['tambahan'];

        if ($selectedAsalTim) {
            $ckp = $ckp->filter(function($i) use ($selectedAsalTim) {
                return $i->asal_tim === $selectedAsalTim || ($i->tim && $i->tim->nama_tim === $selectedAsalTim);
            });
            $ckp_tambahan = $ckp_tambahan->filter(function($i) use ($selectedAsalTim) {
                return $i->asal_tim === $selectedAsalTim || ($i->tim && $i->tim->nama_tim === $selectedAsalTim);
            });
        }

        if ($selectedJenisPekerjaan === 'utama') {
            $ckp_tambahan = collect();
        } elseif ($selectedJenisPekerjaan === 'tambahan') {
            $ckp = collect();
        }

        $totalTarget = $kinerja['total_target'];
        $totalRealisasi = $kinerja['total_realisasi'];
        $avgPersentaseKuantitas = $kinerja['avg_kuantitas'];
        $avgKualitas = $kinerja['avg_kualitas'];
        $avgNilaiCkp = $kinerja['nilai_ckp'];
        $skorKinerja = $kinerja['skor_kinerja'];
        $totalEstimasiJam = $kinerja['total_estimasi_jam'];
        $jamKerjaAktif = $kinerja['jam_kerja_aktif'];
        $hariKerjaAktif = $kinerja['hari_kerja_aktif'];

        $countBelumDinilai = $kinerja['items']->where('status_penilaian', 'belum_dinilai')->count();
        $countSudahDinilai = $kinerja['items']->where('status_penilaian', 'sudah_dinilai')->count();

        $approvalBulan = $currentMonth ?: Carbon::now()->month;
        $approvalTarget = CkpApproval::with('logs.actor')
            ->where('user_id', $user->id)
            ->where('jenis_dokumen', CkpApproval::JENIS_CKP_T)
            ->where('tahun', $currentYear)
            ->where('bulan', $approvalBulan)
            ->first();
        $approvalRealisasi = CkpApproval::with('logs.actor')
            ->where('user_id', $user->id)
            ->where('jenis_dokumen', CkpApproval::JENIS_CKP_R)
            ->where('tahun', $currentYear)
            ->where('bulan', $approvalBulan)
            ->first();

        $approvalTarget = CkpApprovalService::syncValidity($approvalTarget);
        $approvalRealisasi = CkpApprovalService::syncValidity($approvalRealisasi);

        // Logika aktivasi tombol Approve CKP-T & CKP-R
        $today = Carbon::today();
        $hasTargetUtama = $ckp->count() > 0;

        // CKP-T: tanggal 5 atau hari kerja pengganti dari kalender hari kerja aktif
        $targetDateT = Carbon::create($currentYear, $approvalBulan, 5)->startOfDay();
        $effectiveDateT = $targetDateT->copy();
        if (class_exists(HariKerjaKalender::class)) {
            $isHolidayOrWeekend = function (Carbon $d) {
                $cal = HariKerjaKalender::whereDate('tanggal', $d->toDateString())->first();
                if ($cal) {
                    return $cal->status_hari === 'libur';
                }
                return $d->isWeekend();
            };
            if ($isHolidayOrWeekend($effectiveDateT)) {
                $nextWorkDay = $effectiveDateT->copy()->addDay();
                while ($isHolidayOrWeekend($nextWorkDay) && $nextWorkDay->month === (int) $approvalBulan) {
                    $nextWorkDay->addDay();
                }
                if ($nextWorkDay->month === (int) $approvalBulan && !$isHolidayOrWeekend($nextWorkDay)) {
                    $effectiveDateT = $nextWorkDay;
                } else {
                    $prevWorkDay = $effectiveDateT->copy()->subDay();
                    while ($isHolidayOrWeekend($prevWorkDay) && $prevWorkDay->month === (int) $approvalBulan) {
                        $prevWorkDay->subDay();
                    }
                    if (!$isHolidayOrWeekend($prevWorkDay)) {
                        $effectiveDateT = $prevWorkDay;
                    }
                }
            }
        } elseif ($effectiveDateT->isWeekend()) {
            $effectiveDateT->next(Carbon::MONDAY);
        }

        $canApproveCkpT = $hasTargetUtama && $today->gte($effectiveDateT);
        $ckpTReason = !$hasTargetUtama
            ? 'Target pekerjaan utama belum tersedia.'
            : ($today->lt($effectiveDateT) ? 'Aktif mulai ' . $effectiveDateT->translatedFormat('d F Y') . '.' : '');

        // CKP-R: aktif mulai tanggal terakhir bulan berjalan
        $lastDayOfMonth = Carbon::create($currentYear, $approvalBulan, 1)->endOfMonth()->startOfDay();
        $canApproveCkpR = $hasTargetUtama && $today->gte($lastDayOfMonth);
        $ckpRReason = !$hasTargetUtama
            ? 'Target pekerjaan utama belum tersedia.'
            : ($today->lt($lastDayOfMonth) ? 'Aktif mulai ' . $lastDayOfMonth->translatedFormat('d F Y') . '.' : '');

        return view('ckp.index', compact(
            'ckp',
            'ckp_tambahan',
            'currentYear',
            'currentMonth',
            'approvalBulan',
            'approvalTarget',
            'approvalRealisasi',
            'canApproveCkpT',
            'ckpTReason',
            'canApproveCkpR',
            'ckpRReason',
            'totalTarget',
            'totalRealisasi',
            'avgPersentaseKuantitas',
            'avgKualitas',
            'avgNilaiCkp',
            'skorKinerja',
            'totalEstimasiJam',
            'jamKerjaAktif',
            'hariKerjaAktif',
            'countBelumDinilai',
            'countSudahDinilai',
            'daftarTahun',
            'daftarBulan',
            'daftarTim',
            'selectedAsalTim',
            'selectedJenisPekerjaan'
        ));
    }

    /**
     * Pegawai mengisi realisasi pekerjaan miliknya sendiri (Utama maupun Tambahan).
     */
    public function ckp_edit(Request $request, $id)
    {
        $user = Auth::user();

        $item = AlokasiPekerjaan::findOrFail($id);

        // Proteksi Hak Akses: Pegawai HANYA boleh mengisi realisasi pekerjaannya sendiri!
        if ($item->pegawai_id !== $user->id) {
            abort(403, 'Akses Ditolak: Anda hanya dapat mengisi realisasi pekerjaan milik Anda sendiri.');
        }

        $hasExistingBukti = !empty($item->link_bukti);

        $request->validate([
            'realisasi_kuantitas' => 'required|numeric|min:0',
            'catatan_realisasi'   => 'nullable|string|max:1000',
            'file_bukti'          => ($hasExistingBukti ? 'nullable' : 'required') . '|file|mimes:jpg,jpeg,png,webp,pdf,rar,zip|max:3072',
        ], [
            'file_bukti.required' => 'Upload File Bukti wajib diisi sebelum menyimpan realisasi.',
            'file_bukti.mimes'    => 'Format file bukti harus berupa Image (JPG/PNG/WEBP), PDF, RAR, atau ZIP.',
            'file_bukti.max'      => 'Ukuran file bukti maksimal 3 MB.',
        ]);

        $realisasi = (float) $request->input('realisasi_kuantitas');
        $target = (float) $item->target_kuantitas;
        $persentase = AlokasiPekerjaan::hitungPersentaseKuantitas($realisasi, $target);

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $destPath = public_path('uploads/bukti_ckp');
            if (!is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
            $file->move($destPath, $filename);
            $item->link_bukti = asset('uploads/bukti_ckp/' . $filename);
        }

        $item->realisasi_kuantitas  = $realisasi;
        $item->persentase_kuantitas = $persentase;
        $item->catatan_realisasi    = $request->catatan_realisasi;
        $item->tanggal_realisasi    = Carbon::now()->toDateString();
        
        // Status otomatis berdasarkan realisasi vs target
        $item->status = ($realisasi >= $target && $target > 0) ? 'selesai' : 'berjalan';

        // Jika sudah dinilai sebelumnya, update kembali nilai CKP
        if ($item->kualitas > 0) {
            $item->nilai_ckp = round(($persentase + $item->kualitas) / 2, 2);
        }

        $item->save();

        return redirect()->route('ckp.index', ['tahun' => $item->tahun, 'bulan' => $item->bulan])
                         ->with('success', "Realisasi pekerjaan '{$item->nama_kegiatan}' berhasil disimpan.");
    }

    /**
     * Input Pekerjaan Tambahan secara mandiri melalui CKP Saya.
     */
    public function ckp_aksi_tambahan(Request $request)
    {
        $user = Auth::user();

        $namaKegiatan = $request->input('nama_kegiatan') ?? $request->input('uraian_kegiatan');
        if (empty($namaKegiatan)) {
            return back()->withInput()->withErrors(['uraian_kegiatan' => 'Nama / Uraian kegiatan wajib diisi.']);
        }

        $request->validate([
            'satuan'          => 'required|string|max:100',
            'estimasi_waktu'  => 'required|numeric|min:1', // Satuan Jam
            'keterangan'      => 'nullable|string|max:1000',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ]);

        $target = (float) ($request->input('target_kuantitas') ?? $request->input('target', 1));
        $realisasi = (float) ($request->input('realisasi_kuantitas') ?? $request->input('realisasi', 0));
        $persentase = AlokasiPekerjaan::hitungPersentaseKuantitas($realisasi, $target);

        $tglMulai = $request->filled('tanggal_mulai') 
            ? Carbon::parse($request->tanggal_mulai) 
            : ($request->filled('tahun') && $request->filled('bulan')
                ? Carbon::create((int) $request->tahun, (int) $request->bulan, 1)
                : Carbon::now()->startOfMonth());
        $tglSelesai = $request->filled('tanggal_selesai') 
            ? Carbon::parse($request->tanggal_selesai) 
            : $tglMulai->copy()->endOfMonth();

        $tahun = (int) ($request->input('tahun') ?? $tglMulai->year);
        $bulan = (int) ($request->input('bulan') ?? $tglMulai->month);

        $asalTim = $request->input('asal_tim') ?? ($user->tim ? $user->tim->nama_tim : 'Pribadi');
        $status = $request->input('status') ?? ($realisasi >= $target ? 'selesai' : 'berjalan');

        AlokasiPekerjaan::create([
            'nama_kegiatan'        => $namaKegiatan,
            'satuan'               => $request->satuan,
            'jenis_pekerjaan'      => 'tambahan', // Pekerjaan Tambahan mandiri
            'target_kuantitas'     => $target,
            'realisasi_kuantitas'  => $realisasi,
            'persentase_kuantitas' => $persentase,
            'asal_tim'             => $asalTim,
            'tim_id'               => $user->tim_id,
            'pegawai_id'           => $user->id,
            'created_by'           => $user->id,
            'keterangan'           => $request->keterangan,
            'estimasi_waktu'       => (float) $request->estimasi_waktu,
            'tanggal_mulai'        => $tglMulai,
            'tanggal_selesai'      => $tglSelesai,
            'tahun'                => $tahun,
            'bulan'                => $bulan,
            'status'               => $status,
            'catatan_realisasi'    => 'Pekerjaan tambahan dibuat mandiri oleh pegawai.',
            'tanggal_realisasi'    => Carbon::now()->toDateString(),
            'kualitas'             => 0,
            'nilai_ckp'            => 0,
            'status_penilaian'     => 'belum_dinilai',
        ]);

        return redirect()->route('ckp.index', ['tahun' => $tahun, 'bulan' => $bulan])
                         ->with('success', 'Pekerjaan tambahan berhasil ditambahkan ke CKP Saya.');
    }

    public function ckp_tambah(Request $request)
    {
        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $currentMonth = (int) $request->input('bulan', Carbon::now()->month);

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.tambah_tambahan', compact('currentYear', 'currentMonth', 'daftarTahun', 'daftarBulan'));
    }

    public function ckp_edit_tambahan($id)
    {
        $user = Auth::user();

        $item = AlokasiPekerjaan::where('jenis_pekerjaan', 'tambahan')
                                ->where('pegawai_id', $user->id)
                                ->findOrFail($id);

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.edit_tambahan', compact('item', 'daftarTahun', 'daftarBulan'));
    }

    public function ckp_update(Request $request, $id)
    {
        $user = Auth::user();

        $item = AlokasiPekerjaan::where('jenis_pekerjaan', 'tambahan')
                                ->where('pegawai_id', $user->id)
                                ->findOrFail($id);

        $request->validate([
            'uraian_kegiatan'     => 'required|string|max:255',
            'satuan'              => 'required|string|max:100',
            'target_kuantitas'    => 'required|numeric|min:0.01',
            'realisasi_kuantitas' => 'required|numeric|min:0',
            'estimasi_waktu'      => 'required|numeric|min:1',
            'keterangan'          => 'nullable|string|max:1000',
        ]);

        $target = (float) $request->target_kuantitas;
        $realisasi = (float) $request->realisasi_kuantitas;
        $persentase = AlokasiPekerjaan::hitungPersentaseKuantitas($realisasi, $target);

        $item->nama_kegiatan        = $request->uraian_kegiatan;
        $item->satuan               = $request->satuan;
        $item->target_kuantitas     = $target;
        $item->realisasi_kuantitas  = $realisasi;
        $item->persentase_kuantitas = $persentase;
        $item->estimasi_waktu       = (float) $request->estimasi_waktu;
        $item->keterangan           = $request->keterangan;
        $item->status               = $realisasi >= $target ? 'selesai' : 'berjalan';

        if ($item->kualitas > 0) {
            $item->nilai_ckp = round(($persentase + $item->kualitas) / 2, 2);
        }

        $item->save();

        return redirect()->route('ckp.index', ['tahun' => $item->tahun, 'bulan' => $item->bulan])
                         ->with('success', 'Pekerjaan tambahan berhasil diperbarui.');
    }

    public function ckp_hapus_tambahan($id)
    {
        $user = Auth::user();

        $item = AlokasiPekerjaan::where('jenis_pekerjaan', 'tambahan')
                                ->where('pegawai_id', $user->id)
                                ->findOrFail($id);

        $tahun = $item->tahun;
        $bulan = $item->bulan;
        $item->delete();

        return redirect()->route('ckp.index', ['tahun' => $tahun, 'bulan' => $bulan])
                         ->with('success', 'Pekerjaan tambahan berhasil dihapus.');
    }

    // =========================================================================
    // L. PENILAIAN PEKERJAAN (Ketua Tim menilai anggota, Kepala BPS menilai Ketua Tim & Tambahan)
    // =========================================================================

    public function ckp_nilai(Request $request)
    {
        $penilai = Auth::user();

        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $bulanInput  = $request->input('bulan', Carbon::now()->month);
        $currentMonth = ($bulanInput === '' || $bulanInput === null || $bulanInput === 'all') ? null : (int) $bulanInput;
        $selectedUserId = $request->input('user_id');
        $selectedAsalTim = $request->input('asal_tim');
        $selectedJenisPekerjaan = $request->input('jenis_pekerjaan');

        $query = AlokasiPekerjaan::with(['pegawai', 'tim'])
            ->where(function ($q) use ($currentYear, $currentMonth) {
                if ($currentMonth) {
                    $q->where(function ($sq) use ($currentYear, $currentMonth) {
                        $sq->where('tahun', $currentYear)->where('bulan', $currentMonth);
                    })->orWhere(function ($sq) use ($currentYear, $currentMonth) {
                        $sq->whereNull('tahun')
                           ->whereYear('tanggal_mulai', $currentYear)
                           ->whereMonth('tanggal_mulai', $currentMonth);
                    });
                } else {
                    $q->where(function ($sq) use ($currentYear) {
                        $sq->where('tahun', $currentYear);
                    })->orWhere(function ($sq) use ($currentYear) {
                        $sq->whereNull('tahun')
                           ->whereYear('tanggal_mulai', $currentYear);
                    });
                }
            });

        // Filter berdasarkan kewenangan role penilai:
        if ($penilai->isKepala()) {
            // Kepala BPS berwenang menilai:
            // 1. Pekerjaan Utama milik Ketua Tim
            // 2. Pekerjaan Tambahan seluruh pegawai
            $query->where(function ($q) {
                $q->where('jenis_pekerjaan', 'tambahan')
                  ->orWhere(function ($sq) {
                      $sq->where('jenis_pekerjaan', 'utama')
                         ->whereHas('pegawai', function ($uq) {
                             $uq->where('role', 'ketua_tim')->orWhere('is_ketua_tim', true);
                         });
                  });
            });

            // Daftar user yang bisa dipilih Kepala BPS
            $users = User::where('is_active', true)
                ->where('role', '!=', 'admin')
                ->where('id', '!=', $penilai->id)
                ->orderBy('name')
                ->get();

        } elseif ($penilai->isKetuaTim()) {
            // Ketua Tim berwenang menilai:
            // Pekerjaan Utama milik anggota timnya (BUKAN dirinya sendiri)
            $query->where('jenis_pekerjaan', 'utama')
                  ->where('pegawai_id', '!=', $penilai->id);

            $penilaiTimId = $penilai->tim_id ?? Team::where('ketua_id', $penilai->id)->value('id');

            if ($penilaiTimId) {
                $query->where(function ($q) use ($penilaiTimId) {
                    $q->where('tim_id', $penilaiTimId)
                      ->orWhereHas('pegawai', function ($sq) use ($penilaiTimId) {
                          $sq->where('tim_id', $penilaiTimId);
                      });
                });
            }

            // Daftar anggota tim penilai
            $users = $penilaiTimId ? User::where('is_active', true)
                ->where('tim_id', $penilaiTimId)
                ->where('id', '!=', $penilai->id)
                ->orderBy('name')
                ->get() : collect();
        }

        $daftarTim = Team::forYear($currentYear)->where('is_active', true)->orderBy('nama_tim')->get();
        if ($daftarTim->isEmpty()) {
            $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->get();
        }

        if ($selectedAsalTim && !$daftarTim->pluck('nama_tim')->contains($selectedAsalTim)) {
            $selectedAsalTim = null;
        }

        if ($selectedUserId) {
            $query->where('pegawai_id', $selectedUserId);
        }

        if ($selectedAsalTim) {
            $query->where(function ($q) use ($selectedAsalTim) {
                $q->where('asal_tim', $selectedAsalTim)
                  ->orWhereHas('tim', function ($sq) use ($selectedAsalTim) {
                      $sq->where('nama_tim', $selectedAsalTim);
                  });
            });
        }

        if ($selectedJenisPekerjaan) {
            $query->where('jenis_pekerjaan', $selectedJenisPekerjaan);
        }

        $items = $query->orderBy('pegawai_id')->orderBy('jenis_pekerjaan')->get();
        $ckp = $items->where('jenis_pekerjaan', 'utama');
        $ckp_tambahan = $items->where('jenis_pekerjaan', 'tambahan');

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.nilai', compact(
            'ckp',
            'ckp_tambahan',
            'users',
            'selectedUserId',
            'selectedAsalTim',
            'selectedJenisPekerjaan',
            'daftarTim',
            'currentYear',
            'currentMonth',
            'daftarTahun',
            'daftarBulan'
        ));
    }

    /**
     * Simpan nilai kualitas pekerjaan oleh Penilai yang berwenang.
     */
    public function ckp_nilai_edit(Request $request, $id)
    {
        $penilai = Auth::user();

        $task = AlokasiPekerjaan::with('pegawai')->findOrFail($id);

        // Verifikasi izin penilaian
        if (!$penilai->canRateTask($task)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki kewenangan menilai pekerjaan ini.');
        }

        // Kunci penilaian: tolak jika pekerjaan sudah dinilai sebelumnya
        if ($task->status_penilaian === 'sudah_dinilai') {
            return redirect()->back()->with('error', "Penilaian pekerjaan '{$task->nama_kegiatan}' sudah dikunci karena telah dinilai sebelumnya.");
        }

        $request->validate([
            'kualitas'        => 'required|numeric|min:0|max:100',
            'catatan_penilai' => 'nullable|string|max:1000',
        ]);

        $kualitas = (float) $request->kualitas;
        $persentaseKuantitas = AlokasiPekerjaan::hitungPersentaseKuantitas(
            (float) $task->realisasi_kuantitas,
            (float) $task->target_kuantitas
        );

        $task->persentase_kuantitas = $persentaseKuantitas;
        $task->kualitas             = $kualitas;
        $task->nilai_ckp            = round(($persentaseKuantitas + $kualitas) / 2, 2);
        $task->penilai_id         = $penilai->id;
        $task->catatan_penilai    = $request->catatan_penilai;
        $task->tanggal_penilaian  = Carbon::now();
        $task->status_penilaian   = $request->input('status_penilaian', 'sudah_dinilai');
        $task->save();

        return redirect()->back()->with('success', "Penilaian pekerjaan '{$task->nama_kegiatan}' berhasil disimpan (Nilai Kualitas: {$kualitas}%, CKP: {$task->nilai_ckp}%).");
    }

    // =========================================================================
    // Q. REKAPAN CKP & EXPORT EXCEL / PDF
    // =========================================================================

    public function laporan(Request $request)
    {
        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $bulanInput  = $request->input('bulan', Carbon::now()->month);
        $currentMonth = ($bulanInput === '' || $bulanInput === null || $bulanInput === 'all') ? 'all' : (int) $bulanInput;
        $timId = $request->filled('tim_id') ? (int) $request->tim_id : null;

        $daftarTim = Team::forYear($currentYear)->where('is_active', true)->orderBy('nama_tim')->get();
        if ($daftarTim->isEmpty()) {
            $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->get();
        }
        if ($timId && !$daftarTim->pluck('id')->contains($timId)) {
            $timId = null;
        }

        // Bangun daftar seluruh pegawai aktif (non-admin & non-kepala_bps)
        $daftarPegawai = User::with('tim')
            ->where('is_active', true)
            ->whereNotIn('role', ['admin', 'kepala_bps'])
            ->orderBy('name')
            ->get()
            ->unique('id')
            ->values();

        $pegawaiInput = $request->input('pegawai_id', 'all');
        $selectedUserId = ($pegawaiInput === '' || $pegawaiInput === null || $pegawaiInput === 'all') ? 'all' : (int) $pegawaiInput;
        if ($selectedUserId !== 'all' && !$daftarPegawai->pluck('id')->contains($selectedUserId)) {
            $selectedUserId = 'all';
        }

        // Susun target pegawai sesuai filter Asal Penugasan (tim_id) & Pilih Pegawai (pegawai_id)
        $targetPegawais = $daftarPegawai;
        if ($timId) {
            $memberUserIds = TeamMembership::where('team_id', $timId)
                ->where('tahun', $currentYear)
                ->pluck('user_id')
                ->toArray();
            $ketuaId = Team::where('id', $timId)->value('ketua_id');
            if ($ketuaId && !in_array($ketuaId, $memberUserIds)) {
                $memberUserIds[] = $ketuaId;
            }

            $targetPegawais = $targetPegawais->filter(function ($peg) use ($memberUserIds, $timId) {
                if (!empty($memberUserIds)) {
                    return in_array($peg->id, $memberUserIds);
                }
                return (int) $peg->tim_id === $timId;
            })->values();
        }

        if ($selectedUserId !== 'all') {
            $targetPegawais = $targetPegawais->where('id', $selectedUserId)->values();
        }

        $rekapCkp = [];
        foreach ($targetPegawais as $peg) {
            $data = KinerjaService::hitungKinerjaPegawai($peg->id, $currentYear, $currentMonth);
            $data['tim_kerja'] = $peg->getTimKerjaLabelForYear($currentYear);
            $data['asal_penugasan'] = $data['tim_kerja'];
            $data['is_approved'] = CkpApproval::where('user_id', $peg->id)
                ->where('tahun', $currentYear)
                ->where('bulan', $currentMonth)
                ->where('status', 'disetujui')
                ->exists();
            $rekapCkp[] = $data;
        }

        // Urutkan berdasarkan Nilai CKP tertinggi, lalu jumlah pekerjaan, lalu nama
        usort($rekapCkp, function ($a, $b) {
            return ($b['nilai_ckp'] <=> $a['nilai_ckp'])
                ?: ($b['total_pekerjaan'] <=> $a['total_pekerjaan'])
                ?: strcmp($a['pegawai']->name, $b['pegawai']->name);
        });

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.laporan', compact(
            'daftarTim',
            'daftarPegawai',
            'selectedUserId',
            'timId',
            'currentYear',
            'currentMonth',
            'rekapCkp',
            'daftarTahun',
            'daftarBulan'
        ));
    }

    /**
     * Export Laporan CKP ke Excel (.xls Spreadsheet).
     */
    public function exportExcel(Request $request)
    {
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $bulanRaw = $request->input('bulan', Carbon::now()->month);
        $bulan = ($bulanRaw === '' || $bulanRaw === null || $bulanRaw === 'all') ? 'all' : (int) $bulanRaw;
        $userId = (int) $request->input('pegawai_id', Auth::id());

        $kinerja = KinerjaService::hitungKinerjaPegawai($userId, $tahun, $bulan);
        $pegawai = $kinerja['pegawai'];
        $kepala = User::getKepala() ?? $pegawai;

        $namaBulan = $bulan === 'all' ? 'Semua_Bulan' : ($this->getDaftarBulan()[$bulan] ?? $bulan);

        $filename = "Rekapan_CKP_{$pegawai->username}_{$namaBulan}_{$tahun}.xls";

        return response()->view('ckp.export_excel', compact(
            'kinerja',
            'pegawai',
            'kepala',
            'tahun',
            'bulan',
            'namaBulan'
        ))->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
          ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
          ->header('Cache-Control', 'max-age=0');
    }

    /**
     * Export / Print PDF Laporan CKP.
     */
    public function exportPdf(Request $request)
    {
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $bulanRaw = $request->input('bulan', Carbon::now()->month);
        $bulan = ($bulanRaw === '' || $bulanRaw === null || $bulanRaw === 'all') ? 'all' : (int) $bulanRaw;
        $userId = (int) $request->input('pegawai_id', Auth::id());

        $kinerja = KinerjaService::hitungKinerjaPegawai($userId, $tahun, $bulan);
        $pegawai = $kinerja['pegawai'];
        $kepala = User::getKepala() ?? $pegawai;

        $namaBulan = $bulan === 'all' ? 'Semua Bulan' : ($this->getDaftarBulan()[$bulan] ?? $bulan);

        return view('ckp.export_pdf', compact(
            'kinerja',
            'pegawai',
            'kepala',
            'tahun',
            'bulan',
            'namaBulan'
        ));
    }

    // =========================================================================
    // DOKUMEN CETAK RESMI BPS (CKP-R & CKP-T)
    // =========================================================================

    public function ckp_cetak($tahun, $bulan, Request $request)
    {
        $prepared = $this->prepareOfficialDocument((int) $tahun, (int) $bulan, $request, CkpApproval::JENIS_CKP_R);
        if ($prepared instanceof \Illuminate\Http\RedirectResponse) {
            return $prepared;
        }

        return view('ckp.cetak', $prepared);
    }

    public function ckp_t_cetak($tahun, $bulan, Request $request)
    {
        $prepared = $this->prepareOfficialDocument((int) $tahun, (int) $bulan, $request, CkpApproval::JENIS_CKP_T);
        if ($prepared instanceof \Illuminate\Http\RedirectResponse) {
            return $prepared;
        }

        $resolvedDate = static::resolveTanggalCetakTarget($prepared['tahun'], $prepared['bulan']);
        $prepared['tanggalCetakTarget'] = $resolvedDate->format('d');
        $prepared['bulanCetakTarget'] = $prepared['daftarBulan'][$resolvedDate->month] ?? $resolvedDate->month;
        $prepared['tahunCetakTarget'] = $resolvedDate->year;

        return view('ckp.t_cetak', $prepared);
    }

    /**
     * Tentukan tanggal cetak CKP-T: tanggal 5, atau mundur ke hari kerja sebelumnya
     * jika tanggal 5 jatuh pada akhir pekan (Sabtu/Minggu) atau tanggal merah.
     */
    public static function resolveTanggalCetakTarget(int $tahun, int $bulan): Carbon
    {
        $date = Carbon::create($tahun, $bulan, 5);
        for ($i = 0; $i < 15; $i++) {
            $override = HariKerjaKalender::whereDate('tanggal', $date->toDateString())->first();
            if ($override) {
                if ($override->status_hari === 'kerja_khusus' || $override->status_hari === 'kerja') {
                    return $date;
                }
                if ($override->status_hari === 'libur') {
                    $date->subDay();
                    continue;
                }
            }

            if ($date->isWeekend()) {
                $date->subDay();
                continue;
            }

            return $date;
        }

        return $date;
    }

    private function prepareOfficialDocument(int $tahun, int $bulan, Request $request, string $jenisDokumen)
    {
        if ($bulan < 1 || $bulan > 12) {
            $bulan = Carbon::now()->month;
        }

        $actor = Auth::user();
        $userId = (int) $request->input('user_id', $actor->id);
        $user = User::findOrFail($userId);

        if (!$actor->isKepala() && $actor->id !== $user->id) {
            abort(403, 'Anda tidak berwenang mencetak dokumen CKP pegawai ini.');
        }

        $approval = CkpApproval::where('user_id', $user->id)
            ->where('jenis_dokumen', $jenisDokumen)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->first();
        $approval = CkpApprovalService::syncValidity($approval);

        $daftarBulan = $this->getDaftarBulan();
        $kepala = User::getKepala() ?? $user;

        if ($approval && $approval->isPrintable() && !empty($approval->snapshot_payload)) {
            $snap = $approval->snapshot_payload;
            $toObjects = fn ($arr) => collect($arr)->map(function ($row) {
                $row['uraian_kegiatan'] = $row['nama_kegiatan'] ?? '';
                return (object) $row;
            });

            $ckp = $toObjects($snap['utama'] ?? []);
            $ckp_tambahan = $toObjects($snap['tambahan'] ?? []);
            $totalTarget = (float) ($snap['total_target'] ?? 0);
            $totalRealisasi = (float) ($snap['total_realisasi'] ?? 0);
            $avgPersentaseKuantitas = (float) ($snap['avg_persentase_kuantitas'] ?? 0);
            $avgKualitas = (float) ($snap['avg_kualitas'] ?? 0);
            $avgNilaiCkp = (float) ($snap['avg_nilai_ckp'] ?? 0);

            if ($approval->approver_name) {
                $kepala = clone $kepala;
                $kepala->name = $approval->approver_name;
                $kepala->nip = $approval->approver_nip ?? $kepala->nip;
            }

            $qrDataUri = CkpApprovalService::makeQrDataUri(route('ckp.verify', $approval->verification_token));
            $isPreview = false;

            return compact(
                'user',
                'kepala',
                'tahun',
                'bulan',
                'ckp',
                'ckp_tambahan',
                'totalTarget',
                'totalRealisasi',
                'avgPersentaseKuantitas',
                'avgKualitas',
                'avgNilaiCkp',
                'daftarBulan',
                'approval',
                'qrDataUri',
                'isPreview'
            );
        }

        // Kepala BPS diizinkan melihat preview pemeriksaan sebelum melakukan Approve
        if ($actor->isKepala() && $request->boolean('preview')) {
            $kinerja = KinerjaService::hitungKinerjaPegawai($user->id, $tahun, $bulan);
            $ckp = $kinerja['utama'];
            $ckp_tambahan = $kinerja['tambahan'];
            $totalTarget = $kinerja['total_target'];
            $totalRealisasi = $kinerja['total_realisasi'];
            $avgPersentaseKuantitas = $kinerja['avg_kuantitas'];
            $avgKualitas = $kinerja['avg_kualitas'];
            $avgNilaiCkp = $kinerja['nilai_ckp'];
            $qrDataUri = null;
            $isPreview = true;

            return compact(
                'user',
                'kepala',
                'tahun',
                'bulan',
                'ckp',
                'ckp_tambahan',
                'totalTarget',
                'totalRealisasi',
                'avgPersentaseKuantitas',
                'avgKualitas',
                'avgNilaiCkp',
                'daftarBulan',
                'approval',
                'qrDataUri',
                'isPreview'
            );
        }

        $namaBulan = $daftarBulan[$bulan] ?? $bulan;
        $pesan = ($approval && $approval->status === CkpApproval::STATUS_TIDAK_BERLAKU)
            ? "Persetujuan {$jenisDokumen} periode {$namaBulan} {$tahun} sudah tidak berlaku karena ada perubahan data CKP. Silakan ajukan persetujuan ulang."
            : "Dokumen {$jenisDokumen} periode {$namaBulan} {$tahun} belum disetujui Kepala BPS sehingga belum dapat dicetak.";

        return redirect()->route('ckp.index', ['tahun' => $tahun, 'bulan' => $bulan])->with('error', $pesan);
    }

    public function ckp_user(Request $request)
    {
        return redirect()->route('alokasi.pegawai', $request->query());
    }

    public function ckp_user_detail($id_user, Request $request)
    {
        $user = User::findOrFail($id_user);
        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $currentMonth = (int) $request->input('bulan', Carbon::now()->month);

        $kinerja = KinerjaService::hitungKinerjaPegawai($user->id, $currentYear, $currentMonth);
        $ckp = $kinerja['utama'];
        $ckp_tambahan = $kinerja['tambahan'];
        $totalTarget = $kinerja['total_target'];
        $totalRealisasi = $kinerja['total_realisasi'];
        $avgPersentaseKuantitas = $kinerja['avg_kuantitas'];
        $avgKualitas = $kinerja['avg_kualitas'];
        $avgNilaiCkp = $kinerja['nilai_ckp'];

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('ckp.user_detail', compact(
            'user',
            'ckp',
            'ckp_tambahan',
            'currentYear',
            'currentMonth',
            'totalTarget',
            'totalRealisasi',
            'avgPersentaseKuantitas',
            'avgKualitas',
            'avgNilaiCkp',
            'daftarTahun',
            'daftarBulan'
        ));
    }

    public function exportGabunganExcel(Request $request)
    {
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $pegawai = Auth::user();

        $kinerja = KinerjaService::hitungKinerjaPegawai($pegawai->id, $tahun, $bulan);
        $kepala = User::getKepala() ?? $pegawai;
        $namaBulan = $this->getDaftarBulan()[$bulan] ?? $bulan;
        $filename = "CKP_T_dan_R_{$pegawai->username}_{$namaBulan}_{$tahun}.xls";

        $approvalDoc = CkpApproval::where('user_id', $pegawai->id)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->where('status', 'disetujui')
            ->latest()
            ->first();
        $verificationUrl = $approvalDoc && $approvalDoc->verification_token
            ? route('ckp.verify', $approvalDoc->verification_token)
            : null;
        $qrImageUrl = $verificationUrl
            ? 'https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=' . urlencode($verificationUrl)
            : null;

        return response()
            ->view('ckp.export_excel_gabungan', compact('kinerja', 'pegawai', 'kepala', 'tahun', 'bulan', 'namaBulan', 'approvalDoc', 'verificationUrl', 'qrImageUrl'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function show($id, Request $request)
    {
        return $this->ckp_user_detail($id, $request);
    }
}
