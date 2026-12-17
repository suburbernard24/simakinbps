@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator Sistem')

@section('content')
<div class="space-y-6">

    <div class="sk-page-head">
        <div>
            <p class="sk-eyebrow">Administrator Sistem</p>
            <h2 class="sk-greeting">Halo, {{ Auth::user()->name }}</h2>
            <p class="sk-sub">Selamat datang di SIMAKINBPS, sistem manajemen kinerja BPS Kabupaten Manggarai.</p>
        </div>
        <div class="sk-quick">
            <a href="{{ route('admin.pegawai.create') }}"><i class="fa-solid fa-user-plus"></i><span>Tambah Pegawai</span></a>
            <a href="{{ route('admin.hari_kerja.index') }}"><i class="fa-solid fa-business-time"></i><span>Atur Hari Kerja</span></a>
            <a href="{{ route('admin.frontend.index') }}"><i class="fa-solid fa-sliders"></i><span>Frontend Portal</span></a>
        </div>
    </div>

    <!-- Ringkasan sistem -->
    <div class="sk-stats">
        <div class="sk-stat">
            <p class="sk-stat-label">Pegawai aktif</p>
            <p class="sk-stat-value">{{ $totalPegawai }}</p>
            <p class="sk-stat-note"><a class="sk-panel-link" href="{{ route('admin.pegawai.index') }}">Kelola pegawai &rarr;</a></p>
        </div>
        <div class="sk-stat">
            <p class="sk-stat-label">Tim kerja {{ $currentYear }}</p>
            <p class="sk-stat-value">{{ $totalTim }}</p>
            <p class="sk-stat-note"><a class="sk-panel-link" href="{{ route('admin.tim.index', ['tahun' => $currentYear]) }}">Kelola tim kerja &rarr;</a></p>
        </div>
        <div class="sk-stat">
            <p class="sk-stat-label">Hari kerja bulan ini</p>
            <p class="sk-stat-value">{{ $hariKerjaBulanIni ? $hariKerjaBulanIni->jumlah_hari_kerja : 22 }}<small>hari</small></p>
            <p class="sk-stat-note">{{ $hariKerjaBulanIni ? $hariKerjaBulanIni->total_jam : (22 * 7.5) }} jam &middot; {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                &middot; <a class="sk-panel-link" href="{{ route('admin.hari_kerja.index') }}">Kelola</a></p>
        </div>
        <div class="sk-stat is-accent">
            <p class="sk-stat-label">Master e-Surat</p>
            <p class="sk-stat-value">Aktif</p>
            <p class="sk-stat-note">Jenis &middot; Template &middot; Penomoran &middot; <a class="sk-panel-link" href="{{ route('surat.master.jenis_surat.index') }}">Atur</a></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Tim & ketua -->
        <section class="sk-panel">
            <div class="sk-panel-head">
                <div>
                    <h3 class="sk-panel-title">Daftar tim dan ketua</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Struktur tim kerja tahun {{ $currentYear }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <form method="GET" action="{{ route('admin.dashboard') }}">
                        <select name="tahun" onchange="this.form.submit()" class="ui-input" style="height:2rem;padding:0 1.75rem 0 .5rem;font-size:.75rem" aria-label="Tahun">
                            @foreach($availableYears as $th)
                                <option value="{{ $th }}" {{ (int)$currentYear === (int)$th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.tim.index', ['tahun' => $currentYear]) }}" class="sk-panel-link">Lihat semua</a>
                </div>
            </div>
            <ul class="sk-list">
                @forelse($teams as $tim)
                    <li>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $tim->nama_tim }}</p>
                            <p class="text-xs text-slate-500 truncate">Ketua: {{ $tim->ketua ? $tim->ketua->name : 'Belum ditentukan' }}</p>
                        </div>
                        <span class="sk-pill info">{{ $tim->jumlah_anggota }} pegawai</span>
                    </li>
                @empty
                    <li class="justify-center text-xs text-slate-400" style="padding:2rem">Belum ada tim aktif pada tahun {{ $currentYear }}.</li>
                @endforelse
            </ul>
        </section>

        <!-- Pegawai terbaru -->
        <section class="sk-panel">
            <div class="sk-panel-head">
                <div>
                    <h3 class="sk-panel-title">Pegawai terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pengguna yang baru terdaftar</p>
                </div>
                <a href="{{ route('admin.pegawai.index') }}" class="sk-panel-link">Kelola pegawai</a>
            </div>
            <ul class="sk-list">
                @foreach($recentUsers as $usr)
                    <li>
                        <img src="{{ $usr->avatar_url }}" alt="{{ $usr->name }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $usr->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $usr->jabatan ?? '-' }} &middot; {{ $usr->tim ? $usr->tim->singkatan : 'Non-Tim' }}</p>
                        </div>
                        <span class="sk-pill {{ $usr->is_active ? 'ok' : 'bad' }}">{{ $usr->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

    </div>
</div>
@endsection