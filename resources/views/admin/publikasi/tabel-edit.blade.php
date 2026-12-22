@extends('layouts.app')

@section('title', 'Ubah Tabel Dinamis #' . $tabel->id)
@section('page-title', 'Tabel Dinamis')

@section('content')
<div class="space-y-4" x-data="tabelDinamisMatrix({
    initialYear: @js($tahunData),
    initialMatrix: @js($matrixData),
    judul: @js($tabel->judul)
})">
    <!-- Top Bar: Title + Breadcrumb -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Tabel Dinamis</h2>
            <p class="text-xs font-semibold text-slate-600 mt-0.5">{{ $tabel->judul }}</p>
        </div>
        <nav aria-label="Breadcrumb" class="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline inline-flex items-center gap-1">
                <i class="fa-solid fa-house text-[10px]"></i>
                <span>Home</span>
            </a>
            <span>/</span>
            <a href="{{ route('admin.publikasi.index', ['tab' => 'tabel']) }}" class="text-blue-600 hover:underline">Tabel Dinamis</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Ubah Tabel Dinamis #{{ $tabel->id }}</span>
        </nav>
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

    <!-- Main Editor Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
        <!-- Year Selector & Quick Actions -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="flex flex-wrap items-end gap-4">
                <div>
                    <label for="tahun_data_input" class="block text-xs font-semibold text-slate-600 mb-1">Pilih Tahun Data</label>
                    <input id="tahun_data_input" type="text" x-model="tahunData" placeholder="2025"
                        class="w-44 text-xs px-3 py-2 rounded-lg border border-slate-300 bg-white focus:outline-none focus:border-blue-600 font-semibold text-slate-800">
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="addRow()"
                        class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Baris</span>
                    </button>
                    <button type="button" @click="addColumn()"
                        class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Kolom</span>
                    </button>
                </div>
            </div>

            <div class="rounded-xl bg-blue-50 border border-blue-200/80 px-3.5 py-2 text-[11px] text-blue-800 flex items-center gap-2">
                <i class="fa-solid fa-paste text-blue-600"></i>
                <span><strong>Copy-Paste Excel:</strong> Salin sel dari Excel/Sheets, klik sel tujuan di tabel, lalu tekan <strong>Ctrl + V</strong> (otomatis mengisi baris &amp; kolom).</span>
            </div>
        </div>

        <!-- Spreadsheet Matrix Table -->
        <div class="overflow-x-auto border border-slate-300 rounded-lg">
            <table class="w-full border-collapse text-xs select-none" id="dynamic-matrix-table">
                <thead>
                    <tr class="bg-[#0B4F9C] text-white">
                        <th rowspan="2" class="sticky left-0 z-20 bg-[#0B4F9C] border-r border-b border-blue-700/70 min-w-[210px] p-2 align-middle text-left">
                            <input type="text" x-model="matrix.row_header"
                                class="w-full bg-transparent text-white placeholder-blue-200 font-bold text-xs px-1.5 py-1 rounded border border-transparent focus:border-blue-300 focus:bg-blue-900/50 focus:outline-none">
                        </th>
                        <template x-for="(col, cIdx) in matrix.columns" :key="'h-' + cIdx">
                            <th class="border-r border-b border-blue-700/70 min-w-[105px] p-1 text-center relative group">
                                <div class="flex items-center gap-1">
                                    <input type="text" x-model="matrix.columns[cIdx]"
                                        @paste.prevent="handleHeaderPaste($event, cIdx)"
                                        class="w-full bg-transparent text-white placeholder-blue-200 font-bold text-xs text-center px-1.5 py-1 rounded border border-transparent focus:border-blue-300 focus:bg-blue-900/50 focus:outline-none">
                                    <button type="button" x-show="matrix.columns.length > 1" @click="removeColumn(cIdx)"
                                        title="Hapus Kolom"
                                        class="opacity-0 group-hover:opacity-100 text-blue-200 hover:text-white px-1 transition">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </div>
                            </th>
                        </template>
                    </tr>
                    <tr class="bg-[#0B4F9C] text-blue-100">
                        <template x-for="(col, cIdx) in matrix.columns" :key="'sub-' + cIdx">
                            <th class="border-r border-b border-blue-700/70 py-1 px-2 text-center text-[11px] font-semibold">
                                <span x-text="matrix.sub_header || 'Tahun'"></span>
                            </th>
                        </template>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <template x-for="(row, rIdx) in matrix.rows" :key="'r-' + rIdx">
                        <tr class="hover:bg-blue-50/30 group/row">
                            <td class="sticky left-0 z-10 bg-white group-hover/row:bg-blue-50/40 border-r border-slate-200 p-0">
                                <div class="flex items-center">
                                    <input type="text" x-model="row.label"
                                        @paste.prevent="handleRowLabelPaste($event, rIdx)"
                                        @keydown.enter.prevent="focusCell(rIdx + 1, -1)"
                                        @keydown.arrow-down.prevent="focusCell(rIdx + 1, -1)"
                                        @keydown.arrow-up.prevent="focusCell(rIdx - 1, -1)"
                                        :data-cell="`${rIdx}:-1`"
                                        class="w-full text-xs font-medium text-slate-700 px-3 py-2 bg-transparent border border-transparent focus:border-blue-500 focus:bg-blue-50/60 focus:outline-none">
                                    <button type="button" x-show="matrix.rows.length > 1" @click="removeRow(rIdx)"
                                        title="Hapus Baris"
                                        class="opacity-0 group-hover/row:opacity-100 text-slate-400 hover:text-rose-600 px-1.5 transition">
                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
                                    </button>
                                </div>
                            </td>
                            <template x-for="(col, cIdx) in matrix.columns" :key="'c-' + rIdx + '-' + cIdx">
                                <td class="border-r border-slate-200 p-0">
                                    <input type="text" x-model="row.cells[cIdx]"
                                        @paste.prevent="handleCellPaste($event, rIdx, cIdx)"
                                        @keydown.enter.prevent="focusCell(rIdx + 1, cIdx)"
                                        @keydown.arrow-down.prevent="focusCell(rIdx + 1, cIdx)"
                                        @keydown.arrow-up.prevent="focusCell(rIdx - 1, cIdx)"
                                        :data-cell="`${rIdx}:${cIdx}`"
                                        class="w-full text-xs text-center tabular-nums text-slate-700 px-2 py-2 bg-transparent border border-transparent focus:border-blue-500 focus:bg-blue-50/60 focus:outline-none">
                                </td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Bottom Action Buttons (Simpan, Hapus, Kembali, Excel) -->
        <div class="pt-2 flex flex-wrap items-center justify-end gap-2">
            <form method="POST" action="{{ route('admin.publikasi.tabel.matrix.save', $tabel->id) }}" @submit="syncPayload()">
                @csrf
                <input type="hidden" name="tahun_data" :value="tahunData">
                <input type="hidden" name="matrix_json" x-ref="matrixInput">
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-[#1D6FD6] hover:bg-blue-700 text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </form>

            <form method="POST" action="{{ route('admin.publikasi.tabel.matrix.clear', $tabel->id) }}" onsubmit="return confirm('Kosongkan seluruh isi data tabel ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-[#DC3545] hover:bg-rose-700 text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Hapus</span>
                </button>
            </form>

            <a href="{{ route('admin.publikasi.index', ['tab' => 'tabel']) }}"
                class="px-4 py-2 rounded-lg bg-[#6C757D] hover:bg-slate-600 text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>

            <button type="button" @click="exportExcel()"
                class="px-4 py-2 rounded-lg bg-[#198754] hover:bg-emerald-700 text-white text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-file-excel"></i>
                <span>Excel</span>
            </button>
        </div>
    </div>
</div>

<script>
function tabelDinamisMatrix(config) {
    return {
        tahunData: config.initialYear || '2025',
        matrix: config.initialMatrix || {
            row_header: 'Kecamatan di Kabupaten Manggarai',
            sub_header: 'Tahun',
            columns: ['Kolom 1', 'Kolom 2', 'Kolom 3'],
            rows: [{ label: 'Kab. Manggarai', cells: ['', '', ''] }]
        },
        judul: config.judul || 'tabel-dinamis',

        parseClipboardGrid(text) {
            const normalized = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
            const lines = normalized.split('\n');
            if (lines.length > 1 && lines[lines.length - 1] === '') {
                lines.pop();
            }
            return lines.map(line => line.split('\t'));
        },

        ensureDimensions(targetRows, targetCols) {
            while (this.matrix.columns.length < targetCols) {
                this.matrix.columns.push('Kolom ' + (this.matrix.columns.length + 1));
                this.matrix.rows.forEach(r => r.cells.push(''));
            }
            while (this.matrix.rows.length < targetRows) {
                this.matrix.rows.push({
                    label: '',
                    cells: new Array(this.matrix.columns.length).fill('')
                });
            }
            this.matrix.rows.forEach(r => {
                while (r.cells.length < this.matrix.columns.length) {
                    r.cells.push('');
                }
            });
        },

        handleCellPaste(event, startRow, startCol) {
            const raw = (event.clipboardData || window.clipboardData).getData('text');
            if (!raw) return;
            const grid = this.parseClipboardGrid(raw);
            if (!grid.length) return;

            const maxCols = Math.max(...grid.map(r => r.length));
            this.ensureDimensions(startRow + grid.length, startCol + maxCols);

            grid.forEach((rowVals, rOffset) => {
                rowVals.forEach((val, cOffset) => {
                    this.matrix.rows[startRow + rOffset].cells[startCol + cOffset] = val.trim();
                });
            });
        },

        handleHeaderPaste(event, startCol) {
            const raw = (event.clipboardData || window.clipboardData).getData('text');
            if (!raw) return;
            const grid = this.parseClipboardGrid(raw);
            if (!grid.length) return;

            const maxCols = Math.max(...grid.map(r => r.length));
            this.ensureDimensions(Math.max(this.matrix.rows.length, grid.length - 1), startCol + maxCols);

            grid[0].forEach((val, cOffset) => {
                this.matrix.columns[startCol + cOffset] = val.trim();
            });

            for (let r = 1; r < grid.length; r++) {
                grid[r].forEach((val, cOffset) => {
                    this.matrix.rows[r - 1].cells[startCol + cOffset] = val.trim();
                });
            }
        },

        handleRowLabelPaste(event, startRow) {
            const raw = (event.clipboardData || window.clipboardData).getData('text');
            if (!raw) return;
            const grid = this.parseClipboardGrid(raw);
            if (!grid.length) return;

            const maxCols = Math.max(...grid.map(r => r.length));
            this.ensureDimensions(startRow + grid.length, Math.max(this.matrix.columns.length, maxCols - 1));

            grid.forEach((rowVals, rOffset) => {
                this.matrix.rows[startRow + rOffset].label = (rowVals[0] ?? '').trim();
                for (let c = 1; c < rowVals.length; c++) {
                    this.matrix.rows[startRow + rOffset].cells[c - 1] = rowVals[c].trim();
                }
            });
        },

        addRow() {
            this.matrix.rows.push({
                label: '',
                cells: new Array(this.matrix.columns.length).fill('')
            });
        },

        removeRow(idx) {
            if (this.matrix.rows.length <= 1) return;
            this.matrix.rows.splice(idx, 1);
        },

        addColumn() {
            this.matrix.columns.push('Kolom ' + (this.matrix.columns.length + 1));
            this.matrix.rows.forEach(r => r.cells.push(''));
        },

        removeColumn(idx) {
            if (this.matrix.columns.length <= 1) return;
            this.matrix.columns.splice(idx, 1);
            this.matrix.rows.forEach(r => r.cells.splice(idx, 1));
        },

        focusCell(r, c) {
            if (r < 0 || r >= this.matrix.rows.length) return;
            const el = document.querySelector(`[data-cell="${r}:${c}"]`);
            if (el) el.focus();
        },

        syncPayload() {
            this.$refs.matrixInput.value = JSON.stringify(this.matrix);
        },

        exportExcel() {
            const escapeCsv = (v) => {
                const s = String(v ?? '').replace(/"/g, '""');
                return `"${s}"`;
            };
            const lines = [];
            lines.push([this.matrix.row_header, ...this.matrix.columns].map(escapeCsv).join(','));
            this.matrix.rows.forEach(r => {
                lines.push([r.label, ...r.cells].map(escapeCsv).join(','));
            });
            const blob = new Blob(["\uFEFF" + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = (this.judul || 'tabel-dinamis').toLowerCase().replace(/[^a-z0-9]+/g, '-') + '.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    };
}
</script>
@endsection
