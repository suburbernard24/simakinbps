@extends('layouts.app')

@section('title', 'Rekapan CKP')
@section('page_title', 'Rekapan CKP')

@section('content')
<div class="space-y-6" x-data="{
    modalDetail: false,
    selectedPegawai: null
}">

    <!-- 1. Card Panduan Formula CKP -->
    <div class="p-5 rounded-3xl bg-gradient-to-r from-blue-50 via-indigo-50 to-slate-50 border border-indigo-200/70 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-bps-blue text-white flex items-center justify-center flex-shrink-0 shadow-md">
                <i class="fa-solid fa-square-root-variable text-sm"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                    <span>Panduan Formula: Perhitungan Rekapan CKP Pegawai</span>
                    <span class="px-2 py-0.5 rounded-full bg-bps-blue text-white text-[10px] font-bold">Formula CKP</span>
                </h4>
                <p class="text-xs text-slate-600 mb-3 leading-relaxed">
                    Rekapan CKP menampilkan akumulasi pekerjaan, realisasi kuantitas, rata-rata persentase kuantitas (maksimal 100%), kualitas, dan nilai akhir CKP sesuai periode dan kewenangan akses.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3 rounded-2xl bg-white/80 border border-blue-100 shadow-xs">
                        <p class="text-[10px] font-extrabold uppercase text-bps-blue tracking-wider mb-1.5">📐 % Kuantitas (a)</p>
                        <code class="block text-[11px] font-mono text-slate-800 bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                            a = (Realisasi / Target) × 100
                        </code>
                        <p class="text-[10px] text-slate-500 mt-1.5 italic">Nilai kuantitas per kegiatan dihitung otomatis (maksimal 100%)</p>
                    </div>
                    <div class="p-3 rounded-2xl bg-white/80 border border-indigo-100 shadow-xs">
                        <p class="text-[10px] font-extrabold uppercase text-indigo-600 tracking-wider mb-1.5">🏆 Nilai CKP Akhir</p>
                        <code class="block text-[11px] font-mono text-slate-800 bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                            CKP = (Rata-rata Kuantitas + Rata-rata Kualitas) / 2
                        </code>
                        <p class="text-[10px] text-slate-500 mt-1.5 italic">Rata-rata seluruh pekerjaan utama &amp; tambahan pada periode terpilih</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Card Filter Rekapan CKP -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-lg font-black text-slate-900">Rekapan CKP Pegawai</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Periode:
                    <span class="font-bold text-slate-800">
                        {{ $currentMonth === 'all' ? 'Semua Bulan' : ($daftarBulan[$currentMonth] ?? $currentMonth) }} {{ $currentYear }}
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($selectedUserId !== 'all')
                    <a href="{{ route('ckp.export_excel', ['tahun' => $currentYear, 'bulan' => $currentMonth, 'pegawai_id' => $selectedUserId]) }}"
                       class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-file-excel"></i> Export Excel
                    </a>
                    <a href="{{ route('ckp.export_pdf', ['tahun' => $currentYear, 'bulan' => $currentMonth, 'pegawai_id' => $selectedUserId]) }}"
                       target="_blank"
                       class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </a>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('ckp.laporan') }}" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
            <select name="pegawai_id" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-white cursor-pointer">
                <option value="all" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ $selectedUserId === 'all' ? 'selected' : '' }}>Semua Pegawai</option>
                @foreach($daftarPegawai as $peg)
                    <option value="{{ $peg->id }}" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ (string)$selectedUserId === (string)$peg->id ? 'selected' : '' }}>
                        {{ $peg->name }}
                    </option>
                @endforeach
            </select>

            <select name="tim_id" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-white cursor-pointer">
                <option value="" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white">Semua Tim Kerja</option>
                @foreach($daftarTim as $tim)
                    <option value="{{ $tim->id }}" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ (string)$timId === (string)$tim->id ? 'selected' : '' }}>
                        {{ $tim->nama_tim }}
                    </option>
                @endforeach
            </select>

            <select name="bulan" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-white cursor-pointer">
                <option value="all" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ $currentMonth === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                @foreach($daftarBulan as $num => $nama)
                    <option value="{{ $num }}" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ (string)$currentMonth === (string)$num ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>

            <select name="tahun" onchange="this.form.submit()" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-white cursor-pointer">
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white" {{ $currentYear == $th ? 'selected' : '' }}>
                        {{ $th }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- 3. Card Utama Tabel Rekapan CKP -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Tabel Rekapan CKP Pegawai</h3>
                <p class="text-xs text-slate-500">Klik baris pegawai untuk melihat rincian kegiatan dan mengunduh Excel/PDF per pegawai</p>
            </div>
            <span class="text-xs font-bold text-slate-400">Total: {{ count($rekapCkp) }} Pegawai</span>
        </div>

        <div class="overflow-x-auto">
            <table data-simakin-table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Pegawai</th>
                        <th class="py-3.5 px-4">Tim Kerja</th>
                        <th class="py-3.5 px-4 text-center">Total Pekerjaan</th>
                        <th class="py-3.5 px-4 text-center">Total Realisasi</th>
                        <th class="py-3.5 px-4 text-center">Kuantitas</th>
                        <th class="py-3.5 px-4 text-center">Kualitas</th>
                        <th class="py-3.5 px-4 text-center">Nilai CKP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rekapCkp as $data)
                        @php
                            $rowPayload = [
                                'pegawai' => [
                                    'id' => $data['pegawai']->id,
                                    'name' => $data['pegawai']->name,
                                    'nip' => $data['pegawai']->nip ?? '-',
                                    'avatar_url' => $data['pegawai']->avatar_url,
                                ],
                                'asal_penugasan' => $data['asal_penugasan'],
                                'total_pekerjaan' => $data['total_pekerjaan'],
                                'jumlah_terealisasi' => $data['jumlah_terealisasi'],
                                'total_target' => $data['total_target'],
                                'total_realisasi' => $data['total_realisasi'],
                                'avg_kuantitas' => $data['avg_kuantitas'],
                                'avg_kualitas' => $data['avg_kualitas'],
                                'nilai_ckp' => $data['nilai_ckp'],
                                'items' => $data['items']->map(function ($item) {
                                    return [
                                        'nama_kegiatan' => $item->nama_kegiatan,
                                        'jenis_pekerjaan' => $item->jenis_pekerjaan,
                                        'target_kuantitas' => (float) $item->target_kuantitas,
                                        'realisasi_kuantitas' => (float) $item->realisasi_kuantitas,
                                        'satuan' => $item->satuan ?? '-',
                                        'persentase_kuantitas' => min((float) ($item->persentase_kuantitas ?? 0), 100),
                                        'kualitas' => (float) ($item->kualitas ?? 0),
                                        'nilai_ckp' => (float) ($item->nilai_ckp ?? 0),
                                    ];
                                })->values()->toArray(),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition cursor-pointer" @click="selectedPegawai = {{ json_encode($rowPayload) }}; modalDetail = true">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $data['pegawai']->avatar_url }}" alt="{{ $data['pegawai']->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200">
                                    <div>
                                        <p class="font-bold text-slate-900 leading-tight">{{ $data['pegawai']->name }}</p>
                                        <p class="text-[10px] text-slate-400 font-mono">{{ $data['pegawai']->nip ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">
                                {{ $data['asal_penugasan'] }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800">
                                {{ $data['total_pekerjaan'] }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-700">
                                {{ $data['jumlah_terealisasi'] }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-xl bg-blue-50 text-bps-blue border border-blue-200/70 font-extrabold text-xs">
                                    {{ number_format($data['avg_kuantitas'], 2) }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-xl bg-purple-50 text-purple-700 border border-purple-200/70 font-extrabold text-xs">
                                    {{ number_format($data['avg_kualitas'], 2) }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-xl text-xs font-black
                                    @if($data['nilai_ckp'] >= 90) bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($data['nilai_ckp'] >= 75) bg-blue-50 text-bps-blue border border-blue-200
                                    @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
                                    {{ number_format($data['nilai_ckp'], 2) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data rekapan CKP yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Modal Detail Rekapan CKP Pegawai -->
    <div x-show="modalDetail" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <img :src="selectedPegawai?.pegawai?.avatar_url || ('https://ui-avatars.com/api/?name=' + encodeURIComponent(selectedPegawai?.pegawai?.name || 'User') + '&background=1565C0&color=ffffff&bold=true')"
                         :alt="selectedPegawai?.pegawai?.name"
                         x-on:error="$event.target.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(selectedPegawai?.pegawai?.name || 'User') + '&background=1565C0&color=ffffff&bold=true'"
                         class="w-10 h-10 rounded-xl object-cover ring-2 ring-bps-blue/20">
                    <div>
                        <h3 class="text-base font-black text-slate-900" x-text="selectedPegawai?.pegawai?.name"></h3>
                        <p class="text-xs text-slate-500" x-text="(selectedPegawai?.asal_penugasan || 'Belum ada tim') + ' • Periode: {{ $currentMonth === 'all' ? 'Semua Bulan' : ($daftarBulan[$currentMonth] ?? $currentMonth) }} {{ $currentYear }}'"></p>
                    </div>
                </div>
                <button type="button" @click="modalDetail = false" class="text-slate-400 hover:text-slate-600 p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Ringkasan Nilai CKP Pegawai -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase">Total Pekerjaan</span>
                    <p class="text-lg font-black text-slate-900" x-text="(selectedPegawai?.total_pekerjaan || 0) + ' Kegiatan'"></p>
                </div>
                <div class="p-3 rounded-2xl bg-blue-50/60 border border-blue-100 text-center">
                    <span class="text-[10px] font-extrabold text-bps-blue uppercase">Kuantitas</span>
                    <p class="text-lg font-black text-bps-blue" x-text="Number(selectedPegawai?.avg_kuantitas || 0).toFixed(2) + '%'"></p>
                </div>
                <div class="p-3 rounded-2xl bg-purple-50/60 border border-purple-100 text-center">
                    <span class="text-[10px] font-extrabold text-purple-600 uppercase">Kualitas</span>
                    <p class="text-lg font-black text-purple-700" x-text="Number(selectedPegawai?.avg_kualitas || 0).toFixed(2) + '%'"></p>
                </div>
                <div class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-100 text-center">
                    <span class="text-[10px] font-extrabold text-emerald-600 uppercase">Nilai CKP</span>
                    <p class="text-lg font-black text-emerald-700" x-text="Number(selectedPegawai?.nilai_ckp || 0).toFixed(2) + '%'"></p>
                </div>
            </div>

            <!-- Tabel Rincian Kegiatan -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Rincian Kegiatan CKP:</h4>
                    <div class="flex items-center gap-2" x-show="selectedPegawai?.pegawai?.id">
                        @if(Auth::user()->isKepala())
                        <form method="POST" action="{{ route('ckp.approval.submit') }}" x-show="!selectedPegawai?.is_approved">
                            @csrf
                            <input type="hidden" name="user_id" :value="selectedPegawai?.pegawai?.id">
                            <input type="hidden" name="jenis_dokumen" value="CKP-R">
                            <input type="hidden" name="tahun" value="{{ $currentYear }}">
                            <input type="hidden" name="bulan" value="{{ $currentMonth }}">
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl bg-[#1D4F91] hover:bg-[#163F75] text-white text-[11px] font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-check-double"></i> Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('ckp.approval.submit') }}" x-show="selectedPegawai?.is_approved">
                            @csrf
                            <input type="hidden" name="user_id" :value="selectedPegawai?.pegawai?.id">
                            <input type="hidden" name="jenis_dokumen" value="CKP-R">
                            <input type="hidden" name="tahun" value="{{ $currentYear }}">
                            <input type="hidden" name="bulan" value="{{ $currentMonth }}">
                            <input type="hidden" name="action" value="unapprove">
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-rotate-left"></i> Unapprove
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Card Kecil Catatan Penilai -->
                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                    <p class="text-[11px] font-bold text-amber-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-note-sticky text-amber-600"></i>
                        <span>Catatan Penilai (Kepala BPS / Ketua Tim)</span>
                    </p>
                    <template x-if="(selectedPegawai?.items || []).some(i => i.catatan_penilai)">
                        <ul class="text-xs text-amber-900/90 space-y-0.5 pl-4 list-disc">
                            <template x-for="item in (selectedPegawai?.items || []).filter(i => i.catatan_penilai)" :key="item.id">
                                <li><strong x-text="item.nama_kegiatan + ': '"></strong><span x-text="item.catatan_penilai"></span></li>
                            </template>
                        </ul>
                    </template>
                    <template x-if="!(selectedPegawai?.items || []).some(i => i.catatan_penilai)">
                        <p class="text-[11px] text-amber-800/70 italic">Belum ada catatan penilaian untuk pegawai ini.</p>
                    </template>
                </div>

                <div class="overflow-x-auto border border-slate-100 rounded-2xl">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                            <tr>
                                <th class="p-3">Nama Kegiatan</th>
                                <th class="p-3 text-center">Jenis</th>
                                <th class="p-3 text-center">Target</th>
                                <th class="p-3 text-center">Realisasi</th>
                                <th class="p-3 text-center">Kuantitas</th>
                                <th class="p-3 text-center">Kualitas</th>
                                <th class="p-3 text-center">Nilai CKP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(item, idx) in selectedPegawai?.items || []" :key="idx">
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3 font-bold text-slate-800" x-text="item.nama_kegiatan"></td>
                                    <td class="p-3 text-center">
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase"
                                              :class="item.jenis_pekerjaan === 'utama' ? 'bg-blue-50 text-bps-blue' : 'bg-purple-50 text-purple-700'"
                                              x-text="item.jenis_pekerjaan"></span>
                                    </td>
                                    <td class="p-3 text-center font-semibold" x-text="item.target_kuantitas + ' ' + item.satuan"></td>
                                    <td class="p-3 text-center font-semibold" x-text="item.realisasi_kuantitas + ' ' + item.satuan"></td>
                                    <td class="p-3 text-center font-bold text-bps-blue" x-text="Number(item.persentase_kuantitas).toFixed(2) + '%'"></td>
                                    <td class="p-3 text-center font-bold text-purple-700" x-text="Number(item.kualitas).toFixed(2) + '%'"></td>
                                    <td class="p-3 text-center font-black text-emerald-700" x-text="Number(item.nilai_ckp).toFixed(2) + '%'"></td>
                                </tr>
                            </template>
                            <template x-if="!selectedPegawai?.items || selectedPegawai.items.length === 0">
                                <tr>
                                    <td colspan="7" class="p-5 text-center text-slate-400">Belum ada kegiatan pada periode ini.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" @click="modalDetail = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
