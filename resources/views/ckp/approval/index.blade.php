@extends('layouts.app')

@section('title', 'Persetujuan CKP')
@section('page_title', 'Persetujuan CKP Digital')

@section('content')
<div class="space-y-6" x-data="{
    modalDetail: false,
    modalReturn: false,
    selectedItem: null,
    returnActionUrl: '',
    returnDocLabel: '',
    openDetail(item) {
        this.selectedItem = item;
        this.modalDetail = true;
    },
    openReturn(id, label) {
        this.returnActionUrl = '{{ url('/ckp/persetujuan') }}/' + id + '/kembalikan';
        this.returnDocLabel = label;
        this.modalReturn = true;
    }
}">

    <!-- 1. Summary KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Menunggu Persetujuan</p>
                <p class="text-2xl font-black text-amber-700 mt-1">{{ $summary['menunggu'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200/80 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-rose-700">Perlu Perbaikan</p>
                <p class="text-2xl font-black text-rose-700 mt-1">{{ $summary['perlu_perbaikan'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center">
                <i class="fa-solid fa-rotate-left"></i>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Disetujui</p>
                <p class="text-2xl font-black text-emerald-700 mt-1">{{ $summary['disetujui'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Perlu Ajukan Ulang</p>
                <p class="text-2xl font-black text-slate-700 mt-1">{{ $summary['tidak_berlaku'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-200/70 text-slate-600 flex items-center justify-center">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- 2. Filter Multi-Kolom -->
    <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-black text-slate-900">Daftar Pengajuan CKP Pegawai</h2>
                <p class="text-xs text-slate-500">Periksa dokumen CKP-T dan CKP-R pegawai lalu lakukan persetujuan digital atau pengembalian perbaikan.</p>
            </div>
            <a href="{{ route('ckp.approval.rekap') }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto">
                <i class="fa-solid fa-stamp"></i> Rekap CKP Disetujui
            </a>
        </div>

        <form method="GET" action="{{ route('ckp.approval.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2.5 pt-2 border-t border-slate-100">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama pegawai / NIP..."
                   class="lg:col-span-2 text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">

            <select name="tahun" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none">
                <option value="">Semua Tahun</option>
                @foreach($daftarTahun as $th)
                    <option value="{{ $th }}" {{ (string) request('tahun') === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>

            <select name="bulan" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none">
                <option value="">Semua Periode</option>
                @foreach($daftarBulan as $num => $nama)
                    <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <select name="tim_kerja" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none">
                <option value="">Semua Tim Kerja</option>
                @foreach($daftarTim as $nm)
                    <option value="{{ $nm }}" {{ request('tim_kerja') === $nm ? 'selected' : '' }}>{{ $nm }}</option>
                @endforeach
            </select>

            <select name="jenis_dokumen" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none">
                <option value="">Semua Jenis</option>
                <option value="CKP-T" {{ request('jenis_dokumen') === 'CKP-T' ? 'selected' : '' }}>CKP-T</option>
                <option value="CKP-R" {{ request('jenis_dokumen') === 'CKP-R' ? 'selected' : '' }}>CKP-R</option>
            </select>

            <select name="status" class="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-bps-blue outline-none">
                <option value="">Semua Status</option>
                <option value="menunggu_persetujuan" {{ request('status') === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="perlu_perbaikan" {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="tidak_berlaku" {{ request('status') === 'tidak_berlaku' ? 'selected' : '' }}>Tidak Berlaku</option>
            </select>

            <div class="lg:col-span-7 flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('ckp.approval.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Reset Filter
                </a>
                <button type="submit" class="px-4 py-2 rounded-xl bg-bps-blue hover:bg-bps-dark text-white text-xs font-bold transition cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- 3. Tabel Persetujuan CKP -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <x-server-th label="Nama Pegawai" sortKey="nama" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="search" filterType="text" filterPlaceholder="Cari nama..." />
                        <x-server-th label="NIP" sortKey="nip" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="nip" filterType="text" filterPlaceholder="Cari NIP..." />
                        <x-server-th label="Jabatan" sortKey="jabatan" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="jabatan" filterType="select" :filterOptions="$daftarJabatan->mapWithKeys(fn($j) => [$j => $j])->toArray()" />
                        <x-server-th label="Tim Kerja" sortKey="tim_kerja" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="tim_kerja" filterType="select" :filterOptions="$daftarTim->mapWithKeys(fn($t) => [$t => $t])->toArray()" />
                        <x-server-th label="Periode CKP" sortKey="periode" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="bulan" filterType="select" :filterOptions="$daftarBulan" align="center" />
                        <x-server-th label="Jenis Dokumen" sortKey="jenis_dokumen" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="jenis_dokumen" filterType="select" :filterOptions="['CKP-T' => 'CKP-T', 'CKP-R' => 'CKP-R']" align="center" />
                        <x-server-th label="Tanggal Pengajuan" sortKey="submitted_at" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterType="date-range" align="center" />
                        <x-server-th label="Status" sortKey="status" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="status" filterType="select" :filterOptions="['menunggu_persetujuan' => 'Menunggu Persetujuan', 'perlu_perbaikan' => 'Perlu Perbaikan', 'disetujui' => 'Disetujui', 'tidak_berlaku' => 'Tidak Berlaku']" align="center" />
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($approvals as $item)
                        @php
                            $peg = $item->pegawai;
                            $badge = $item->status_badge;
                            $previewUrl = $item->jenis_dokumen === 'CKP-T'
                                ? route('ckp.t_cetak', ['tahun' => $item->tahun, 'bulan' => $item->bulan, 'user_id' => $item->user_id, 'preview' => 1])
                                : route('ckp.cetak', ['tahun' => $item->tahun, 'bulan' => $item->bulan, 'user_id' => $item->user_id, 'preview' => 1]);
                            $detailPayload = [
                                'id'               => $item->id,
                                'nama'             => $peg?->name ?? '-',
                                'nip'              => $peg?->nip ?? '-',
                                'jabatan'          => $peg?->jabatan ?? '-',
                                'avatar_url'       => $peg?->avatar_url ?? '',
                                'tim_kerja'        => $item->tim_kerja_snapshot ?: '-',
                                'periode'          => ($daftarBulan[$item->bulan] ?? $item->bulan) . ' ' . $item->tahun,
                                'jenis_dokumen'    => $item->jenis_dokumen,
                                'status'           => $item->status,
                                'status_label'     => $badge['label'],
                                'submitted_at'     => $item->submitted_at ? $item->submitted_at->translatedFormat('d M Y, H:i') : '-',
                                'approved_at'      => $item->approved_at ? $item->approved_at->translatedFormat('d M Y, H:i') : '-',
                                'approver_name'    => $item->approver_name ?? '-',
                                'catatan_perbaikan'=> $item->catatan_perbaikan,
                                'invalidated_reason' => $item->invalidated_reason,
                                'verification_code'  => $item->verification_code,
                                'verify_url'       => $item->verification_token ? route('ckp.verify', $item->verification_token) : null,
                                'preview_url'      => $previewUrl,
                                'approve_url'      => route('ckp.approval.approve', $item->id),
                                'payload'          => $item->snapshot_payload ?? [],
                                'logs'             => $item->logs->map(fn ($l) => [
                                    'status_baru' => $l->status_baru,
                                    'actor'       => $l->actor?->name ?? 'Sistem',
                                    'catatan'     => $l->catatan,
                                    'action_at'   => $l->action_at?->translatedFormat('d M Y, H:i'),
                                ])->values()->toArray(),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $peg?->avatar_url }}" alt="{{ $peg?->name }}" class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-200">
                                    <span class="font-bold text-slate-900">{{ $peg?->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-700">{{ $peg?->nip ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $peg?->jabatan ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $item->tim_kerja_snapshot ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800 whitespace-nowrap">
                                {{ $daftarBulan[$item->bulan] ?? $item->bulan }} {{ $item->tahun }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold {{ $item->jenis_dokumen === 'CKP-T' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-blue-50 text-bps-blue border border-blue-200' }}">
                                    {{ $item->jenis_dokumen }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center text-[11px] text-slate-600 whitespace-nowrap">
                                {{ $item->submitted_at ? $item->submitted_at->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold whitespace-nowrap {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="openDetail({{ json_encode($detailPayload) }})"
                                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition cursor-pointer" title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </button>
                                    @if($item->status === 'menunggu_persetujuan')
                                        <form method="POST" action="{{ route('ckp.approval.approve', $item->id) }}" onsubmit="return confirm('Setujui dokumen {{ $item->jenis_dokumen }} milik {{ addslashes($peg?->name ?? '') }}?');">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition cursor-pointer" title="Approve">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <button type="button" @click="openReturn({{ $item->id }}, '{{ $item->jenis_dokumen }} - {{ addslashes($peg?->name ?? '') }}')"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 border border-rose-200 text-[11px] font-bold transition cursor-pointer" title="Kembalikan untuk Perbaikan">
                                            <i class="fa-solid fa-rotate-left"></i> Kembalikan
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">Belum ada pengajuan persetujuan CKP yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($approvals->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $approvals->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Detail Pengajuan & Pemeriksaan Kepala BPS -->
    <div x-show="modalDetail" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <img :src="selectedItem?.avatar_url" class="w-11 h-11 rounded-xl object-cover ring-2 ring-bps-blue/20">
                    <div>
                        <h3 class="text-base font-black text-slate-900" x-text="selectedItem?.nama"></h3>
                        <p class="text-xs text-slate-500" x-text="(selectedItem?.jabatan || '-') + ' • ' + (selectedItem?.tim_kerja || '-') + ' • ' + (selectedItem?.jenis_dokumen || '') + ' (' + (selectedItem?.periode || '') + ')'"></p>
                    </div>
                </div>
                <button type="button" @click="modalDetail = false" class="text-slate-400 hover:text-slate-600 p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 p-3.5 rounded-2xl border border-slate-100 text-xs">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Status &amp; Pengajuan</span>
                    <span class="font-extrabold text-slate-900" x-text="selectedItem?.status_label"></span>
                    <span class="text-slate-500 ml-2" x-text="'Diajukan: ' + (selectedItem?.submitted_at || '-')"></span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a :href="selectedItem?.preview_url" target="_blank"
                       class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-file-lines text-bps-blue"></i> Lihat Dokumen <span x-text="selectedItem?.jenis_dokumen"></span>
                    </a>
                    <template x-if="selectedItem?.verify_url">
                        <a :href="selectedItem?.verify_url" target="_blank"
                           class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-qrcode"></i> Verifikasi QR
                        </a>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Total Target</span>
                    <span class="text-base font-black text-slate-900" x-text="selectedItem?.payload?.total_target ?? 0"></span>
                </div>
                <div class="p-3 rounded-2xl bg-blue-50/70 border border-blue-100">
                    <span class="text-[10px] font-bold uppercase text-bps-blue block">Rata-rata Kuantitas</span>
                    <span class="text-base font-black text-bps-blue" x-text="(selectedItem?.payload?.avg_persentase_kuantitas ?? 0) + '%'"></span>
                </div>
                <div class="p-3 rounded-2xl bg-indigo-50/70 border border-indigo-100">
                    <span class="text-[10px] font-bold uppercase text-indigo-600 block">Rata-rata Kualitas</span>
                    <span class="text-base font-black text-indigo-700" x-text="(selectedItem?.payload?.avg_kualitas ?? 0) + '%'"></span>
                </div>
                <div class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-100">
                    <span class="text-[10px] font-bold uppercase text-emerald-600 block">Nilai CKP</span>
                    <span class="text-base font-black text-emerald-700" x-text="selectedItem?.payload?.avg_nilai_ckp ?? 0"></span>
                </div>
            </div>

            <!-- Rincian Snapshot Pekerjaan -->
            <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[10px] font-extrabold uppercase text-slate-500">
                        <tr>
                            <th class="p-3">Uraian Kegiatan</th>
                            <th class="p-3 text-center">Jenis</th>
                            <th class="p-3 text-center">Target</th>
                            <th class="p-3 text-center" x-show="selectedItem?.jenis_dokumen === 'CKP-R'">Realisasi</th>
                            <th class="p-3 text-center" x-show="selectedItem?.jenis_dokumen === 'CKP-R'">Kuantitas</th>
                            <th class="p-3 text-center" x-show="selectedItem?.jenis_dokumen === 'CKP-R'">Kualitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(row, idx) in [...(selectedItem?.payload?.utama || []), ...(selectedItem?.payload?.tambahan || [])]" :key="idx">
                            <tr>
                                <td class="p-3 font-bold text-slate-800" x-text="row.nama_kegiatan"></td>
                                <td class="p-3 text-center uppercase text-[10px] font-bold" x-text="row.jenis_pekerjaan"></td>
                                <td class="p-3 text-center" x-text="row.target_kuantitas + ' ' + row.satuan"></td>
                                <td class="p-3 text-center font-bold text-emerald-700" x-show="selectedItem?.jenis_dokumen === 'CKP-R'" x-text="(row.realisasi_kuantitas ?? 0) + ' ' + row.satuan"></td>
                                <td class="p-3 text-center font-bold text-bps-blue" x-show="selectedItem?.jenis_dokumen === 'CKP-R'" x-text="(row.persentase_kuantitas ?? 0) + '%'"></td>
                                <td class="p-3 text-center font-bold text-indigo-700" x-show="selectedItem?.jenis_dokumen === 'CKP-R'" x-text="(row.kualitas ?? 0) + '%'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Status Approval Log -->
            <div class="space-y-2">
                <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Riwayat Status &amp; Audit Log</h4>
                <div class="space-y-1.5 max-h-36 overflow-y-auto">
                    <template x-for="(log, i) in selectedItem?.logs || []" :key="i">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <div>
                                <span class="font-bold text-slate-800 uppercase" x-text="log.status_baru"></span>
                                <span class="text-slate-500" x-text="' oleh ' + log.actor"></span>
                                <span class="text-slate-500 italic" x-show="log.catatan" x-text="' — ' + log.catatan"></span>
                            </div>
                            <span class="text-[10px] text-slate-400" x-text="log.action_at"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <template x-if="selectedItem?.status === 'menunggu_persetujuan'">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="modalDetail = false; openReturn(selectedItem.id, selectedItem.jenis_dokumen + ' - ' + selectedItem.nama)"
                                class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 border border-rose-200 text-xs font-bold transition cursor-pointer">
                            Kembalikan untuk Perbaikan
                        </button>
                        <form method="POST" :action="selectedItem.approve_url">
                            @csrf
                            <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                                <i class="fa-solid fa-check mr-1"></i> Approve Dokumen
                            </button>
                        </form>
                    </div>
                </template>
                <button type="button" @click="modalDetail = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Kembalikan untuk Perbaikan -->
    <div x-show="modalReturn" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Kembalikan Dokumen CKP</h3>
                    <p class="text-xs text-slate-500" x-text="returnDocLabel"></p>
                </div>
                <button type="button" @click="modalReturn = false" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" :action="returnActionUrl" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Perbaikan <span class="text-rose-500">*</span></label>
                    <textarea name="catatan_perbaikan" rows="3" required placeholder="Tuliskan catatan perbaikan yang harus dilakukan pegawai..."
                              class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalReturn = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">Kirim Pengembalian</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
