@extends('layouts.app')

@section('title', 'Hari Kerja Aktif & Kalender')
@section('page_title', 'Hari Kerja Aktif & Kalender')

@section('content')
<div class="space-y-6" x-data="hariKerjaKalenderApp()" x-cloak>

    {{-- ==================== TOP BAR: FILTER BULAN & TAHUN ==================== --}}
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-bps-faint text-bps-blue flex items-center justify-center shrink-0">
                <i class="fa-solid fa-calendar-days text-lg"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-slate-900">Pengaturan Hari Kerja Aktif Berbasis Kalender</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Atur hari kerja aktif, hari libur nasional, cuti bersama, dan hari kerja khusus per tanggal kalender. Perhitungan kinerja pegawai otomatis mengikuti kalender ini.
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.hari_kerja.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="bulan" onchange="this.form.submit()"
                    class="text-xs font-bold px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none text-slate-700">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan === $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <a href="{{ route('admin.hari_kerja.index', ['tahun' => $bulan === 1 ? $tahun - 1 : $tahun, 'bulan' => $bulan === 1 ? 12 : $bulan - 1]) }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition"
               title="Bulan sebelumnya">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </a>

            <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2050"
                   class="w-20 text-xs font-black text-center px-2.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50"
                   onchange="this.form.submit()">

            <a href="{{ route('admin.hari_kerja.index', ['tahun' => $bulan === 12 ? $tahun + 1 : $tahun, 'bulan' => $bulan === 12 ? 1 : $bulan + 1]) }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition"
               title="Bulan berikutnya">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </a>

            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-bps-blue text-white text-xs font-bold hover:bg-bps-dark transition shadow-sm">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-xs font-semibold">
        <i class="fa-solid fa-circle-check text-emerald-500 text-base"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs font-semibold">
        <i class="fa-solid fa-circle-xmark text-rose-500 text-base"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- ==================== 5 KARTU RINGKASAN BULAN TERPILIH ==================== --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Hari Bulan Ini</p>
            <p class="text-2xl font-black text-slate-800 mt-1">{{ $statistikBulan['total_hari_bulan'] }} <span class="text-xs font-semibold text-slate-400">Hari</span></p>
            <p class="text-[10px] text-slate-400 mt-0.5">{{ $bulanList[$bulan] }} {{ $tahun }}</p>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Hari Kerja Reguler</p>
            <p class="text-2xl font-black text-slate-800 mt-1">{{ $statistikBulan['hari_kerja_reguler'] }} <span class="text-xs font-semibold text-slate-400">Hari</span></p>
            <p class="text-[10px] text-slate-400 mt-0.5">Senin – Jumat</p>
        </div>

        <div class="p-4 rounded-2xl bg-rose-50/60 border border-rose-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-rose-500">Total Hari Libur</p>
            <p class="text-2xl font-black text-rose-700 mt-1">{{ $statistikBulan['total_hari_libur'] }} <span class="text-xs font-semibold text-rose-500">Hari</span></p>
            <p class="text-[10px] text-rose-500 mt-0.5">Termasuk {{ $statistikBulan['total_hari_libur_khusus'] }} libur di hari kerja</p>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Hari Kerja Khusus</p>
            <p class="text-2xl font-black text-blue-700 mt-1">{{ $statistikBulan['total_hari_kerja_khusus'] }} <span class="text-xs font-semibold text-blue-500">Hari</span></p>
            <p class="text-[10px] text-blue-500 mt-0.5">Tambahan / kebijakan khusus</p>
        </div>

        <div class="col-span-2 sm:col-span-1 p-4 rounded-2xl bg-emerald-50 border border-emerald-300 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Total Hari Kerja Aktif</p>
            <p class="text-2xl font-black text-emerald-700 mt-1">{{ $statistikBulan['total_hari_kerja_aktif'] }} <span class="text-xs font-semibold text-emerald-600">Hari</span></p>
            <p class="text-[10px] font-bold text-emerald-700 mt-0.5">
                = {{ round($statistikBulan['total_hari_kerja_aktif'] * $jamPerHari, 1) }} Jam ({{ $jamPerHari }} jam/hari)
            </p>
        </div>
    </div>

    {{-- ==================== KALENDER INTERAKTIF ==================== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">

        {{-- Toolbar Kalender --}}
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <h3 class="text-sm font-black text-slate-800">
                    Kalender {{ $bulanList[$bulan] }} {{ $tahun }}
                </h3>
                {{-- Legenda Status --}}
                <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 text-emerald-700">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Hari Kerja Aktif
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-rose-700">
                        <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Hari Libur
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-blue-700">
                        <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Hari Kerja Khusus
                    </span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="toggleBulkMode()"
                        :class="bulkMode ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-slate-700 border-slate-200 hover:border-bps-blue'"
                        class="px-3.5 py-2 rounded-xl border text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-check-double text-[11px]"></i>
                    <span x-text="bulkMode ? 'Batal Pilih Banyak' : 'Pilih Beberapa Tanggal'"></span>
                </button>

                <button type="button" @click="modalJam = true"
                        class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:border-bps-blue text-slate-700 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-clock text-bps-blue text-[11px]"></i>
                    <span>Jam/Hari ({{ $jamPerHari }})</span>
                </button>

                <button type="button" @click="modalImport = true"
                        class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-600 hover:text-white text-emerald-700 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-file-excel text-[11px]"></i>
                    <span>Import Excel</span>
                </button>

                <button type="button" @click="modalReset = true"
                        class="px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-600 hover:text-white text-rose-600 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-rotate-left text-[11px]"></i>
                    <span>Reset Default</span>
                </button>
            </div>
        </div>

        {{-- Bulk Selection Action Bar --}}
        <div x-show="bulkMode" x-transition
             class="px-5 py-3.5 bg-amber-50/90 border-b border-amber-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex items-center gap-2 text-xs text-amber-900 font-bold">
                <i class="fa-solid fa-hand-pointer text-amber-600"></i>
                <span>Mode Pilih Banyak: Klik tanggal pada kalender (<span x-text="selectedDates.length"></span> tanggal dipilih)</span>
            </div>

            <form method="POST" action="{{ route('admin.hari_kerja.bulk.store') }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <template x-for="dt in selectedDates" :key="dt">
                    <input type="hidden" name="tanggals[]" :value="dt">
                </template>

                <select name="status_hari" x-model="bulkStatus" required
                        class="text-xs font-bold px-3 py-1.5 rounded-lg border border-amber-300 bg-white outline-none">
                    <option value="libur">Tandai Hari Libur</option>
                    <option value="kerja">Tandai Hari Kerja Aktif</option>
                    <option value="kerja_khusus">Tandai Hari Kerja Khusus</option>
                </select>

                <select name="jenis_libur" x-model="bulkJenis"
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-amber-300 bg-white outline-none">
                    <option value="">-- Jenis (Opsional) --</option>
                    <option value="libur_nasional">Libur Nasional</option>
                    <option value="cuti_bersama">Cuti Bersama</option>
                    <option value="libur_khusus">Libur Khusus</option>
                    <option value="kerja_khusus">Hari Kerja Khusus</option>
                </select>

                <input type="text" name="keterangan" x-model="bulkKeterangan"
                       placeholder="Keterangan (misal: Cuti Bersama)"
                       class="text-xs px-3 py-1.5 rounded-lg border border-amber-300 bg-white outline-none w-52">

                <button type="submit" :disabled="selectedDates.length === 0"
                        :class="selectedDates.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-bps-dark'"
                        class="px-4 py-1.5 rounded-lg bg-bps-blue text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    Simpan (<span x-text="selectedDates.length"></span>)
                </button>
            </form>
        </div>

        {{-- Grid Kalender Senin - Minggu --}}
        <div class="p-4 sm:p-5">
            <div class="grid grid-cols-7 gap-2 mb-2 text-center">
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $idx => $hariNama)
                    <div class="py-2 text-[11px] font-extrabold uppercase tracking-wider rounded-xl
                                {{ $idx >= 5 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }}">
                        <span class="hidden sm:inline">{{ $hariNama }}</span>
                        <span class="sm:hidden">{{ substr($hariNama, 0, 3) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-2">
                @php
                    $firstDayIso = $statistikBulan['days'][0]['day_of_week'] ?? 1;
                @endphp

                {{-- Padding awal bulan --}}
                @for($pad = 1; $pad < $firstDayIso; $pad++)
                    <div class="min-h-[82px] sm:min-h-[96px] rounded-2xl bg-slate-50/50 border border-dashed border-slate-200/60"></div>
                @endfor

                {{-- Tanggal 1..N --}}
                @foreach($statistikBulan['days'] as $day)
                    @php
                        $cardStyle = match($day['status_hari']) {
                            'libur'        => 'bg-rose-50/80 border-rose-200 hover:border-rose-400 text-rose-900',
                            'kerja_khusus' => 'bg-blue-50/90 border-blue-300 hover:border-blue-500 text-blue-900',
                            default        => 'bg-emerald-50/75 border-emerald-200 hover:border-emerald-400 text-emerald-900',
                        };
                        $badgeStyle = match($day['status_hari']) {
                            'libur'        => 'bg-rose-500 text-white',
                            'kerja_khusus' => 'bg-blue-600 text-white',
                            default        => 'bg-emerald-600 text-white',
                        };
                        $badgeText = match($day['status_hari']) {
                            'libur'        => 'Libur',
                            'kerja_khusus' => 'Khusus',
                            default        => 'Kerja',
                        };
                        $isToday = $day['tanggal'] === \Carbon\Carbon::today()->toDateString();
                    @endphp
                    <button type="button"
                            @click="handleDayClick('{{ $day['tanggal'] }}')"
                            :class="isSelected('{{ $day['tanggal'] }}') ? 'ring-3 ring-amber-500 border-amber-500 scale-[0.98]' : ''"
                            class="relative min-h-[82px] sm:min-h-[96px] p-2 sm:p-2.5 rounded-2xl border text-left flex flex-col justify-between transition-all duration-150 cursor-pointer group {{ $cardStyle }} {{ $isToday ? 'ring-2 ring-bps-blue' : '' }}">

                        <div class="flex items-start justify-between gap-1 w-full">
                            <span class="text-sm sm:text-base font-black leading-none {{ $isToday ? 'text-bps-blue underline' : '' }}">
                                {{ $day['hari'] }}
                            </span>

                            <div class="flex items-center gap-1">
                                <span x-show="bulkMode"
                                      class="w-4 h-4 rounded border flex items-center justify-center text-[9px]"
                                      :class="isSelected('{{ $day['tanggal'] }}') ? 'bg-amber-500 border-amber-500 text-white' : 'bg-white border-slate-300'">
                                    <i x-show="isSelected('{{ $day['tanggal'] }}')" class="fa-solid fa-check"></i>
                                </span>

                                <span class="px-1.5 py-0.5 rounded-md text-[9px] font-extrabold uppercase tracking-tight {{ $badgeStyle }}">
                                    {{ $badgeText }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-1.5 w-full">
                            @if($day['is_override'] && $day['keterangan'])
                                <p class="text-[10px] font-bold leading-tight line-clamp-2 opacity-90">{{ $day['keterangan'] }}</p>
                            @elseif($day['is_weekend'] && $day['status_hari'] === 'libur')
                                <p class="text-[9px] font-medium opacity-60 hidden sm:block">Akhir Pekan</p>
                            @elseif($day['is_override'])
                                <p class="text-[9px] font-bold opacity-80">Diatur Admin</p>
                            @else
                                <p class="text-[9px] font-medium opacity-55 hidden sm:block">Reguler</p>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ==================== DAFTAR TANGGAL LIBUR & KERJA KHUSUS BULAN INI ==================== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-800">Daftar Pengaturan Tanggal Khusus — {{ $bulanList[$bulan] }} {{ $tahun }}</h3>
                <p class="text-[11px] text-slate-500">Menampilkan hari libur nasional, cuti bersama, dan hari kerja khusus yang ditetapkan pada bulan ini.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-bps-faint text-bps-blue text-xs font-extrabold">
                {{ $overridesBulan->count() }} Tanggal
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] uppercase font-extrabold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Hari</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($overridesBulan as $ov)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $ov->tanggal->translatedFormat('d F Y') }}</td>
                        <td class="py-3 px-4">{{ $ov->tanggal->translatedFormat('l') }}</td>
                        <td class="py-3 px-4">
                            @if($ov->status_hari === 'libur')
                                <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Hari Libur</span>
                            @elseif($ov->status_hari === 'kerja_khusus')
                                <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">Hari Kerja Khusus</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Hari Kerja Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-[11px]">{{ $ov->jenis_label }}</td>
                        <td class="py-3 px-4 text-[11px] text-slate-700 font-medium">{{ $ov->keterangan ?: '-' }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <button type="button" @click="handleDayClick('{{ $ov->tanggal->toDateString() }}')"
                                        class="w-7 h-7 rounded-lg bg-bps-faint hover:bg-bps-blue text-bps-blue hover:text-white flex items-center justify-center transition cursor-pointer" title="Edit Tanggal">
                                    <i class="fa-solid fa-pen text-[10px]"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.hari_kerja.tanggal.destroy', $ov->id) }}"
                                      onsubmit="return confirm('Kembalikan tanggal {{ $ov->tanggal->translatedFormat('d M Y') }} ke pengaturan default kalender?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white flex items-center justify-center transition cursor-pointer" title="Kembalikan ke Default">
                                        <i class="fa-solid fa-rotate-left text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                            Belum ada tanggal libur nasional / cuti bersama / kerja khusus di bulan {{ $bulanList[$bulan] }} {{ $tahun }}. Klik tanggal pada kalender di atas untuk mengatur.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ==================== REKAP 12 BULAN TAHUN INI ==================== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-800">Rekapitulasi Hari Kerja Aktif Tahun {{ $tahun }}</h3>
                <p class="text-[11px] text-slate-500">Klik tombol "Buka Kalender" pada bulan tertentu untuk mengatur hari libur & kerja khusus.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Bulan</th>
                        <th class="py-3 px-4 text-center">Hari Kerja Aktif</th>
                        <th class="py-3 px-4 text-center">Libur / Kerja Khusus</th>
                        <th class="py-3 px-4 text-center">Jam / Hari</th>
                        <th class="py-3 px-4 text-center">Total Jam Bulanan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($daftarHariKerja as $item)
                    <tr class="hover:bg-slate-50/70 transition {{ $item['bulan_angka'] === $bulan ? 'bg-bps-faint/35' : '' }}">
                        <td class="py-3 px-4 font-mono font-bold text-slate-400">{{ $item['bulan_angka'] }}</td>
                        <td class="py-3 px-4 font-bold text-slate-900">
                            {{ $item['bulan_nama'] }} {{ $tahun }}
                            @if($item['bulan_angka'] === $bulan)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-bps-blue text-white text-[9px] font-extrabold">Sedang Dibuka</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs">
                                {{ $item['hari_kerja'] }} Hari
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center text-[11px]">
                            @if($item['has_kalender'])
                                <span class="text-rose-600 font-bold">{{ $item['libur_khusus'] }} libur</span>
                                <span class="text-slate-300 mx-1">&bull;</span>
                                <span class="text-blue-600 font-bold">{{ $item['kerja_khusus'] }} khusus</span>
                            @else
                                <span class="text-slate-400 italic">Default kalender</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-semibold">{{ $item['jam_per_hari'] }} Jam</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-3 py-1 rounded-xl bg-bps-faint text-bps-blue border border-bps-pale font-extrabold text-xs">
                                {{ $item['total_jam'] }} Jam
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('admin.hari_kerja.index', ['tahun' => $tahun, 'bulan' => $item['bulan_angka']]) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-bps-blue hover:text-white font-bold text-slate-700 text-xs transition">
                                <i class="fa-solid fa-calendar-day text-[10px]"></i> Buka Kalender
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ==================== MODAL: PENGATURAN TANGGAL ==================== --}}
    <div x-show="modalTanggal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalTanggal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Pengaturan Tanggal Kalender</h3>
                    <p class="text-xs text-bps-blue font-bold" x-text="selectedDay.label"></p>
                </div>
                <button type="button" @click="modalTanggal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.hari_kerja.tanggal.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tanggal" :value="selectedDay.tanggal">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Hari <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="status_hari" value="kerja" x-model="selectedDay.status_hari" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-slate-200 text-center text-xs font-bold text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-700 transition">
                                Kerja Aktif
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status_hari" value="libur" x-model="selectedDay.status_hari" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-slate-200 text-center text-xs font-bold text-slate-600 peer-checked:bg-rose-50 peer-checked:border-rose-500 peer-checked:text-rose-700 transition">
                                Hari Libur
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status_hari" value="kerja_khusus" x-model="selectedDay.status_hari" class="peer sr-only">
                            <div class="p-2.5 rounded-xl border border-slate-200 text-center text-xs font-bold text-slate-600 peer-checked:bg-blue-50 peer-checked:border-blue-500 peer-checked:text-blue-700 transition">
                                Kerja Khusus
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Hari (Opsional)</label>
                    <select name="jenis_libur" x-model="selectedDay.jenis_libur"
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="libur_nasional">Libur Nasional</option>
                        <option value="cuti_bersama">Cuti Bersama</option>
                        <option value="libur_khusus">Libur Khusus</option>
                        <option value="kerja_khusus">Hari Kerja Khusus</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan / Alasan</label>
                    <input type="text" name="keterangan" x-model="selectedDay.keterangan"
                           placeholder="Contoh: Hari Kemerdekaan Republik Indonesia"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalTanggal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-bps-blue hover:bg-bps-dark text-white text-xs font-bold shadow-sm cursor-pointer">Simpan Tanggal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL: JAM KERJA / HARI ==================== --}}
    <div x-show="modalJam" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalJam = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Jam Kerja Efektif per Hari</h3>
                    <p class="text-xs text-slate-500">{{ $bulanList[$bulan] }} {{ $tahun }}</p>
                </div>
                <button type="button" @click="modalJam = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('admin.hari_kerja.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Kerja Efektif / Hari <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.25" min="1" max="24" name="jam_kerja_per_hari" value="{{ $jamPerHari }}" required
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    <p class="text-[10px] text-slate-400 mt-1">Standar BPS: 7.50 jam / hari</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Bulan Ini</label>
                    <input type="text" name="keterangan" value="{{ $keteranganBulan }}" placeholder="Opsional"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalJam = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL: IMPORT EXCEL ==================== --}}
    <div x-show="modalImport" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalImport = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Import Hari Libur (Excel)</h3>
                    <p class="text-xs text-slate-500">Unggah daftar hari libur nasional atau cuti bersama</p>
                </div>
                <button type="button" @click="modalImport = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                <div class="text-xs text-slate-600">
                    <p class="font-bold text-slate-800">1. Unduh Template Excel</p>
                    <p class="text-[10px] text-slate-500">Format: Tanggal (YYYY-MM-DD), Status, Jenis, Keterangan</p>
                </div>
                <a href="{{ route('admin.hari_kerja.template') }}"
                   class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shrink-0">
                    <i class="fa-solid fa-download mr-1"></i> Template
                </a>
            </div>

            <form method="POST" action="{{ route('admin.hari_kerja.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">2. Pilih File Excel (.xlsx / .xls)</label>
                    <input type="file" name="file_excel" accept=".xlsx,.xls" required
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-bps-faint file:text-bps-blue border border-slate-200 rounded-xl py-1.5 bg-white">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalImport = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold shadow-sm">Proses Import</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL: KONFIRMASI RESET BULAN ==================== --}}
    <div x-show="modalReset" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalReset = false" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                <i class="fa-solid fa-rotate-left text-xl"></i>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Reset Kalender Bulan Ini?</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Seluruh pengaturan tanggal libur &amp; kerja khusus pada <strong>{{ $bulanList[$bulan] }} {{ $tahun }}</strong> akan dikembalikan ke kalender default (Senin–Jumat kerja, Sabtu–Minggu libur).
                </p>
            </div>
            <div class="flex items-center justify-center gap-3 pt-2">
                <button type="button" @click="modalReset = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                <form method="POST" action="{{ route('admin.hari_kerja.reset') }}">
                    @csrf
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm">Ya, Reset Default</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const _kalenderDaysData = {!! json_encode($statistikBulan['days']) !!};
const _bulanLabel = @json($bulanList[$bulan] . ' ' . $tahun);

