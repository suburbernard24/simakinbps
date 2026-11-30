@extends('layouts.app')

@section('title', 'Hari Kerja Aktif & Kalender')
@section('page_title', 'Hari Kerja Aktif & Kalender')

@section('content')
<div class="space-y-5" x-data="hariKerjaKalenderApp()" x-cloak>

    {{-- ==================== TOP BAR: FILTER BULAN & TAHUN ==================== --}}
    <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-2xl bg-bps-faint text-bps-blue flex items-center justify-center shrink-0">
                <i class="fa-solid fa-calendar-days text-base"></i>
            </div>
            <div>
                <h2 class="text-base font-black text-slate-900">Pengaturan Hari Kerja Aktif Berbasis Kalender</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Atur tanggal libur nasional, cuti bersama, maupun hari kerja khusus (seperti pengurangan jam kerja saat Ramadhan).
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.hari_kerja.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="bulan" onchange="this.form.submit()"
                    class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none text-slate-700">
                @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan === $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <a href="{{ route('admin.hari_kerja.index', ['tahun' => $bulan === 1 ? $tahun - 1 : $tahun, 'bulan' => $bulan === 1 ? 12 : $bulan - 1]) }}"
               class="w-8 h-8 flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition"
               title="Bulan sebelumnya">
                <i class="fa-solid fa-chevron-left text-[11px]"></i>
            </a>

            <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2050"
                   class="w-20 text-xs font-black text-center px-2 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50"
                   onchange="this.form.submit()">

            <a href="{{ route('admin.hari_kerja.index', ['tahun' => $bulan === 12 ? $tahun + 1 : $tahun, 'bulan' => $bulan === 12 ? 1 : $bulan + 1]) }}"
               class="w-8 h-8 flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 transition"
               title="Bulan berikutnya">
                <i class="fa-solid fa-chevron-right text-[11px]"></i>
            </a>

            <button type="submit"
                    class="px-3.5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold hover:bg-bps-dark transition shadow-sm">
                Tampilkan
            </button>
        </form>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-700 text-xs font-semibold">
        <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs font-semibold">
        <i class="fa-solid fa-circle-xmark text-rose-500 text-sm"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- ==================== 5 KARTU RINGKASAN BULAN TERPILIH ==================== --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Hari</p>
            <p class="text-xl font-black text-slate-800 mt-0.5">{{ $statistikBulan['total_hari_bulan'] }} <span class="text-xs font-semibold text-slate-400">Hari</span></p>
            <p class="text-[10px] text-slate-400">{{ $bulanList[$bulan] }} {{ $tahun }}</p>
        </div>

        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Kerja Reguler</p>
            <p class="text-xl font-black text-slate-800 mt-0.5">{{ $statistikBulan['hari_kerja_reguler'] }} <span class="text-xs font-semibold text-slate-400">Hari</span></p>
            <p class="text-[10px] text-slate-400">Senin – Jumat</p>
        </div>

        <div class="p-3.5 rounded-2xl bg-rose-50/60 border border-rose-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-rose-500">Total Hari Libur</p>
            <p class="text-xl font-black text-rose-700 mt-0.5">{{ $statistikBulan['total_hari_libur'] }} <span class="text-xs font-semibold text-rose-500">Hari</span></p>
            <p class="text-[10px] text-rose-500">{{ $statistikBulan['total_hari_libur_khusus'] }} libur di hari kerja</p>
        </div>

        <div class="p-3.5 rounded-2xl bg-blue-50/60 border border-blue-200/80 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Kerja Khusus</p>
            <p class="text-xl font-black text-blue-700 mt-0.5">{{ $statistikBulan['total_hari_kerja_khusus'] }} <span class="text-xs font-semibold text-blue-500">Hari</span></p>
            <p class="text-[10px] text-blue-500">Jam khusus / Ramadhan</p>
        </div>

        <div class="col-span-2 sm:col-span-1 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-300 shadow-xs">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Hari Kerja Aktif</p>
            <p class="text-xl font-black text-emerald-700 mt-0.5">{{ $statistikBulan['total_hari_kerja_aktif'] }} <span class="text-xs font-semibold text-emerald-600">Hari</span></p>
            <p class="text-[10px] font-bold text-emerald-700">
                Total {{ $statistikBulan['total_jam_kerja_aktif'] }} Jam ({{ $statistikBulan['jam_efektif_per_hari'] }}j/hr)
            </p>
        </div>
    </div>

    {{-- ==================== GRID UTAMA: KIRI (KALENDER COMPACT) + KANAN (DAFTAR KHUSUS) ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- KIRI: KALENDER UKURAN BIASA / COMPACT --}}
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">

            {{-- Header Kalender --}}
            <div class="px-4 py-3.5 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-black text-slate-800">{{ $bulanList[$bulan] }} {{ $tahun }}</h3>
                    <p class="text-[10px] text-slate-500">Klik tanggal untuk atur status &amp; jam kerja</p>
                </div>
                <button type="button" @click="toggleBulkMode()"
                        :class="bulkMode ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-slate-700 border-slate-200 hover:border-bps-blue'"
                        class="px-2.5 py-1.5 rounded-xl border text-[11px] font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0">
                    <i class="fa-solid fa-check-double text-[10px]"></i>
                    <span x-text="bulkMode ? 'Batal' : 'Pilih Banyak'"></span>
                </button>
            </div>

            {{-- Bulk Action Bar (Compact) --}}
            <div x-show="bulkMode" x-transition class="p-3 bg-amber-50 border-b border-amber-200 space-y-2">
                <p class="text-[11px] font-bold text-amber-900">
                    <i class="fa-solid fa-hand-pointer mr-1 text-amber-600"></i>
                    <span x-text="selectedDates.length"></span> tanggal dipilih
                </p>
                <form method="POST" action="{{ route('admin.hari_kerja.bulk.store') }}" class="space-y-2">
                    @csrf
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <template x-for="dt in selectedDates" :key="dt">
                        <input type="hidden" name="tanggals[]" :value="dt">
                    </template>

                    <div class="grid grid-cols-2 gap-1.5">
                        <select name="status_hari" x-model="bulkStatus" required
                                class="text-[11px] font-bold px-2.5 py-1.5 rounded-lg border border-amber-300 bg-white outline-none">
                            <option value="libur">Hari Libur</option>
                            <option value="kerja_khusus">Kerja Khusus</option>
                            <option value="kerja">Kerja Aktif</option>
                        </select>

                        <select name="jenis_libur" x-model="bulkJenis"
                                class="text-[11px] font-semibold px-2.5 py-1.5 rounded-lg border border-amber-300 bg-white outline-none">
                            <option value="">-- Jenis --</option>
                            <option value="libur_nasional">Libur Nasional</option>
                            <option value="cuti_bersama">Cuti Bersama</option>
                            <option value="libur_khusus">Libur Khusus</option>
                            <option value="kerja_khusus">Kerja Khusus</option>
                        </select>
                    </div>

                    <div x-show="bulkStatus !== 'libur'" class="flex items-center gap-2">
                        <label class="text-[10px] font-bold text-amber-900 shrink-0">Jam Kerja/Hari:</label>
                        <input type="number" step="0.25" min="0.5" max="24" name="jam_kerja" x-model="bulkJamKerja"
                               placeholder="{{ $jamPerHari }}"
                               class="w-24 text-[11px] font-bold px-2.5 py-1 rounded-lg border border-amber-300 bg-white outline-none">
                        <span class="text-[10px] text-amber-800">jam</span>
                    </div>

                    <div class="flex gap-1.5">
                        <input type="text" name="keterangan" x-model="bulkKeterangan"
                               placeholder="Keterangan (misal: Jam Ramadhan)"
                               class="flex-1 text-[11px] px-2.5 py-1.5 rounded-lg border border-amber-300 bg-white outline-none">
                        <button type="submit" :disabled="selectedDates.length === 0"
                                :class="selectedDates.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-bps-dark'"
                                class="px-3 py-1.5 rounded-lg bg-bps-blue text-white text-[11px] font-bold transition cursor-pointer shrink-0">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Grid Kalender Compact (Senin - Minggu) --}}
            <div class="p-3.5">
                <div class="grid grid-cols-7 gap-1.5 mb-1.5 text-center">
                    @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $idx => $hariNama)
                        <div class="py-1 text-[10px] font-extrabold uppercase tracking-wider rounded-lg
                                    {{ $idx >= 5 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }}">
                            {{ $hariNama }}
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 gap-1.5">
                    @php
                        $firstDayIso = $statistikBulan['days'][0]['day_of_week'] ?? 1;
                    @endphp

                    @for($pad = 1; $pad < $firstDayIso; $pad++)
                        <div class="h-11 rounded-xl bg-slate-50/50 border border-dashed border-slate-200/60"></div>
                    @endfor

                    @foreach($statistikBulan['days'] as $day)
                        @php
                            $cellStyle = match($day['status_hari']) {
                                'libur'        => 'bg-rose-50 border-rose-200 hover:border-rose-400 text-rose-800',
                                'kerja_khusus' => 'bg-blue-50 border-blue-300 hover:border-blue-500 text-blue-900',
                                default        => 'bg-emerald-50/80 border-emerald-200 hover:border-emerald-400 text-emerald-900',
                            };
                            $dotStyle = match($day['status_hari']) {
                                'libur'        => 'bg-rose-500',
                                'kerja_khusus' => 'bg-blue-600',
                                default        => 'bg-emerald-500',
                            };
                            $isToday = $day['tanggal'] === \Carbon\Carbon::today()->toDateString();
                        @endphp
                        <button type="button"
                                @click="handleDayClick('{{ $day['tanggal'] }}')"
                                title="{{ $day['hari'] }} {{ $bulanList[$bulan] }} — {{ $day['status_hari'] === 'libur' ? 'Libur' : ($day['status_hari'] === 'kerja_khusus' ? 'Kerja Khusus (' . $day['jam_kerja'] . ' jam)' : 'Kerja Aktif (' . $day['jam_kerja'] . ' jam)') }}{{ $day['keterangan'] ? ': ' . $day['keterangan'] : '' }}"
                                :class="isSelected('{{ $day['tanggal'] }}') ? 'ring-2 ring-amber-500 border-amber-500 bg-amber-50' : ''"
                                class="relative h-11 px-1.5 py-1 rounded-xl border flex flex-col items-center justify-center transition-all cursor-pointer {{ $cellStyle }} {{ $isToday ? 'ring-2 ring-bps-blue' : '' }}">

                            <span class="text-xs font-black leading-none {{ $isToday ? 'text-bps-blue underline' : '' }}">
                                {{ $day['hari'] }}
                            </span>

                            @if($day['status_hari'] === 'kerja_khusus')
                                <span class="text-[8px] font-extrabold text-blue-700 leading-none mt-1">{{ $day['jam_kerja'] }}j</span>
                            @elseif($day['is_override'])
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }} mt-1"></span>
                            @endif

                            <span x-show="bulkMode && isSelected('{{ $day['tanggal'] }}')"
                                  class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-amber-500 text-white text-[8px] flex items-center justify-center">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </button>
                    @endforeach
                </div>

                {{-- Legenda Ringkas --}}
                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[10px] font-semibold">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-1 text-emerald-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Kerja Aktif
                        </span>
                        <span class="inline-flex items-center gap-1 text-rose-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span> Libur
                        </span>
                        <span class="inline-flex items-center gap-1 text-blue-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span> Kerja Khusus (Jam ≠ {{ $jamPerHari }}j)
                        </span>
                    </div>
                </div>
            </div>

            {{-- Toolbar Aksi Bawah Kalender --}}
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
                <button type="button" @click="modalJam = true"
                        class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:border-bps-blue text-slate-700 text-[11px] font-bold transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-clock text-bps-blue text-[10px]"></i>
                    <span>Jam/Hari: {{ $statistikBulan['jam_efektif_per_hari'] }}j @if($statistikBulan['jam_efektif_per_hari'] != $jamPerHari)<span class="text-slate-400 font-normal">(Standar {{ $jamPerHari }}j)</span>@endif</span>
                </button>

                <div class="flex items-center gap-1.5">
                    <button type="button" @click="modalImport = true"
                            class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-600 hover:text-white text-emerald-700 text-[11px] font-bold transition flex items-center gap-1 cursor-pointer">
                        <i class="fa-solid fa-file-excel text-[10px]"></i> Import
                    </button>
                    <button type="button" @click="modalReset = true"
                            class="px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-600 hover:text-white text-rose-600 text-[11px] font-bold transition flex items-center gap-1 cursor-pointer">
                        <i class="fa-solid fa-rotate-left text-[10px]"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        {{-- KANAN: DAFTAR TANGGAL KHUSUS BULAN INI --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-800">Pengaturan Tanggal Khusus — {{ $bulanList[$bulan] }} {{ $tahun }}</h3>
                    <p class="text-[11px] text-slate-500">Daftar tanggal libur nasional, cuti bersama, dan hari kerja dengan jam khusus (misal Ramadhan).</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-bps-faint text-bps-blue text-[11px] font-extrabold shrink-0">
                    {{ $overridesBulan->count() }} Tanggal
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] uppercase font-extrabold text-slate-500 tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Status &amp; Jam</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($overridesBulan as $ov)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800">{{ $ov->tanggal->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ $ov->tanggal->translatedFormat('l') }}</p>
                            </td>
                            <td class="py-3 px-4">
                                @if($ov->status_hari === 'libur')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Hari Libur</span>
                                @elseif($ov->status_hari === 'kerja_khusus')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">
                                        Kerja Khusus ({{ $ov->jam_kerja ?? $jamPerHari }} Jam)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                        Kerja Aktif ({{ $ov->jam_kerja ?? $jamPerHari }} Jam)
                                    </span>
                                @endif
                                @if($ov->jenis_libur)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $ov->jenis_label }}</p>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[11px] text-slate-700 font-medium">{{ $ov->keterangan ?: '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="handleDayClick('{{ $ov->tanggal->toDateString() }}')"
                                            class="w-7 h-7 rounded-lg bg-bps-faint hover:bg-bps-blue text-bps-blue hover:text-white flex items-center justify-center transition cursor-pointer" title="Edit">
                                        <i class="fa-solid fa-pen text-[10px]"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.hari_kerja.tanggal.destroy', $ov->id) }}"
                                          onsubmit="return confirm('Kembalikan tanggal {{ $ov->tanggal->translatedFormat('d M Y') }} ke pengaturan default kalender?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white flex items-center justify-center transition cursor-pointer" title="Reset ke Default">
                                            <i class="fa-solid fa-rotate-left text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 text-xs">
                                <i class="fa-regular fa-calendar-check text-2xl mb-1.5 block text-slate-300"></i>
                                Belum ada pengaturan khusus di bulan {{ $bulanList[$bulan] }} {{ $tahun }}.<br>
                                Klik salah satu tanggal pada kalender di sebelah kiri untuk mengatur libur atau jam kerja khusus.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ==================== REKAP 12 BULAN TAHUN INI ==================== --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-800">Rekapitulasi Hari Kerja Aktif Tahun {{ $tahun }}</h3>
                <p class="text-[11px] text-slate-500">Klik tombol "Buka Kalender" pada bulan tertentu untuk mengatur hari libur &amp; jam kerja khusus.</p>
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
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-bps-blue text-white text-[9px] font-extrabold">Dibuka</span>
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
                        <td class="py-3 px-4 text-center font-semibold">
                            <span>{{ $item['jam_per_hari'] }} Jam</span>
                            @if($item['jam_per_hari'] != $item['jam_standar'])
                                <span class="block text-[9px] text-blue-600 font-bold">(Standar {{ $item['jam_standar'] }}j)</span>
                            @endif
                        </td>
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
        <div @click.outside="modalTanggal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Pengaturan Tanggal</h3>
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

                <div x-show="selectedDay.status_hari !== 'libur'" class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200">
                    <label class="block text-xs font-bold text-blue-900 mb-1">Jam Kerja pada Tanggal Ini (Jam)</label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.25" min="0.5" max="24" name="jam_kerja" x-model="selectedDay.jam_kerja"
                               placeholder="{{ $jamPerHari }}"
                               class="w-32 text-xs font-bold px-3 py-2 rounded-xl border border-blue-300 bg-white focus:ring-2 focus:ring-bps-blue outline-none">
                        <span class="text-xs text-blue-800 font-semibold">Jam (Standar: {{ $jamPerHari }} jam)</span>
                    </div>
                    <p class="text-[10px] text-blue-700 mt-1">Misal saat Ramadhan jam kerja berkurang menjadi <strong>6.5</strong> atau <strong>7.0</strong> jam.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis (Opsional)</label>
                    <select name="jenis_libur" x-model="selectedDay.jenis_libur"
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="libur_nasional">Libur Nasional</option>
                        <option value="cuti_bersama">Cuti Bersama</option>
                        <option value="libur_khusus">Libur Khusus</option>
                        <option value="kerja_khusus">Kerja Khusus</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan / Alasan</label>
                    <input type="text" name="keterangan" x-model="selectedDay.keterangan"
                           placeholder="Contoh: Jam Kerja Ramadhan / Hari Kemerdekaan RI"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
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
                    <h3 class="text-base font-extrabold text-slate-900">Jam Kerja Standar per Hari</h3>
                    <p class="text-xs text-slate-500">{{ $bulanList[$bulan] }} {{ $tahun }}</p>
                </div>
                <button type="button" @click="modalJam = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('admin.hari_kerja.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Kerja Standar / Hari <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.25" min="1" max="24" name="jam_kerja_per_hari" value="{{ $jamPerHari }}" required
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    <p class="text-[10px] text-slate-400 mt-1">Standar BPS reguler: 7.50 jam / hari. Tanggal dengan status Kerja Khusus memakai jam masing-masing.</p>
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
                    <h3 class="text-base font-extrabold text-slate-900">Import Kalender (Excel)</h3>
                    <p class="text-xs text-slate-500">Unggah daftar hari libur atau tanggal kerja khusus</p>
                </div>
                <button type="button" @click="modalImport = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                <div class="text-xs text-slate-600">
                    <p class="font-bold text-slate-800">1. Unduh Template Excel</p>
                    <p class="text-[10px] text-slate-500">Kolom: Tanggal, Status, Jam Kerja, Jenis, Keterangan</p>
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
                    Seluruh pengaturan tanggal libur &amp; kerja khusus pada <strong>{{ $bulanList[$bulan] }} {{ $tahun }}</strong> akan dikembalikan ke kalender default.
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
const _jamStandarBulan = {{ $jamPerHari }};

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
        bulkStatus: 'kerja_khusus',
        bulkJamKerja: '6.5',
        bulkJenis: 'kerja_khusus',
        bulkKeterangan: '',
        selectedDay: {
            tanggal: '',
            label: '',
            status_hari: 'kerja',
            jam_kerja: _jamStandarBulan,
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
                jam_kerja: info.is_override ? (info.jam_kerja || _jamStandarBulan) : _jamStandarBulan,
                jenis_libur: info.jenis_libur || '',
                keterangan: (info.is_override ? (info.keterangan || '') : ''),
            };
            this.modalTanggal = true;
        }
    };
}
</script>
@endpush
