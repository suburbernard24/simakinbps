@extends('layouts.app')

@section('title', 'Rekap CKP Disetujui')
@section('page_title', 'Rekap CKP Disetujui')

@section('content')
<div class="space-y-6">

    <!-- Filter Bar -->
    <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-black text-slate-900">Rekap Dokumen CKP Disetujui</h2>
                <p class="text-xs text-slate-500">Daftar seluruh dokumen CKP-T dan CKP-R yang telah disetujui secara digital oleh Kepala BPS.</p>
            </div>
            <a href="{{ route('ckp.approval.index') }}" class="px-3.5 py-2 rounded-xl bg-bps-blue hover:bg-bps-dark text-white text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto">
                <i class="fa-solid fa-file-signature"></i> Ke Persetujuan CKP
            </a>
        </div>

        <form method="GET" action="{{ route('ckp.approval.rekap') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 pt-2 border-t border-slate-100">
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

            <div class="lg:col-span-6 flex justify-end gap-2">
                <a href="{{ route('ckp.approval.rekap') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Reset Filter
                </a>
                <button type="submit" class="px-4 py-2 rounded-xl bg-bps-blue hover:bg-bps-dark text-white text-xs font-bold cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Rekap CKP Disetujui -->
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
                        <x-server-th label="Tanggal Persetujuan" sortKey="approved_at" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterType="date-range" align="center" />
                        <x-server-th label="Pejabat Menyetujui" sortKey="pejabat" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterName="pejabat" filterType="text" filterPlaceholder="Cari pejabat..." />
                        <x-server-th label="Status" sortKey="status" :currentSortBy="$sortBy" :currentSortDir="$sortDir" filterType="none" align="center" />
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($approvals as $item)
                        @php
                            $peg = $item->pegawai;
                            $docUrl = $item->jenis_dokumen === 'CKP-T'
                                ? route('ckp.t_cetak', ['tahun' => $item->tahun, 'bulan' => $item->bulan, 'user_id' => $item->user_id])
                                : route('ckp.cetak', ['tahun' => $item->tahun, 'bulan' => $item->bulan, 'user_id' => $item->user_id]);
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
                                {{ $item->approved_at ? $item->approved_at->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $item->approver_name ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">
                                    Disetujui
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ $docUrl }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-bps-blue hover:bg-bps-dark text-white text-[11px] font-bold transition inline-flex items-center gap-1">
                                        <i class="fa-solid fa-print"></i> Dokumen
                                    </a>
                                    @if($item->verification_token)
                                        <a href="{{ route('ckp.verify', $item->verification_token) }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition" title="Buka Verifikasi QR">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('ckp.approval.destroy', $item->id) }}"
                                          onsubmit="return confirm('Hapus data {{ $item->jenis_dokumen }} milik {{ addslashes($peg?->name ?? 'Pegawai') }} dari Rekap CKP Disetujui?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 border border-rose-200 text-[11px] font-bold transition cursor-pointer"
                                                title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-slate-400">Belum ada dokumen CKP yang disetujui.</td>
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

</div>
@endsection
