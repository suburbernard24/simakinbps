<?php

namespace App\Http\Controllers;

use App\Models\HariKerjaAktif;
use App\Models\Team;
use App\Models\TeamMembership;
use App\Models\User;
use App\Services\KinerjaService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KinerjaController extends Controller
{
    /**
     * M. GRAFIK PERBANDINGAN SKOR KINERJA ANTAR PEGAWAI
     */
    public function grafik(Request $request)
    {
        $currentYear = (int) $request->input('tahun', Carbon::now()->year);
        $bulanInput  = $request->input('bulan', Carbon::now()->month);
        $currentMonth = ($bulanInput === '' || $bulanInput === null || $bulanInput === 'all') ? null : (int) $bulanInput;
        $timId = $request->filled('tim_id') ? (int) $request->tim_id : null;
        $jenisPekerjaan = $request->filled('jenis_pekerjaan') ? $request->jenis_pekerjaan : null;
        $pegawaiId = $request->filled('pegawai_id') ? (int) $request->pegawai_id : null;

        $daftarTim = Team::forYear($currentYear)->where('is_active', true)->orderBy('nama_tim')->get();
        if ($daftarTim->isEmpty()) {
            $daftarTim = Team::where('is_active', true)->orderBy('nama_tim')->get();
        }

        if ($timId && !$daftarTim->pluck('id')->contains($timId)) {
            $timId = null;
        }

        // Ambil data perbandingan seluruh pegawai
        $rekapPegawai = KinerjaService::rekapKinerjaSemuaPegawai($currentYear, $currentMonth ?? 'all', $timId, $jenisPekerjaan);

        if ($pegawaiId) {
            $rekapPegawai = array_filter($rekapPegawai, function ($data) use ($pegawaiId) {
                return $data['pegawai']->id === $pegawaiId;
            });
        }

        // Ambil perbandingan antar tim (untuk visualisasi pelengkap)
        $rekapTim = KinerjaService::rekapKinerjaTim($currentYear, $currentMonth ?? 'all');

        $pegawaiQuery = User::where('is_active', true)->whereNotIn('role', ['admin', 'kepala_bps']);
        if ($timId) {
            $memberUserIds = TeamMembership::where('team_id', $timId)->where('tahun', $currentYear)->pluck('user_id')->toArray();
            if (!empty($memberUserIds)) {
                $pegawaiQuery->whereIn('id', $memberUserIds);
            } else {
                $pegawaiQuery->where('tim_id', $timId);
            }
        }
        $daftarPegawai = $pegawaiQuery->orderBy('name')->get();
        $calcMonth = $currentMonth ?? Carbon::now()->month;
        $hariKerja = HariKerjaAktif::getHariKerja($currentYear, $calcMonth);
        $jamKerjaAktif = HariKerjaAktif::getJamKerjaAktif($currentYear, $calcMonth);

        // Siapkan data JSON untuk Chart.js
        $chartLabels = [];
        $chartScores = [];
        $chartHours  = [];
        $chartCkps   = [];
        $backgroundColors = [];

        foreach ($rekapPegawai as $data) {
            $chartLabels[] = $data['pegawai']->name;
            $chartScores[] = $data['skor_kinerja'];
            $chartHours[]  = $data['total_estimasi_jam'];
            $chartCkps[]   = $data['nilai_ckp'];
            
            // Berikan warna variatif berdasarkan range skor
            if ($data['skor_kinerja'] >= 100) {
                $backgroundColors[] = '#10B981'; // Green (Optimal)
            } elseif ($data['skor_kinerja'] >= 80) {
                $backgroundColors[] = '#1565C0'; // BPS Blue (Baik)
            } elseif ($data['skor_kinerja'] >= 50) {
                $backgroundColors[] = '#F59E0B'; // Amber (Cukup)
            } else {
                $backgroundColors[] = '#EF4444'; // Red (Kurang)
            }
        }

        $daftarTahun = $this->getDaftarTahun();
        $daftarBulan = $this->getDaftarBulan();

        return view('kinerja.grafik', compact(
            'rekapPegawai',
            'rekapTim',
            'daftarTim',
            'daftarPegawai',
            'currentYear',
            'currentMonth',
            'timId',
            'jenisPekerjaan',
            'pegawaiId',
            'hariKerja',
            'jamKerjaAktif',
            'chartLabels',
            'chartScores',
            'chartHours',
            'chartCkps',
            'backgroundColors',
            'daftarTahun',
            'daftarBulan'
        ));
    }
}
