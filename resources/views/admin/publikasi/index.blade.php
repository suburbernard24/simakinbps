@extends('layouts.app')

@section('title', 'Kelola Katalog Publikasi & Tabel')
@section('page-title', 'Katalog Publikasi (NATAS)')

@section('content')
<div class="space-y-6" x-data="{
    tab: '{{ request('tab', 'publikasi') }}',
    filterSlug: '{{ request('slug', 'all') }}',
    tabelAddSlug: '{{ request('slug', $publikasis->first()->slug ?? 'dda') }}',
    pubPage: 1,
    pubPerPage: 10,
    pubTotal: {{ $publikasis->count() }},
    tabelPage: 1,
    tabelPerPage: 10,
    tabelSlugs: @js($tabels->pluck('publikasi_slug')->values()),
    filteredTabelIndices() {
        const out = [];
        for (let i = 0; i < this.tabelSlugs.length; i++) {
            if (this.filterSlug === 'all' || this.tabelSlugs[i] === this.filterSlug) {
                out.push(i);
            }
        }
        return out;
    },
    tabelTotalPages() {
        return Math.max(1, Math.ceil(this.filteredTabelIndices().length / this.tabelPerPage));
    },
    isTabelVisible(idx) {
        const pos = this.filteredTabelIndices().indexOf(idx);
        if (pos === -1) return false;
        const start = (this.tabelPage - 1) * this.tabelPerPage;
        return pos >= start && pos < start + this.tabelPerPage;
    },
    pubTotalPages() {
        return Math.max(1, Math.ceil(this.pubTotal / this.pubPerPage));
    },
    isPubVisible(idx) {
        const start = (this.pubPage - 1) * this.pubPerPage;
        return idx >= start && idx < start + this.pubPerPage;
    },
    modalPubAdd: false,
    modalPubEdit: false,
    pubEdit: { id: '', slug: '', kategori: 'dda', katalog: '', cover_url: '', judul: '', sub_judul: '', tanggal_rilis: '', deskripsi: '', daftar_tabel_label: '', urutan: 1, is_active: 1 },
    modalTabelAdd: false,
    modalTabelEdit: false,
    tabelEdit: { id: '', publikasi_slug: 'dda', judul: '', halaman: '', sudah_muncul: 1, link_url: '', urutan: 1 }
}">
    <!-- Header -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Front Office · NATAS BPS Manggarai</span>
            <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Kelola Katalog Publikasi &amp; Tabel Dinamis</h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur kartu publikasi yang tampil di halaman Katalog Publikasi beserta daftar tabel dinamisnya.</p>
        </div>
        <a href="{{ route('publikasi') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Lihat Halaman Publikasi</span>
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-semibold text-emerald-800 flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3.5 text-xs text-rose-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2">
        <button type="button" @click="tab = 'publikasi'" :class="tab === 'publikasi' ? 'bg-bps-blue text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition">
            1. Daftar Publikasi ({{ $publikasis->count() }})
        </button>
        <button type="button" @click="tab = 'tabel'" :class="tab === 'tabel' ? 'bg-bps-blue text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition">
            2. Daftar Tabel Dinamis ({{ $tabels->count() }})
        </button>
    </div>

    <!-- TAB 1: PUBLIKASI -->
    <div x-show="tab === 'publikasi'" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Daftar Publikasi</h3>
                <p class="text-xs text-slate-500">Publikasi aktif akan tampil sebagai kartu pada halaman Katalog Publikasi.</p>
            </div>
            <button type="button" @click="modalPubAdd = true" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                + Tambah Publikasi
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-200 rounded-2xl overflow-hidden">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 w-12 text-center">No</th>
                        <th class="p-3.5 min-w-[260px]">Judul &amp; Katalog</th>
                        <th class="p-3.5">Kategori &amp; Rilis</th>
                        <th class="p-3.5 text-center">Tabel</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($publikasis as $idx => $p)
                        <tr x-show="isPubVisible({{ $idx }})" class="hover:bg-slate-50/70">
                            <td class="p-3.5 text-center font-semibold text-slate-500">{{ $idx + 1 }}</td>
                            <td class="p-3.5">
                                <div class="flex items-center gap-3">
                                    @if($p->cover_url)
                                        <img src="{{ $p->cover_url }}" alt="Sampul {{ $p->judul }}" class="w-10 h-14 object-cover rounded border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-14 rounded border border-slate-200 bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-book text-xs"></i>
                                        </div>
                                    @endif
                                    <div class="space-y-0.5">
                                        <div class="font-bold text-slate-900">{{ $p->judul }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $p->katalog ?: '-' }} · {{ $p->sub_judul ?: '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-bold uppercase">{{ $p->kategori }}</span>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $p->tanggal_rilis ?: '-' }}</div>
                            </td>
                            <td class="p-3.5 text-center font-bold text-slate-700">{{ $p->tabels_count }}</td>
                            <td class="p-3.5 text-center">
                                @if($p->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button"
                                        @click="filterSlug = '{{ $p->slug }}'; tabelAddSlug = '{{ $p->slug }}'; tabelPage = 1; tab = 'tabel'"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition" title="Kelola Tabel Publikasi Ini">
                                        Kelola Tabel
                                    </button>
                                    <button type="button"
                                        @click="pubEdit = {
                                            id: '{{ $p->id }}',
                                            slug: '{{ addslashes($p->slug) }}',
                                            kategori: '{{ addslashes($p->kategori) }}',
                                            katalog: '{{ addslashes($p->katalog ?? '') }}',
                                            cover_url: '{{ addslashes($p->cover_url ?? '') }}',
                                            judul: '{{ addslashes($p->judul) }}',
                                            sub_judul: '{{ addslashes($p->sub_judul ?? '') }}',
                                            tanggal_rilis: '{{ addslashes($p->tanggal_rilis ?? '') }}',
                                            deskripsi: `{{ str_replace(['`', '$'], ['\`', '\$'], $p->deskripsi ?? '') }}`,
                                            daftar_tabel_label: '{{ addslashes($p->daftar_tabel_label ?? '') }}',
                                            urutan: {{ $p->urutan }},
                                            is_active: {{ $p->is_active ? 1 : 0 }}
                                        }; modalPubEdit = true"
                                        class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition" title="Edit Publikasi">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.publikasi.destroy', $p->id) }}" onsubmit="return confirm('Hapus publikasi ini beserta tabelnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Hapus Publikasi">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Belum ada publikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Tab 1 (10 per halaman) -->
        <div x-show="pubTotal > pubPerPage" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-xs text-slate-600">
            <div>
                Menampilkan <strong x-text="((pubPage - 1) * pubPerPage) + 1"></strong>–<strong x-text="Math.min(pubPage * pubPerPage, pubTotal)"></strong> dari <strong x-text="pubTotal"></strong> publikasi
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" @click="if (pubPage > 1) pubPage--" :disabled="pubPage <= 1"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 font-semibold transition">
                    &laquo; Sebelumnya
                </button>
                <span class="px-3 py-1.5 rounded-lg bg-slate-100 font-bold text-slate-700" x-text="`Hal ${pubPage} / ${pubTotalPages()}`"></span>
                <button type="button" @click="if (pubPage < pubTotalPages()) pubPage++" :disabled="pubPage >= pubTotalPages()"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 font-semibold transition">
                    Berikutnya &raquo;
                </button>
            </div>
        </div>
    </div>

    <!-- TAB 2: DAFTAR TABEL DINAMIS -->
    <div x-show="tab === 'tabel'" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Daftar Tabel Dinamis Publikasi</h3>
                <p class="text-xs text-slate-500">Pilih publikasi di bawah untuk melihat, menambah, atau edit masal (copy-paste Google Sheets/Excel).</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a :href="`/admin/publikasi/tabel/bulk-edit?slug=${filterSlug === 'all' ? tabelAddSlug : filterSlug}`"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-table-cells"></i>
                    <span>Edit Masal (Copy-Paste Sheets)</span>
                </a>
                <button type="button" @click="if (filterSlug !== 'all') { tabelAddSlug = filterSlug; } modalTabelAdd = true" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                    + Tambah Tabel
                </button>
            </div>
        </div>

        <!-- Filter per Publikasi -->
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="filterSlug = 'all'; tabelPage = 1" :class="filterSlug === 'all' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition">
                Semua Publikasi
            </button>
            @foreach($publikasis as $p)
                <button type="button" @click="filterSlug = '{{ $p->slug }}'; tabelAddSlug = '{{ $p->slug }}'; tabelPage = 1" :class="filterSlug === '{{ $p->slug }}' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition">
                    {{ $p->judul }} ({{ $p->tabels_count }})
                </button>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-200 rounded-2xl overflow-hidden">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 w-12 text-center">No</th>
                        <th class="p-3.5 w-32">Publikasi</th>
                        <th class="p-3.5 min-w-[260px]">Judul Tabel</th>
                        <th class="p-3.5 text-center w-24">Halaman</th>
                        <th class="p-3.5 text-center w-32">Sudah Muncul</th>
                        <th class="p-3.5 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $pubTitleBySlug = $publikasis->pluck('judul', 'slug');
                    @endphp
                    @forelse($tabels as $idx => $t)
                        <tr x-show="isTabelVisible({{ $idx }})" class="hover:bg-slate-50/70">
                            <td class="p-3.5 text-center font-semibold text-slate-500">{{ $idx + 1 }}</td>
                            <td class="p-3.5 font-semibold text-blue-700 text-[11px]">{{ $pubTitleBySlug[$t->publikasi_slug] ?? $t->publikasi_slug }}</td>
                            <td class="p-3.5">
                                <div class="font-bold text-slate-900">{{ $t->judul }}</div>
                                @if($t->link_url)
                                    <div class="text-[10px] text-slate-400 font-mono truncate max-w-md">{{ $t->link_url }}</div>
                                @endif
                            </td>
                            <td class="p-3.5 text-center text-slate-600">{{ $t->halaman ?: '-' }}</td>
                            <td class="p-3.5 text-center">
                                @if($t->sudah_muncul)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Muncul</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Belum Muncul</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.publikasi.tabel.edit', $t->id) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold transition inline-flex items-center gap-1" title="Edit Isi Tabel (Copy-Paste Excel)">
                                        <i class="fa-solid fa-table-cells text-[11px]"></i>
                                        <span>Isi Tabel</span>
                                    </a>
                                    <button type="button"
                                        @click="tabelEdit = {
                                            id: '{{ $t->id }}',
                                            publikasi_slug: '{{ addslashes($t->publikasi_slug) }}',
                                            judul: '{{ addslashes($t->judul) }}',
                                            halaman: '{{ addslashes($t->halaman ?? '') }}',
                                            sudah_muncul: {{ $t->sudah_muncul ? 1 : 0 }},
                                            link_url: '{{ addslashes($t->link_url ?? '') }}',
                                            urutan: {{ $t->urutan }}
                                        }; modalTabelEdit = true"
                                        class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition" title="Edit Tabel">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.publikasi.tabel.destroy', $t->id) }}" onsubmit="return confirm('Hapus tabel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Hapus Tabel">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">Belum ada tabel dinamis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Tab 2 (10 per halaman) -->
        <div x-show="filteredTabelIndices().length > tabelPerPage" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-xs text-slate-600">
            <div>
                Menampilkan <strong x-text="((tabelPage - 1) * tabelPerPage) + 1"></strong>–<strong x-text="Math.min(tabelPage * tabelPerPage, filteredTabelIndices().length)"></strong> dari <strong x-text="filteredTabelIndices().length"></strong> tabel
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" @click="if (tabelPage > 1) tabelPage--" :disabled="tabelPage <= 1"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 font-semibold transition">
                    &laquo; Sebelumnya
                </button>
                <span class="px-3 py-1.5 rounded-lg bg-slate-100 font-bold text-slate-700" x-text="`Hal ${tabelPage} / ${tabelTotalPages()}`"></span>
                <button type="button" @click="if (tabelPage < tabelTotalPages()) tabelPage++" :disabled="tabelPage >= tabelTotalPages()"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-40 font-semibold transition">
                    Berikutnya &raquo;
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Publikasi -->
    <div x-show="modalPubAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.outside="modalPubAdd = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900">Tambah Publikasi Baru</h3>
                <button type="button" @click="modalPubAdd = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.publikasi.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Publikasi *</label>
                    <input type="text" name="judul" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Gambar Sampul Publikasi (Opsional)</label>
                    <input type="file" name="cover_image" accept="image/png,image/jpeg,image/webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-1">Format JPG/PNG/WebP (maks. 2MB). Rasio tegak (3:4) disarankan.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori *</label>
                        <select name="kategori" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="dda">Tahunan (DDA)</option>
                            <option value="statda">Statistik Daerah</option>
                            <option value="pdrb">PDRB &amp; Ekonomi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Katalog</label>
                        <input type="text" name="katalog" placeholder="Katalog 1102001.5310" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Sub-Judul</label>
                        <input type="text" name="sub_judul" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Rilis</label>
                        <input type="text" name="tanggal_rilis" placeholder="28 Feb 2024" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Label Daftar Tabel</label>
                        <input type="text" name="daftar_tabel_label" value="Daftar Tabel Publikasi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Urutan</label>
                        <input type="number" name="urutan" value="1" min="0" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-blue-600">
                    <span>Tampilkan di halaman publik</span>
                </label>
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="modalPubAdd = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Simpan Publikasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Publikasi -->
    <div x-show="modalPubEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto" @click.outside="modalPubEdit = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900">Edit Publikasi</h3>
                <button type="button" @click="modalPubEdit = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" :action="`/admin/publikasi/${pubEdit.id}/update`" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Publikasi *</label>
                    <input type="text" name="judul" required x-model="pubEdit.judul" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Gambar Sampul Publikasi</label>
                    <div class="flex items-center gap-3" x-show="pubEdit.cover_url">
                        <img :src="pubEdit.cover_url" alt="Preview Sampul" class="w-14 h-20 object-cover rounded border border-slate-200 bg-white">
                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_cover" value="1" class="w-3.5 h-3.5 rounded text-rose-600">
                            <span>Hapus gambar sampul</span>
                        </label>
                    </div>
                    <input type="file" name="cover_image" accept="image/png,image/jpeg,image/webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400">Unggah gambar baru (JPG/PNG/WebP, maks. 2MB) untuk mengganti sampul.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori *</label>
                        <select name="kategori" required x-model="pubEdit.kategori" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
                            <option value="dda">Tahunan (DDA)</option>
                            <option value="statda">Statistik Daerah</option>
                            <option value="pdrb">PDRB &amp; Ekonomi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Katalog</label>
                        <input type="text" name="katalog" x-model="pubEdit.katalog" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Sub-Judul</label>
                        <input type="text" name="sub_judul" x-model="pubEdit.sub_judul" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Rilis</label>
                        <input type="text" name="tanggal_rilis" x-model="pubEdit.tanggal_rilis" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" x-model="pubEdit.deskripsi" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Label Daftar Tabel</label>
                        <input type="text" name="daftar_tabel_label" x-model="pubEdit.daftar_tabel_label" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Urutan</label>
                        <input type="number" name="urutan" x-model="pubEdit.urutan" min="0" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_active" value="1" :checked="pubEdit.is_active == 1" class="w-4 h-4 rounded text-blue-600">
                    <span>Tampilkan di halaman publik</span>
                </label>
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="modalPubEdit = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Perbarui Publikasi</button>
                </div>
            </form>

            <!-- Kelola Tabel Dinamis Langsung di Dalam Edit Publikasi -->
            <div class="pt-4 border-t border-slate-200 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs font-extrabold text-slate-900 uppercase">Daftar Tabel Dinamis Publikasi Ini</h4>
                        <p class="text-[11px] text-slate-500">Tambah, edit, atau hapus tabel dinamis untuk publikasi ini.</p>
                    </div>
                    <button type="button" @click="tabelAddSlug = pubEdit.slug; modalPubEdit = false; modalTabelAdd = true" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition">
                        + Tambah Tabel
                    </button>
                </div>

                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] border-b border-slate-200">
                            <tr>
                                <th class="p-2.5">Judul Tabel</th>
                                <th class="p-2.5 text-center w-20">Hal.</th>
                                <th class="p-2.5 text-center w-28">Status</th>
                                <th class="p-2.5 text-center w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($tabels as $t)
                                <tr x-show="pubEdit.slug === '{{ $t->publikasi_slug }}'" class="hover:bg-slate-50/70">
                                    <td class="p-2.5 font-semibold text-slate-800">{{ $t->judul }}</td>
                                    <td class="p-2.5 text-center text-slate-500">{{ $t->halaman ?: '-' }}</td>
                                    <td class="p-2.5 text-center">
                                        @if($t->sudah_muncul)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Sudah Muncul</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Belum Muncul</span>
                                        @endif
                                    </td>
                                    <td class="p-2.5 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button type="button"
                                                @click="tabelEdit = {
                                                    id: '{{ $t->id }}',
                                                    publikasi_slug: '{{ addslashes($t->publikasi_slug) }}',
                                                    judul: '{{ addslashes($t->judul) }}',
                                                    halaman: '{{ addslashes($t->halaman ?? '') }}',
                                                    sudah_muncul: {{ $t->sudah_muncul ? 1 : 0 }},
                                                    link_url: '{{ addslashes($t->link_url ?? '') }}',
                                                    urutan: {{ $t->urutan }}
                                                }; modalPubEdit = false; modalTabelEdit = true"
                                                class="w-6 h-6 rounded bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center" title="Edit Tabel">
                                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.publikasi.tabel.destroy', $t->id) }}" onsubmit="return confirm('Hapus tabel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-6 h-6 rounded bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center" title="Hapus Tabel">
                                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Tabel -->
    <div x-show="modalTabelAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.outside="modalTabelAdd = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900">Tambah Tabel Dinamis</h3>
                <button type="button" @click="modalTabelAdd = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.publikasi.tabel.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Publikasi *</label>
                    <select name="publikasi_slug" required x-model="tabelAddSlug" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
                        @foreach($publikasis as $p)
                            <option value="{{ $p->slug }}">{{ $p->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Tabel *</label>
                    <input type="text" name="judul" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Halaman</label>
                        <input type="text" name="halaman" placeholder="4 - 7" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Urutan</label>
                        <input type="number" name="urutan" value="1" min="0" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Link URL (jika Sudah Muncul)</label>
                    <input type="text" name="link_url" placeholder="https://manggaraikab.bps.go.id/id/statistics-table/..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 font-mono">
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="sudah_muncul" value="1" checked class="w-4 h-4 rounded text-blue-600">
                    <span>Sudah Muncul (tampilkan link)</span>
                </label>
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="modalTabelAdd = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Simpan Tabel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Tabel -->
    <div x-show="modalTabelEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.outside="modalTabelEdit = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900">Edit Tabel Dinamis</h3>
                <button type="button" @click="modalTabelEdit = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" :action="`/admin/publikasi/tabel/${tabelEdit.id}/update`" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Publikasi *</label>
                    <select name="publikasi_slug" required x-model="tabelEdit.publikasi_slug" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-white">
                        @foreach($publikasis as $p)
                            <option value="{{ $p->slug }}">{{ $p->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Tabel *</label>
                    <input type="text" name="judul" required x-model="tabelEdit.judul" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Halaman</label>
                        <input type="text" name="halaman" x-model="tabelEdit.halaman" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Urutan</label>
                        <input type="number" name="urutan" x-model="tabelEdit.urutan" min="0" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Link URL (jika Sudah Muncul)</label>
                    <input type="text" name="link_url" x-model="tabelEdit.link_url" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 font-mono">
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="sudah_muncul" value="1" :checked="tabelEdit.sudah_muncul == 1" class="w-4 h-4 rounded text-blue-600">
                    <span>Sudah Muncul (tampilkan link)</span>
                </label>
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" @click="modalTabelEdit = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">Perbarui Tabel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
