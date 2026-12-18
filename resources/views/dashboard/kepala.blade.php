@extends('layouts.app')

@section('title', 'Dashboard Kepala BPS')
@section('page_title', 'Dashboard Pimpinan — Kepala BPS Manggarai')

@section('content')
<div class="space-y-6">

    @if(($pendingCkpApprovals ?? 0) > 0 || ($pendingTambahanCount ?? 0) > 0)
    <!-- Perlu tindakan pimpinan -->
    <div class="sk-action">
        <p>
            <strong>Perlu tindakan Anda:</strong>
            @if(($pendingCkpApprovals ?? 0) > 0) {{ $pendingCkpApprovals }} CKP menunggu persetujuan @endif
            @if(($pendingCkpApprovals ?? 0) > 0 && ($pendingTambahanCount ?? 0) > 0) &middot; @endif
            @if(($pendingTambahanCount ?? 0) > 0) {{ $pendingTambahanCount }} pekerjaan tambahan belum dinilai @endif
        </p>
        <a href="{{ ($pendingCkpApprovals ?? 0) > 0 ? route('ckp.approval.index') : route('ckp.nilai', ['jenis_pekerjaan' => 'tambahan']) }}">Tindak lanjuti</a>
    </div>
    @endif

    @include('dashboard.partials.kipapp-hero', ['cards' => [
        ['value' => $pendingCkpApprovals ?? 0, 'label' => 'Pengajuan CKP menunggu persetujuan', 'href' => route('ckp.approval.index'), 'tone' => ($pendingCkpApprovals ?? 0) > 0 ? 'amber' : 'green'],
        ['value' => $pendingTambahanCount ?? 0, 'label' => 'Pekerjaan tambahan belum dinilai', 'href' => route('ckp.nilai', ['jenis_pekerjaan' => 'tambahan']), 'tone' => ($pendingTambahanCount ?? 0) > 0 ? 'amber' : 'green'],
        ['value' => $pekerjaanBerjalan ?? 0, 'label' => 'Pekerjaan sedang berjalan', 'href' => route('alokasi.tim'), 'tone' => 'green'],
        ['value' => $pekerjaanSelesai ?? 0, 'label' => 'Pekerjaan telah selesai', 'href' => route('alokasi.pegawai'), 'tone' => 'green'],
        ['value' => '+', 'label' => 'Alokasikan pekerjaan baru', 'href' => route('alokasi.tim'), 'tone' => 'green'],
    ]])

    <!-- Komparasi antar tim: tabel ringkas -->
    @if(isset($rekapTim) && count($rekapTim) > 0)
    <div class="sk-panel">
        <div class="sk-panel-head">
            <h3 class="sk-panel-title">Perbandingan Kinerja Antar Tim</h3>
            <span class="text-xs text-slate-500">Periode {{ $daftarBulan[$currentMonth] }} {{ $currentYear }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="text-left">
                <thead><tr><th>Tim</th><th>Ketua</th><th class="text-center">Skor Kinerja</th><th class="text-center">Rata-rata CKP</th></tr></thead>
                <tbody>
                    @foreach($rekapTim as $rt)
                        <tr>
                            <td class="font-semibold">{{ $rt['tim']->singkatan ?? $rt['tim']->nama_tim }}</td>
                            <td>{{ $rt['tim']->ketua ? $rt['tim']->ketua->name : '-' }}</td>
                            <td class="text-center">{{ $rt['skor_kinerja'] }}%</td>
                            <td class="text-center font-semibold">{{ $rt['avg_ckp'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Filter Periode -->
    <div class="flex justify-end">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2 bg-white border border-slate-200/80 rounded-xl p-2 shadow-xs">
            <select name="bulan" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-50 text-slate-800 border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue cursor-pointer">
                @foreach($daftarBulan as $blnNum => $blnName)
                    <option value="{{ $blnNum }}" {{ $currentMonth == $blnNum ? 'selected' : '' }}>{{ $blnName }}</option>
                @endforeach
            </select>
            <select name="tahun" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-50 text-slate-800 border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue cursor-pointer">
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" {{ $currentYear == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Global Stats & Calendar (All Roles) -->
    @include('dashboard.partials.global-stats')

    <!-- Peringkat & Ringkasan Kinerja Seluruh Pegawai Table -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden saas-card">
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-base font-black text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-ranking-star text-amber-500"></i>
                    <span>Peringkat &amp; Ringkasan Kinerja Pegawai</span>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Evaluasi skor kinerja dan penilaian capaian CKP seluruh pegawai BPS Kabupaten Manggarai</p>
            </div>
            <a href="{{ route('alokasi.pegawai', ['tahun' => $currentYear, 'bulan' => $currentMonth]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                <span>Rincian Kegiatan Pegawai</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table data-simakin-table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
                <thead class="bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-700 text-[11px] font-extrabold uppercase text-slate-500 dark:text-slate-400 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 text-center w-16">Peringkat</th>
                        <th class="py-3.5 px-4">Nama Pegawai</th>
                        <th class="py-3.5 px-4">Tim Kerja</th>
                        <th class="py-3.5 px-4 text-center">Beban Kerja</th>
                        <th class="py-3.5 px-4 text-center">Skor Kinerja</th>
                        <th class="py-3.5 px-4 text-center">Nilai CKP</th>
                        <th class="py-3.5 px-4 text-center">Tindakan Evaluasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($rekapPegawai as $idx => $r)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition">
                            <td class="py-3.5 px-4 text-center">
                                @if($idx === 0)
                                    <span class="w-6 h-6 rounded-full bg-amber-400 text-slate-950 font-black inline-flex items-center justify-center text-xs shadow-xs ring-2 ring-amber-200">1</span>
                                @elseif($idx === 1)
                                    <span class="w-6 h-6 rounded-full bg-slate-300 dark:bg-slate-600 text-slate-900 dark:text-white font-black inline-flex items-center justify-center text-xs shadow-xs">2</span>
                                @elseif($idx === 2)
                                    <span class="w-6 h-6 rounded-full bg-amber-700 text-white font-black inline-flex items-center justify-center text-xs shadow-xs">3</span>
                                @else
                                    <span class="font-mono text-slate-400 font-bold">{{ $idx + 1 }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $r['pegawai']->avatar_url }}" alt="{{ $r['pegawai']->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 dark:text-white truncate">{{ $r['pegawai']->name }}</p>
                                        <p class="text-[10px] text-slate-400 truncate">{{ $r['pegawai']->jabatan ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $r['pegawai']->tim ? $r['pegawai']->tim->nama_tim : 'Lintas Tim' }}</span>
                                @if($r['pegawai']->is_ketua_tim)
                                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-extrabold bg-blue-50 text-bps-blue border border-blue-200 dark:bg-blue-900/40 dark:text-blue-300">Ketua Tim</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-700 dark:text-slate-300">
                                {{ $r['total_estimasi_jam'] }} Jam
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-xl text-xs font-black
                                    @if($r['skor_kinerja'] >= 100) bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300
                                    @elseif($r['skor_kinerja'] >= 80) bg-blue-50 text-bps-blue border border-blue-200 dark:bg-blue-900/40 dark:text-blue-300
                                    @else bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                    {{ $r['skor_kinerja'] }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-black text-slate-900 dark:text-white">
                                {{ $r['nilai_ckp'] }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($r['pegawai']->isKetuaTim() || $r['jumlah_tambahan'] > 0)
                                    <a href="{{ route('ckp.nilai', ['tahun' => $currentYear, 'bulan' => $currentMonth, 'user_id' => $r['pegawai']->id]) }}" class="px-3 py-1.5 rounded-xl bg-bps-blue hover:bg-bps-dark text-white font-bold text-xs transition inline-flex items-center gap-1.5 shadow-2xs cursor-pointer">
                                        <i class="fa-solid fa-stamp text-[10px]"></i>
                                        <span>Beri Nilai</span>
                                    </a>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">Dinilai Ketua Tim</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-xs">
                                <i class="fa-solid fa-inbox text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada data kinerja yang tercatat pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection