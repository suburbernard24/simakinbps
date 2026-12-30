@extends('layouts.app')

@section('title', 'CKP Saya - Capaian Kinerja Pegawai')
@section('page_title', 'CKP Saya')

@section('content')
<div class="space-y-8" x-data="{
    modalTambah: false,
    modalEditRealisasi: false,
    editData: { id: '', nama: '', target: 0, realisasi: 0, satuan: '', keterangan: '', link: '' }
}">



    <!-- HEADER & PERIOD FILTER -->
    <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold uppercase tracking-wider mb-2 border border-emerald-200">
                <i class="fa-solid fa-award text-emerald-600"></i>
                <span>Sub Menu: CKP Saya</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Capaian Kinerja Pegawai (CKP)
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                Kelola realisasi capaian bulanan.
                <strong class="text-bps-blue">Pekerjaan Utama</strong> dialokasikan oleh Ketua Tim, sedangkan
                <strong class="text-purple-700">Pekerjaan Tambahan</strong> diinput mandiri melalui menu ini.
            </p>
        </div>

        <!-- Filter Period & Action Buttons -->
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('ckp.index') }}" class="flex flex-wrap items-center gap-2 bg-slate-50 p-2 rounded-2xl border border-slate-200">
                <div>
                    <select name="bulan" onchange="this.form.submit()" class="bg-white text-xs font-bold text-slate-800 rounded-xl px-3 py-1.5 border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                        <option value="" {{ empty($currentMonth) ? 'selected' : '' }}>Semua Bulan</option>
                        @foreach($daftarBulan as $num => $nama)
                            <option value="{{ $num }}" {{ $currentMonth == $num ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="tahun" onchange="this.form.submit()" class="bg-white text-xs font-bold text-slate-800 rounded-xl px-3 py-1.5 border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                        @foreach($daftarTahun as $th)
                            <option value="{{ $th }}" {{ $currentYear == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="asal_tim" onchange="this.form.submit()" class="bg-white text-xs font-bold text-slate-800 rounded-xl px-3 py-1.5 border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                        <option value="">Semua Asal Penugasan</option>
                        @foreach($daftarTim as $tim)
                            <option value="{{ $tim->nama_tim }}" {{ ($selectedAsalTim ?? '') == $tim->nama_tim ? 'selected' : '' }}>{{ $tim->nama_tim }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="jenis_pekerjaan" onchange="this.form.submit()" class="bg-white text-xs font-bold text-slate-800 rounded-xl px-3 py-1.5 border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                        <option value="">Semua Jenis</option>
                        <option value="utama" {{ ($selectedJenisPekerjaan ?? '') == 'utama' ? 'selected' : '' }}>Pekerjaan Utama</option>
                        <option value="tambahan" {{ ($selectedJenisPekerjaan ?? '') == 'tambahan' ? 'selected' : '' }}>Pekerjaan Tambahan</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- SUMMARY METRICS CARDS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase text-slate-400">% Kuantitas</span>
            <p class="text-2xl font-black text-bps-blue mt-2">{{ $avgPersentaseKuantitas }}%</p>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase text-slate-400">Rata-rata Kualitas</span>
            <p class="text-2xl font-black text-indigo-600 mt-2">{{ $avgKualitas }}%</p>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase text-slate-400">Nilai Rata-rata CKP</span>
            <p class="text-2xl font-black text-amber-500 mt-2">{{ $avgNilaiCkp }}</p>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase text-slate-400">Skor Kinerja</span>
            <p class="text-2xl font-black text-emerald-700 mt-2">{{ $skorKinerja }}%</p>
        </div>

    </div>


    <!-- 1. TABEL PEKERJAAN UTAMA -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-blue-50/30">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-bps-blue text-white flex items-center justify-center font-bold text-xs">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">1. Pekerjaan Utama (Dialokasikan Ketua Tim)</h3>
                    <p class="text-[11px] text-slate-500">Pekerjaan yang ditugaskan oleh Ketua Tim dan dinilai oleh Pejabat Penilai</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-xl bg-blue-100/70 text-bps-blue font-extrabold text-xs">
                {{ $ckp->count() }} Kegiatan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table data-simakin-table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[220px]">Uraian Kegiatan</th>
                        <th class="py-3.5 px-4">Satuan</th>
                        <th class="py-3.5 px-4 text-center">Target</th>
                        <th class="py-3.5 px-4 text-center">Realisasi</th>
                        <th class="py-3.5 px-4 text-center">Kuantitas</th>
                        <th class="py-3.5 px-4 text-center">Kualitas</th>
                        <th class="py-3.5 px-4 text-center">Nilai CKP</th>
                        <th class="py-3.5 px-4 text-center">File Bukti</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ckp as $idx => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $item->nama_kegiatan }}</p>
                                <p class="text-[10px] text-slate-400">Asal Penugasan: {{ $item->asal_tim }}</p>
                                @if($item->catatan_realisasi)
                                    <p class="text-[10px] text-slate-500 mt-0.5 italic"><i class="fa-regular fa-comment mr-1 text-slate-400"></i>{{ $item->catatan_realisasi }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-medium">{{ $item->satuan }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $item->target_kuantitas }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-emerald-600">{{ $item->realisasi_kuantitas }}</td>
                            <td class="py-3.5 px-4 text-center font-bold">{{ $item->persentase_kuantitas }}%</td>
                            <td class="py-3.5 px-4 text-center font-bold text-amber-600">
                                {{ $item->kualitas > 0 ? $item->kualitas . '%' : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-black text-slate-800">
                                {{ $item->kualitas > 0 ? $item->nilai_ckp : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if(!empty($item->link_bukti))
                                    <a href="{{ $item->link_bukti }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-bps-blue hover:bg-blue-100 text-[11px] font-bold transition">
                                        <i class="fa-solid fa-file-arrow-down text-[10px]"></i>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <button type="button" @click="editData = {
                                    id: '{{ $item->id }}',
                                    nama: '{{ addslashes($item->nama_kegiatan) }}',
                                    target: '{{ $item->target_kuantitas }}',
                                    realisasi: '{{ $item->realisasi_kuantitas }}',
                                    satuan: '{{ $item->satuan }}',
                                    keterangan: '{{ addslashes($item->catatan_realisasi ?? '') }}',
                                    catatan_pemberi: '{{ addslashes($item->keterangan ?? '') }}',
                                    link: '{{ addslashes($item->link_bukti ?? '') }}'
                                }; modalEditRealisasi = true"
                                class="px-3 py-1.5 rounded-xl bg-bps-faint text-bps-blue font-bold text-xs hover:bg-bps-blue hover:text-white transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Isi Realisasi
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">
                                Belum ada pekerjaan utama yang dialokasikan pada bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tombol Approve CKP-T & CKP-R (Di bawah tabel Pekerjaan Utama) -->
        @php
            $cetakBulan = $approvalBulan ?? ($currentMonth ?: \Carbon\Carbon::now()->month);
            $stT = $approvalTarget->status ?? 'belum_diajukan';
            $stR = $approvalRealisasi->status ?? 'belum_diajukan';
        @endphp
        <div class="p-4 sm:p-5 border-t border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <!-- CKP-T -->
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-700">Dokumen CKP-T:</span>
                    @if($stT === 'disetujui')
                        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check"></i> Disetujui
                        </span>
                        <a href="{{ route('ckp.t.cetak', ['tahun' => $currentYear, 'bulan' => $cetakBulan]) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100">
                            Cetak CKP-T
                        </a>
                    @elseif($stT === 'menunggu_persetujuan')
                        <span class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                            Menunggu Persetujuan
                        </span>
                    @elseif($canApproveCkpT ?? false)
                        <form method="POST" action="{{ route('ckp.approval.submit') }}">
                            @csrf
                            <input type="hidden" name="jenis_dokumen" value="CKP-T">
                            <input type="hidden" name="tahun" value="{{ $currentYear }}">
                            <input type="hidden" name="bulan" value="{{ $cetakBulan }}">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4F91] hover:bg-[#163F75] text-white text-xs font-bold transition cursor-pointer">
                                Kirim
                            </button>
                        </form>
                    @else
                        <button type="button" disabled title="{{ $ckpTReason ?? 'Belum memenuhi syarat' }}" class="px-4 py-1.5 rounded-lg bg-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed">
                            Kirim
                        </button>
                        @if(!empty($ckpTReason))
                            <span class="text-[11px] text-slate-500">{{ $ckpTReason }}</span>
                        @endif
                    @endif
                </div>

                <!-- CKP-R -->
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-700">Dokumen CKP-R:</span>
                    @if($stR === 'disetujui')
                        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check"></i> Disetujui
                        </span>
                        <a href="{{ route('ckp.cetak', ['tahun' => $currentYear, 'bulan' => $cetakBulan]) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100">
                            Cetak CKP-R
                        </a>
                    @elseif($stR === 'menunggu_persetujuan')
                        <span class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                            Menunggu Persetujuan
                        </span>
                    @elseif($canApproveCkpR ?? false)
                        <form method="POST" action="{{ route('ckp.approval.submit') }}">
                            @csrf
                            <input type="hidden" name="jenis_dokumen" value="CKP-R">
                            <input type="hidden" name="tahun" value="{{ $currentYear }}">
                            <input type="hidden" name="bulan" value="{{ $cetakBulan }}">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4F91] hover:bg-[#163F75] text-white text-xs font-bold transition cursor-pointer">
                                Kirim
                            </button>
                        </form>
                    @else
                        <button type="button" disabled title="{{ $ckpRReason ?? 'Belum memenuhi syarat' }}" class="px-4 py-1.5 rounded-lg bg-slate-200 text-slate-400 text-xs font-bold cursor-not-allowed">
                            Kirim
                        </button>
                        @if(!empty($ckpRReason))
                            <span class="text-[11px] text-slate-500">{{ $ckpRReason }}</span>
                        @endif
                    @endif
                </div>
            </div>
            <a href="{{ route('ckp.export_gabungan', ['tahun' => $currentYear, 'bulan' => $cetakBulan]) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs shrink-0">
                <i class="fa-solid fa-file-excel"></i>
                <span>Download Excel (CKP-T &amp; CKP-R)</span>
            </a>
        </div>
    </div>

    <!-- 2. TABEL PEKERJAAN TAMBAHAN -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-purple-50/30">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                    <i class="fa-solid fa-circle-plus"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">2. Pekerjaan Tambahan (Diinput Mandiri)</h3>
                    <p class="text-[11px] text-slate-500">Pekerjaan di luar tugas pokok tim yang Anda input secara mandiri (dinilai oleh Kepala BPS)</p>
                </div>
            </div>
            <button type="button" @click="modalTambah = true" class="px-4 py-2 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer flex-shrink-0">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Tambah Pekerjaan Tambahan</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table data-simakin-table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[220px]">Uraian Kegiatan Tambahan</th>
                        <th class="py-3.5 px-4">Satuan</th>
                        <th class="py-3.5 px-4 text-center">Target</th>
                        <th class="py-3.5 px-4 text-center">Realisasi</th>
                        <th class="py-3.5 px-4 text-center">Kuantitas</th>
                        <th class="py-3.5 px-4 text-center">Kualitas</th>
                        <th class="py-3.5 px-4 text-center">Nilai CKP</th>
                        <th class="py-3.5 px-4 text-center">File Bukti</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ckp_tambahan as $idx => $tmb)
                        <tr class="hover:bg-purple-50/40 transition">
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-purple-100 text-purple-600 text-[10px] font-bold" title="Pekerjaan Tambahan">
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $tmb->nama_kegiatan }}</p>
                                @if($tmb->keterangan)
                                    <p class="text-[10px] text-slate-400 mt-0.5 line-clamp-1 italic">{{ $tmb->keterangan }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-medium">{{ $tmb->satuan }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $tmb->target_kuantitas }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-emerald-600">{{ $tmb->realisasi_kuantitas }}</td>
                            <td class="py-3.5 px-4 text-center font-bold">{{ $tmb->persentase_kuantitas }}%</td>
                            <td class="py-3.5 px-4 text-center font-bold text-amber-600">
                                {{ $tmb->kualitas > 0 ? $tmb->kualitas . '%' : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-black text-slate-800">
                                {{ $tmb->kualitas > 0 ? $tmb->nilai_ckp : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-semibold text-slate-700">{{ $tmb->estimasi_waktu }} Jam</td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="editData = {
                                        id: '{{ $tmb->id }}',
                                        nama: '{{ addslashes($tmb->nama_kegiatan) }}',
                                        target: '{{ $tmb->target_kuantitas }}',
                                        realisasi: '{{ $tmb->realisasi_kuantitas }}',
                                        satuan: '{{ $tmb->satuan }}',
                                        keterangan: '{{ addslashes($tmb->catatan_realisasi ?? $tmb->keterangan ?? '') }}',
                                        link: '{{ addslashes($tmb->link_bukti ?? '') }}'
                                    }; modalEditRealisasi = true"
                                    class="p-1.5 rounded-lg text-bps-blue hover:bg-bps-faint transition" title="Isi Realisasi">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <form method="POST" action="{{ route('ckp.hapus_tambahan', $tmb->id) }}" onsubmit="return confirm('Hapus pekerjaan tambahan ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 transition" title="Hapus">
                                             <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">
                                Belum ada pekerjaan tambahan yang diinput pada bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== MODAL: ISI REALISASI ==================== -->
    <div x-show="modalEditRealisasi" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl border border-slate-200 space-y-4 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800">Entri Realisasi Monitoring</h3>
                <button type="button" @click="modalEditRealisasi = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" :action="'/ckp/edit-realisasi/' + editData.id" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Kegiatan</label>
                    <input type="text" :value="editData.nama" readonly class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-700 cursor-not-allowed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan Target</label>
                        <input type="text" :value="editData.satuan" readonly class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-700 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Target Kuantitas</label>
                        <input type="text" :value="editData.target" readonly class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-700 cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-rose-600 mb-1">Realisasi <span class="text-rose-600">*</span></label>
                    <input type="number" step="any" min="0" name="realisasi_kuantitas" x-model="editData.realisasi" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-rose-600 mb-1">Keterangan [Opsional]</label>
                    <input type="text" name="catatan_realisasi" x-model="editData.keterangan" placeholder="Keterangan progres atau rincian hasil..." class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan dari Pemberi Pekerjaan</label>
                    <input type="text" :value="editData.catatan_pemberi || '-'" readonly class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-700 cursor-not-allowed">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-rose-600">Upload File Bukti [Image/PDF/Rar max. 3 MB] <span class="text-rose-600">*</span></label>
                    <template x-if="!editData.link">
                        <p class="text-xs text-slate-500">Belum Ada Bukti yang Diupload</p>
                    </template>
                    <template x-if="editData.link">
                        <p class="text-xs text-emerald-700 font-semibold">
                            Bukti saat ini: <a :href="editData.link" target="_blank" class="underline text-bps-blue">Lihat File Bukti</a>
                        </p>
                    </template>
                    <input type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.webp,.pdf,.rar,.zip" :required="!editData.link"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center gap-2">
                    <button type="button" @click="modalEditRealisasi = false" class="px-3.5 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold inline-flex items-center">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: TAMBAH PEKERJAAN TAMBAHAN ==================== -->
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            @php
                $modalBulan = $currentMonth ?: \Carbon\Carbon::now()->month;
            @endphp
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tambah Pekerjaan Tambahan Mandiri</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Periode {{ $daftarBulan[$modalBulan] ?? $modalBulan }} {{ $currentYear }}</p>
                </div>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('ckp.aksi_tambahan') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $currentYear }}">
                <input type="hidden" name="bulan" value="{{ $modalBulan }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Uraian Pekerjaan Tambahan <span class="text-rose-500">*</span></label>
                    <input type="text" name="uraian_kegiatan" required placeholder="Contoh: Panitia Survei Biaya Hidup (SBH)" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Satuan <span class="text-rose-500">*</span></label>
                        <input type="text" name="satuan" value="Kegiatan" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Target <span class="text-rose-500">*</span></label>
                        <input type="number" step="any" min="0.01" name="target" value="1" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Realisasi <span class="text-rose-500">*</span></label>
                        <input type="number" step="any" min="0" name="realisasi" value="1" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Estimasi Waktu Pengerjaan (JAM) <span class="text-rose-500">*</span></label>
                    <input type="number" step="any" min="0.5" name="estimasi_waktu" value="10" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                    <p class="text-[10px] text-slate-400 mt-1">Estimasi waktu kerja dalam satuan jam untuk perhitungan skor kinerja</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="2" placeholder="Catatan mengenai surat tugas / kepanitiaan..." class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-600 outline-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 text-white text-xs font-bold shadow-sm">Simpan Kegiatan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
