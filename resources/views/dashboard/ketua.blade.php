@extends('layouts.app')

@section('title', 'Dashboard Ketua Tim')
@section('page_title', 'Dashboard Ketua Tim — ' . ($tim ? $tim->nama_tim : 'Manajemen Tim'))

@section('content')
<div class="space-y-6">

    @include('dashboard.partials.page-head', [
        'eyebrow' => 'Ketua Tim' . ($tim ? ' · ' . $tim->nama_tim : ''),
        'sub' => 'Kelola alokasi pekerjaan tim, pantau realisasi, dan lakukan penilaian kinerja anggota tim.',
        'bulanList' => $daftarBulan, 'tahunList' => $daftarTahun,
    ])

    @include('dashboard.partials.quick-links', ['links' => [
        ['href' => route('alokasi.tim'), 'label' => 'Alokasikan Pekerjaan', 'icon' => 'fa-solid fa-circle-plus', 'desc' => 'Tambahkan dan distribusikan pekerjaan kepada anggota tim.'],
        ['href' => route('ckp.index'), 'label' => 'Isi Realisasi', 'icon' => 'fa-solid fa-clipboard-check', 'desc' => 'Input dan perbarui realisasi pekerjaan.'],
        ['href' => route('ckp.nilai'), 'label' => 'Penilaian Kinerja', 'icon' => 'fa-solid fa-file-circle-check', 'badge' => $pendingPenilaianKetua ?? 0, 'badgeLabel' => 'belum dinilai', 'desc' => 'Lakukan penilaian terhadap pekerjaan utama anggota tim.'],
        ['href' => route('ckp.index'), 'label' => 'Cetak CKP', 'icon' => 'fa-solid fa-print', 'desc' => 'Lihat status persetujuan dan cetak dokumen CKP-T serta CKP-R.'],
    ]])

    <!-- Statistik tim -->
    <section class="space-y-3">
        <div class="flex items-baseline justify-between gap-3 flex-wrap">
            <h3 class="sk-panel-title">Statistik Tim{{ $tim ? ' ' . $tim->nama_tim : '' }}</h3>
            <span class="text-xs text-slate-500">{{ $daftarBulan[$currentMonth] }} {{ $currentYear }} · {{ count($rekapTimPegawai) }} anggota</span>
        </div>
        @include('dashboard.partials.stat-strip', ['items' => [
            ['label' => 'Total Pekerjaan Tim', 'value' => $totalUtama + $totalTambahan, 'note' => 'Utama <strong>'.$totalUtama.'</strong> · Tambahan <strong>'.$totalTambahan.'</strong>'],
            ['label' => 'Berjalan', 'value' => $pekerjaanBerjalan],
            ['label' => 'Selesai', 'value' => $pekerjaanSelesai],
            ['label' => 'Rata-rata Skor Tim', 'value' => $timSkorKinerja.'%'],
            ['label' => 'Rata-rata CKP Tim', 'value' => $timCkp, 'accent' => true],
        ]])
    </section>

    <!-- Capaian pribadi ketua tim -->
    <section class="space-y-3">
        <div class="flex items-baseline justify-between gap-3 flex-wrap">
            <h3 class="sk-panel-title">Capaian Pribadi</h3>
            <a href="{{ route('ckp.index') }}" class="sk-panel-link">Kelola CKP pribadi &rarr;</a>
        </div>
        @include('dashboard.partials.stat-strip', ['items' => [
            ['label' => 'Pekerjaan Saya', 'value' => $kinerja['jumlah_utama'] + $kinerja['jumlah_tambahan'], 'note' => 'Utama '.$kinerja['jumlah_utama'].' · Tambahan '.$kinerja['jumlah_tambahan']],
            ['label' => 'Status Saya', 'value' => $kinerja['selesai'], 'unit' => 'selesai', 'note' => $kinerja['berjalan'].' berjalan'],
            ['label' => 'Skor Kinerja Saya', 'value' => $kinerja['skor_kinerja'].'%'],
            ['label' => 'Nilai CKP Saya', 'value' => $kinerja['nilai_ckp'], 'accent' => true],
        ]])
    </section>

    <!-- Main Layout: Chart & Employee List -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Global Chart (approx 66%) -->
        <div class="lg:col-span-2">
            @include('dashboard.partials.global-chart')
        </div>

        <!-- Right: Daftar Pegawai Tim & Nilai Action (approx 33%) -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex flex-col h-full overflow-hidden saas-card">
            <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-black text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-users text-bps-blue"></i>
                        <span>Anggota dalam Tim</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Pantau dan beri penilaian kualitas CKP</p>
                </div>
                <a href="{{ route('ckp.nilai') }}" class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1.5 rounded-lg border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 transition-colors">
                    Nilai Anggota &rarr;
                </a>
            </div>

            <div class="p-6 flex-1 flex flex-col gap-4 overflow-y-auto">
                @php $count = 0; @endphp
                @forelse($rekapTimPegawai as $p)
                    @if($count < 6)
                        <div class="p-3 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $p['pegawai']->avatar_url }}" alt="{{ $p['pegawai']->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-[130px]">{{ $p['pegawai']->name }}</p>
                                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate max-w-[130px]">{{ $p['pegawai']->jabatan ?? 'Anggota Tim' }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-black {{ $p['skor_kinerja'] >= 100 ? 'text-emerald-600' : ($p['skor_kinerja'] >= 80 ? 'text-bps-blue' : 'text-amber-600') }}">
                                    {{ $p['skor_kinerja'] }}%
                                </span>
                            </div>
                            
                            <!-- Progress Bar Alokasi Pekerjaan -->
                            <div class="flex items-center gap-2.5 pt-1">
                                <div class="flex-1 h-2 bg-slate-200/70 dark:bg-slate-700 rounded-full overflow-hidden">
                                    @php
                                        $selesaiCount = $p['items']->filter(function($i) {
                                            return $i->status === 'selesai'
                                                || $i->status_waktu === 'selesai'
                                                || ($i->target_kuantitas > 0 && $i->realisasi_kuantitas >= $i->target_kuantitas);
                                        })->count();
                                        $totalPekerjaan = $p['total_pekerjaan'];
                                        $progPercent = $totalPekerjaan > 0 ? round(($selesaiCount / $totalPekerjaan) * 100) : 0;
                                        $progPercent = min(100, $progPercent);
                                    @endphp
                                    <div class="h-full bg-bps-blue rounded-full" style="width: {{ $progPercent }}%"></div>
                                </div>
                                <span class="text-[10px] font-bold text-slate-600 dark:text-slate-300 shrink-0 text-right" title="{{ $selesaiCount }} dari {{ $totalPekerjaan }} alokasi pekerjaan selesai">
                                    {{ $selesaiCount }}/{{ $totalPekerjaan }}
                                </span>
                            </div>
                        </div>
                    @endif
                    @php $count++; @endphp
                @empty
                    <div class="text-center text-slate-400 text-xs py-8 flex flex-col items-center justify-center">
                        <i class="fa-solid fa-user-xmark text-2xl mb-2 text-slate-300 dark:text-slate-600"></i>
                        Belum ada pegawai dalam tim ini.
                    </div>
                @endforelse
            </div>
            
            @if(count($rekapTimPegawai) > 6)
            <div class="p-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 text-center hover:bg-slate-100/60 transition-colors">
                <a href="{{ route('ckp.nilai') }}" class="text-xs font-bold text-bps-blue dark:text-blue-400 flex items-center justify-center gap-1.5">
                    Lihat &amp; Nilai Semua ({{ count($rekapTimPegawai) }}) <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Calendar Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @include('dashboard.partials.global-calendar')
    </div>

</div>
@endsection