function hariKerjaKalenderApp() {
    const dayMap = {};
    _kalenderDaysData.forEach(d => { dayMap[d.tanggal] = d; });

    return {
        modalTanggal: false,
        modalJam: false,
        modalImport: false,
        modalReset: false,
        bulkMode: false,
        selectedDates: [],
        bulkStatus: 'libur',
        bulkJenis: 'libur_nasional',
        bulkKeterangan: '',
        selectedDay: {
            tanggal: '',
            label: '',
            status_hari: 'kerja',
            jenis_libur: '',
            keterangan: '',
        },

        toggleBulkMode() {
            this.bulkMode = !this.bulkMode;
            if (!this.bulkMode) {
                this.selectedDates = [];
            }
        },

        isSelected(dateStr) {
            return this.selectedDates.includes(dateStr);
        },

        handleDayClick(dateStr) {
            if (this.bulkMode) {
                const idx = this.selectedDates.indexOf(dateStr);
                if (idx >= 0) {
                    this.selectedDates.splice(idx, 1);
                } else {
                    this.selectedDates.push(dateStr);
                }
                return;
            }

            const info = dayMap[dateStr];
            if (!info) return;

            this.selectedDay = {
                tanggal: info.tanggal,
                label: info.hari + ' ' + _bulanLabel,
                status_hari: info.status_hari,
                jenis_libur: info.jenis_libur || '',
                keterangan: (info.is_override ? (info.keterangan || '') : ''),
            };
            this.modalTanggal = true;
        }
    };
}
</script>
@endpush
