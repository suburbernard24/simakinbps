@extends('layouts.app')

@section('title', 'Edit Masal Tabel Dinamis (Copy-Paste Sheets)')
@section('page-title', 'Edit Masal Tabel Dinamis')

@section('content')
<div class="space-y-4" x-data="bulkTabelSheets({
    initialSlug: @js($selectedSlug),
    initialRows: @js($rowsData)
})">
    <!-- Header & Breadcrumb -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Edit Masal Tabel Dinamis (Copy-Paste Google Sheets / Excel)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola daftar tabel dinamis per publikasi secara langsung dengan copy-paste dari Google Sheets.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('publikasi.tabel', $selectedSlug) }}" target="_blank"
                class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Lihat Halaman Publik</span>
            </a>
            <a href="{{ route('admin.publikasi.index', ['tab' => 'tabel', 'slug' => $selectedSlug]) }}"
                class="px-3.5 py-2 rounded-xl bg-slate-700 hover:bg-slate-800 text-white text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3 text-xs font-semibold text-emerald-800 flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3 text-xs text-rose-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label for="bulk-pub-select" class="block text-xs font-bold text-slate-700 mb-1">Publikasi</label>
                    <select id="bulk-pub-select" x-model="selectedSlug"
                        @change="window.location.href = `{{ route('admin.publikasi.tabel.bulk_edit') }}?slug=${encodeURIComponent(selectedSlug)}`"
                        class="text-xs px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold text-slate-800">
                        @foreach($publikasis as $pub)
                            <option value="{{ $pub->slug }}" @selected($pub->slug === $selectedSlug)>{{ $pub->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button" @click="addRow()"
                    class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <div class="rounded-xl bg-blue-50 border border-blue-200/80 px-3.5 py-2 text-[11px] text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-paste text-blue-600"></i>
                <span><strong>Copy-Paste Google Sheets:</strong> Blok baris dari Google Sheets (kolom Nomor Tabel s.d. Kondisi/Link), klik sel pertama di tabel ini, lalu tekan <strong>Ctrl + V</strong>.</span>
            </div>
        </div>

        <!-- Spreadsheet Table -->
        <div class="overflow-x-auto border border-slate-300 rounded-lg">
            <table class="w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-[#A8CBE8] text-slate-900 font-bold text-center">
                        <th class="border border-slate-300 p-2 w-10">#</th>
                        <th class="border border-slate-300 p-2 min-w-[95px]">Nomor Tabel Baru<br><span class="text-[10px] font-semibold">(2)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[260px]">Judul Tabel<br><span class="text-[10px] font-semibold">(3)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[130px]">Sudah menjadi Tabel Dinamis ?<br><span class="text-[10px] font-semibold">(4)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[130px]">Perkiraan Tahun Data<br><span class="text-[10px] font-semibold">(5)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[125px]">Metode Kompilasi<br><span class="text-[10px] font-semibold">(6)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[85px]">Wajib DDA<br><span class="text-[10px] font-semibold">(7)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[95px]">Entri Simdasi<br><span class="text-[10px] font-semibold">(8)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[200px]">Keterangan<br><span class="text-[10px] font-semibold">(9)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[170px]">Kondisi<br><span class="text-[10px] font-semibold">(10)</span></th>
                        <th class="border border-slate-300 p-2 min-w-[180px]">Link URL Tabel</th>
                        <th class="border border-slate-300 p-2 w-10">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <template x-for="(row, rIdx) in rows" :key="'b-' + rIdx">
                        <tr class="hover:bg-blue-50/30">
                            <td class="border border-slate-200 p-1.5 text-center text-[11px] font-semibold text-slate-400" x-text="rIdx + 1"></td>

                            <td class="border border-slate-200 p-0 bg-emerald-50/40">
                                <input type="text" x-model="row.nomor_tabel" @paste.prevent="handlePaste($event, rIdx, 0)"
                                    class="w-full text-xs text-center font-semibold text-slate-800 px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.judul" @paste.prevent="handlePaste($event, rIdx, 1)"
                                    class="w-full text-xs font-medium text-slate-800 px-2.5 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0 text-center">
                                <input type="text" x-model="row.sudah_label" @paste.prevent="handlePaste($event, rIdx, 2)" placeholder="Sudah / Belum"
                                    class="w-full text-xs text-center font-semibold px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500"
                                    :class="isSudah(row.sudah_label) ? 'text-emerald-700' : 'text-slate-500'">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.tahun_data" @paste.prevent="handlePaste($event, rIdx, 3)" placeholder="2025"
                                    class="w-full text-xs text-center text-slate-700 px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.metode_kompilasi" @paste.prevent="handlePaste($event, rIdx, 4)" placeholder="Desentralisasi"
                                    class="w-full text-xs text-center text-slate-700 px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.wajib_dda" @paste.prevent="handlePaste($event, rIdx, 5)" placeholder="v / x"
                                    class="w-full text-xs text-center font-bold text-slate-700 px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.entri_simdasi" @paste.prevent="handlePaste($event, rIdx, 6)" placeholder="v / x"
                                    class="w-full text-xs text-center font-bold text-slate-700 px-2 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.keterangan" @paste.prevent="handlePaste($event, rIdx, 7)"
                                    class="w-full text-xs text-slate-700 px-2.5 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.kondisi" @paste.prevent="handlePaste($event, rIdx, 8)"
                                    class="w-full text-xs text-slate-700 px-2.5 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-0">
                                <input type="text" x-model="row.link_url" @paste.prevent="handlePaste($event, rIdx, 9)" placeholder="https://..."
                                    class="w-full text-xs text-blue-700 px-2.5 py-2 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                            </td>

                            <td class="border border-slate-200 p-1 text-center">
                                <button type="button" @click="removeRow(rIdx)" title="Hapus Baris"
                                    class="w-7 h-7 rounded bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Save Bar -->
        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
            <span class="text-[11px] text-slate-500">Total baris: <strong x-text="rows.length"></strong> (baris dengan Judul Tabel kosong akan dilewati saat disimpan).</span>
            <form method="POST" action="{{ route('admin.publikasi.tabel.bulk_save') }}" @submit="syncPayload()">
                @csrf
                <input type="hidden" name="publikasi_slug" :value="selectedSlug">
                <input type="hidden" name="rows_json" x-ref="rowsInput">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#1D6FD6] hover:bg-blue-700 text-white text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Semua Perubahan</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function bulkTabelSheets(config) {
    const colKeys = [
        'nomor_tabel',
        'judul',
        'sudah_label',
        'tahun_data',
        'metode_kompilasi',
        'wajib_dda',
        'entri_simdasi',
        'keterangan',
        'kondisi',
        'link_url'
    ];

    function emptyRow() {
        return {
            id: null,
            nomor_tabel: '',
            judul: '',
            sudah_label: 'Sudah',
            tahun_data: '',
            metode_kompilasi: '',
            wajib_dda: '',
            entri_simdasi: '',
            keterangan: '',
            kondisi: '',
            link_url: ''
        };
    }

    return {
        selectedSlug: config.initialSlug || 'dda',
        rows: (config.initialRows && config.initialRows.length) ? config.initialRows : [emptyRow()],

        isSudah(val) {
            const v = String(val || '').trim().toLowerCase();
            return ['sudah', 'ya', 'yes', '1', 'true', 'v', 'ada'].includes(v);
        },

        addRow() {
            this.rows.push(emptyRow());
        },

        removeRow(idx) {
            if (this.rows.length <= 1) {
                this.rows = [emptyRow()];
                return;
            }
            this.rows.splice(idx, 1);
        },

        parseTsv(text) {
            const normalized = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
            const lines = normalized.split('\n');
            if (lines.length > 1 && lines[lines.length - 1] === '') {
                lines.pop();
            }
            return lines.map(line => line.split('\t'));
        },

        handlePaste(event, startRow, startCol) {
            const raw = (event.clipboardData || window.clipboardData).getData('text');
            if (!raw) return;
            const grid = this.parseTsv(raw);
            if (!grid.length) return;

            while (this.rows.length < startRow + grid.length) {
                this.rows.push(emptyRow());
            }

            grid.forEach((vals, rOffset) => {
                vals.forEach((val, cOffset) => {
                    const colIdx = startCol + cOffset;
                    if (colIdx < colKeys.length) {
                        this.rows[startRow + rOffset][colKeys[colIdx]] = val.trim();
                    }
                });
            });
        },

        syncPayload() {
            this.$refs.rowsInput.value = JSON.stringify(this.rows);
        }
    };
}
</script>
@endsection
