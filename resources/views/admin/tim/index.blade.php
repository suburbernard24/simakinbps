@extends('layouts.app')

@section('title', 'Kelola Tim BPS')
@section('page_title', 'Kelola Tim Kerja BPS')

@section('content')
@php
    $ketuaDropdownList = $ketuaCandidates->map(function ($kc) {
        return [
            'id' => (string) $kc->id,
            'name' => $kc->name,
            'nip' => $kc->nip ?? '-',
        ];
    })->values();
@endphp
<script>
    function ketuaDropdown(placeholderLabel, isEdit = false) {
        return {
            open: false,
            search: '',
            selectedId: '',
            items: @json($ketuaDropdownList),
            init() {
                if (isEdit) {
                    this.$watch('modalEdit', (val) => {
                        if (val) {
                            this.selectedId = this.editData && this.editData.ketua_id ? String(this.editData.ketua_id) : '';
                            this.search = '';
                            this.open = false;
                        }
                    });
                    this.$watch('editData', (val) => {
                        this.selectedId = val && val.ketua_id ? String(val.ketua_id) : '';
                    });
                } else {
                    this.$watch('modalTambah', (val) => {
                        if (val) {
                            this.selectedId = '';
                            this.search = '';
                            this.open = false;
                        }
                    });
                }
            },
            get filteredItems() {
                const q = this.search.trim().toLowerCase();
                if (!q) return this.items;
                return this.items.filter(item =>
                    item.name.toLowerCase().includes(q) ||
                    (item.nip && item.nip.toLowerCase().includes(q))
                );
            },
            get selectedLabel() {
                if (!this.selectedId) return placeholderLabel;
                const found = this.items.find(i => i.id === String(this.selectedId));
                return found ? `${found.name} (${found.nip})` : placeholderLabel;
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.$nextTick(() => {
                        if (this.$refs.searchInput) this.$refs.searchInput.focus();
                    });
                }
            },
            selectItem(id) {
                this.selectedId = id ? String(id) : '';
                if (isEdit && this.editData) {
                    this.editData.ketua_id = this.selectedId;
                }
                this.open = false;
                this.search = '';
            },
            clearSelection() {
                this.selectItem('');
            }
        };
    }
</script>
<div class="space-y-6"
     x-data="{
         modalTambah: false,
         modalEdit: false,
         modalHapus: false,
         modalSalin: false,
         editData: {},
         hapusData: {}
     }">

    {{-- ── Header: Filter Tahun + Tombol Aksi ──────────────────────────────── --}}
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-bps-blue text-xs font-black tracking-wide border border-blue-100 flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-day"></i> Tahun Kerja: {{ $selectedTahun }}
                    </span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs font-bold text-slate-500">{{ $teams->count() }} Tim Terdaftar</span>
                </div>
                <h2 class="text-lg font-black text-slate-900">Manajemen Tim Kerja BPS Manggarai</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola struktur tim, ketua tim, dan anggota untuk periode tahun berapapun yang Anda tentukan.</p>
            </div>

            {{-- Toolbar Navigasi Tahun & Aksi --}}
            <div class="flex items-center gap-2.5 flex-wrap">
                {{-- Form Input Tahun Bebas + Quick Dropdown --}}
                <form method="GET" action="{{ route('admin.tim.index') }}" class="flex items-center gap-1.5 bg-slate-50 p-1.5 rounded-2xl border border-slate-200">
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-calendar-alt absolute left-2.5 text-slate-400 text-xs pointer-events-none"></i>
                        <input type="number" name="tahun" value="{{ $selectedTahun }}" min="2000" max="2100"
                               placeholder="Tahun..."
                               class="w-24 pl-7 pr-2 py-1.5 text-xs font-black rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-white text-slate-800 text-center shadow-2xs"
                               title="Ketik tahun berapa saja secara bebas lalu klik Buka">
                    </div>

                    <select onchange="if(this.value){ window.location.href = '{{ route('admin.tim.index') }}?tahun=' + this.value; }"
                            class="text-xs font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-white text-slate-700 cursor-pointer shadow-2xs">
                        <option value="">Pilih Tahun Cepat</option>
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $yr == $selectedTahun ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-2xs" title="Buka Tahun Ini">
                        <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
                        <span>Buka</span>
                    </button>
                </form>

                @if(Auth::user()->isAdmin())
                    {{-- Tombol Unduh Excel Data Tim --}}
                    <a href="{{ route('admin.tim.export', ['tahun' => $selectedTahun]) }}"
                       id="btn-export-tim"
                       class="px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shrink-0"
                       title="Unduh data seluruh tim beserta ketua dan anggota tahun {{ $selectedTahun }} (Excel)">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Unduh Excel</span>
                    </a>

                    {{-- Tombol Salin Struktur Tim --}}
                    @if($hasAnyTeams)
                        <button @click="modalSalin = true"
                                class="px-3.5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shrink-0"
                                title="Salin struktur tim dari tahun lain">
                            <i class="fa-solid fa-copy"></i>
                            <span>Salin Struktur</span>
                        </button>
                    @endif

                    {{-- Tombol Tambah Tim Baru --}}
                    <button @click="modalTambah = true"
                            class="px-4 py-2.5 rounded-xl bg-bps-blue hover:bg-bps-light text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shrink-0">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Tim Baru</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Info Banner jika tahun kosong --}}
        @if($teams->isEmpty())
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start sm:items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
                    <i class="fa-solid fa-circle-info text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-xs font-bold text-amber-900">Belum ada struktur tim terdaftar untuk tahun {{ $selectedTahun }}</p>
                    <p class="text-xs text-amber-700 mt-0.5 leading-relaxed">
                        Anda dapat memasukkan tim baru secara manual dengan tombol <strong>Tambah Tim Baru</strong>, atau menyalin struktur dari tahun lain melalui tombol <strong>Salin Struktur</strong>.
                    </p>
                </div>
                @if(Auth::user()->isAdmin())
                <div class="flex items-center gap-2 shrink-0">
                    @if($hasAnyTeams)
                        <button @click="modalSalin = true" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold">
                            Salin Sekarang
                        </button>
                    @endif
                    <button @click="modalTambah = true" class="px-3 py-1.5 rounded-lg bg-bps-blue hover:bg-bps-light text-white text-xs font-bold">
                        Tambah Tim
                    </button>
                </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-800 flex items-center gap-2">
            <i class="fa-solid fa-circle-xmark text-rose-500"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- ── Grid Tim Cards ───────────────────────────────────────────────── --}}
    @unless($teams->isEmpty())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($teams as $tim)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-xl bg-indigo-50 text-indigo-700 text-[11px] font-extrabold uppercase">
                                {{ $tim->singkatan ?? 'Tim' }}
                            </span>
                            {{-- Status badge --}}
                            @if($tim->is_active)
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">Nonaktif</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1">
                            {{-- Tombol Lihat / Kelola Anggota --}}
                            <a href="{{ route('admin.tim.anggota', ['id' => $tim->id, 'tahun' => $tim->tahun]) }}"
                               class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-50 transition" title="{{ Auth::user()->isAdmin() ? 'Kelola Anggota' : 'Lihat Anggota' }} Tahun {{ $tim->tahun }}">
                                <i class="fa-solid fa-users text-sm"></i>
                            </a>
                            @if(Auth::user()->isAdmin())
                                {{-- Tombol Edit --}}
                                <button @click="editData = {{ json_encode(array_merge($tim->toArray(), ['jumlah_anggota' => $tim->jumlah_anggota])) }}; modalEdit = true"
                                        class="text-slate-400 hover:text-bps-blue p-1.5 rounded-lg hover:bg-blue-50 transition" title="Edit Tim">
                                    <i class="fa-solid fa-pen-to-square text-sm"></i>
                                </button>
                                {{-- Tombol Hapus --}}
                                <button @click="hapusData = { id: {{ $tim->id }}, nama: '{{ addslashes($tim->nama_tim) }}', tahun: {{ $tim->tahun }}, jumlah: {{ $tim->jumlah_anggota ?? 0 }} }; modalHapus = true"
                                        class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition" title="Hapus Tim">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <h3 class="text-base font-black text-slate-900 mt-3">{{ $tim->nama_tim }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $tim->keterangan ?? 'Tidak ada keterangan khusus.' }}</p>

                    <div class="mt-4 p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Ketua Tim</p>
                        <div class="flex items-center gap-2.5">
                            @if($tim->ketua)
                                <img src="{{ $tim->ketua->avatar_url }}" alt="{{ $tim->ketua->name }}"
                                     class="w-7 h-7 rounded-lg object-cover ring-1 ring-slate-200">
                                <div>
                                    <p class="text-xs font-bold text-slate-900 leading-tight">{{ $tim->ketua->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $tim->ketua->nip ?? '-' }}</p>
                                </div>
                            @else
                                <span class="text-xs text-rose-500 font-semibold italic flex items-center gap-1">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Belum ditunjuk Ketua Tim
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-days text-slate-400"></i>
                        Tahun {{ $tim->tahun }}
                    </span>
                    <a href="{{ route('admin.tim.anggota', ['id' => $tim->id, 'tahun' => $tim->tahun]) }}"
                       class="px-2.5 py-0.5 rounded-full bg-slate-100 font-bold text-slate-800 hover:bg-bps-blue hover:text-white transition">
                        {{ $tim->jumlah_anggota ?? 0 }} Anggota
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    @endunless

    @if(Auth::user()->isAdmin())
    {{-- ── Modal Tambah Tim ─────────────────────────────────────────────── --}}
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tambah Tim Kerja Baru</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('admin.tim.store') }}" class="space-y-4">
                @csrf

                {{-- Input Tahun Bebas --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Tahun Tim Berlaku <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="tahun" value="{{ $selectedTahun }}" min="2000" max="2100" required
                           placeholder="Contoh: 2026, 2027, 2028..."
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Anda bebas mengetikkan tahun berapa pun sesuai masa berlaku tim ini.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Tim Kerja <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_tim" required placeholder="Contoh: Tim Statistik Sosial"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Singkatan / Kode Tim</label>
                    <input type="text" name="singkatan" placeholder="Contoh: Sosial"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div x-data="ketuaDropdown('-- Tentukan Nanti --', false)" class="relative">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ketua Tim</label>
                    <input type="hidden" name="ketua_id" :value="selectedId">

                    <div class="relative flex items-center">
                        <button type="button" @click="toggle()"
                                class="w-full text-left text-xs font-semibold px-3.5 py-2.5 pr-16 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-bps-blue outline-none flex items-center justify-between cursor-pointer hover:border-slate-300 transition">
                            <span class="truncate" :class="selectedId ? 'text-slate-900' : 'text-slate-400'" x-text="selectedLabel"></span>
                        </button>
                        <div class="absolute right-2.5 flex items-center gap-1.5">
                            <button type="button" x-show="selectedId" @click.stop="clearSelection()"
                                    title="Hapus pilihan Ketua Tim"
                                    class="text-slate-400 hover:text-rose-500 p-1 rounded-lg transition cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                            <button type="button" @click="toggle()" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                        </div>
                    </div>

                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute z-50 mt-1.5 w-full bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
                        <div class="p-2 border-b border-slate-100 bg-slate-50/80">
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2"></i>
                                <input type="text" x-ref="searchInput" x-model="search"
                                       placeholder="Cari nama atau NIP Ketua Tim..."
                                       class="w-full pl-8 pr-3 py-1.5 text-xs font-medium bg-white rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                            </div>
                        </div>
                        <div class="max-h-52 overflow-y-auto divide-y divide-slate-50">
                            <button type="button" @click="selectItem('')"
                                    class="w-full text-left px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 flex items-center justify-between cursor-pointer">
                                <span>-- Tentukan Nanti --</span>
                                <i x-show="!selectedId" class="fa-solid fa-check text-bps-blue text-[10px]"></i>
                            </button>
                            <template x-for="item in filteredItems" :key="item.id">
                                <button type="button" @click="selectItem(item.id)"
                                        class="w-full text-left px-3.5 py-2 hover:bg-blue-50/70 transition flex items-center justify-between gap-2 cursor-pointer"
                                        :class="selectedId === item.id ? 'bg-blue-50 text-bps-blue' : 'text-slate-700'">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold truncate" x-text="item.name"></p>
                                        <p class="text-[10px] text-slate-400 font-mono" x-text="'NIP: ' + item.nip"></p>
                                    </div>
                                    <i x-show="selectedId === item.id" class="fa-solid fa-check text-bps-blue text-xs flex-shrink-0"></i>
                                </button>
                            </template>
                            <div x-show="filteredItems.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                                Pegawai tidak ditemukan
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Ruang Lingkup</label>
                    <textarea name="keterangan" rows="2" placeholder="Uraian tanggung jawab survei/kegiatan tim..."
                              class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalTambah = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold shadow-sm">Simpan Tim</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Modal Edit Tim ───────────────────────────────────────────────── --}}
    <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Perbarui Tim Kerja</h3>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" :action="'/admin/tim/' + editData.id + '/update'" class="space-y-4">
                @csrf

                {{-- Edit Tahun Bebas --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Tahun Tim Berlaku <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="tahun" x-model="editData.tahun" min="2000" max="2100" required
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Ubah tahun jika ingin memindahkan/menetapkan tim ini ke periode tahun lain.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Tim Kerja <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_tim" x-model="editData.nama_tim" required
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Singkatan / Kode Tim</label>
                    <input type="text" name="singkatan" x-model="editData.singkatan"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                </div>

                <div x-data="ketuaDropdown('-- Kosongkan / Tanpa Ketua --', true)" class="relative">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ketua Tim</label>
                    <input type="hidden" name="ketua_id" :value="selectedId">

                    <div class="relative flex items-center">
                        <button type="button" @click="toggle()"
                                class="w-full text-left text-xs font-semibold px-3.5 py-2.5 pr-16 rounded-xl border border-slate-200 bg-white focus:ring-2 focus:ring-bps-blue outline-none flex items-center justify-between cursor-pointer hover:border-slate-300 transition">
                            <span class="truncate" :class="selectedId ? 'text-slate-900' : 'text-slate-400'" x-text="selectedLabel"></span>
                        </button>
                        <div class="absolute right-2.5 flex items-center gap-1.5">
                            <button type="button" x-show="selectedId" @click.stop="clearSelection()"
                                    title="Kosongkan Ketua Tim"
                                    class="text-slate-400 hover:text-rose-500 p-1 rounded-lg transition cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                            <button type="button" @click="toggle()" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                        </div>
                    </div>

                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute z-50 mt-1.5 w-full bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
                        <div class="p-2 border-b border-slate-100 bg-slate-50/80">
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2"></i>
                                <input type="text" x-ref="searchInput" x-model="search"
                                       placeholder="Cari nama atau NIP Ketua Tim..."
                                       class="w-full pl-8 pr-3 py-1.5 text-xs font-medium bg-white rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                            </div>
                        </div>
                        <div class="max-h-52 overflow-y-auto divide-y divide-slate-50">
                            <button type="button" @click="selectItem('')"
                                    class="w-full text-left px-3.5 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 flex items-center justify-between cursor-pointer">
                                <span>-- Kosongkan / Tanpa Ketua --</span>
                                <i x-show="!selectedId" class="fa-solid fa-check text-bps-blue text-[10px]"></i>
                            </button>
                            <template x-for="item in filteredItems" :key="item.id">
                                <button type="button" @click="selectItem(item.id)"
                                        class="w-full text-left px-3.5 py-2 hover:bg-blue-50/70 transition flex items-center justify-between gap-2 cursor-pointer"
                                        :class="selectedId === item.id ? 'bg-blue-50 text-bps-blue' : 'text-slate-700'">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold truncate" x-text="item.name"></p>
                                        <p class="text-[10px] text-slate-400 font-mono" x-text="'NIP: ' + item.nip"></p>
                                    </div>
                                    <i x-show="selectedId === item.id" class="fa-solid fa-check text-bps-blue text-xs flex-shrink-0"></i>
                                </button>
                            </template>
                            <div x-show="filteredItems.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                                Pegawai tidak ditemukan
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi / Ruang Lingkup</label>
                    <textarea name="keterangan" x-model="editData.keterangan" rows="2"
                              class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Tim</label>
                    <select name="is_active" x-model="editData.is_active"
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalEdit = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Modal Hapus Tim ──────────────────────────────────────────────── --}}
    <div x-show="modalHapus" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100">
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-rose-100 flex items-center justify-center">
                    <i class="fa-solid fa-trash-can text-2xl text-rose-500"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Hapus Tim Kerja?</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Anda akan menghapus tim <strong x-text="'«' + hapusData.nama + '»'"></strong>
                        tahun <strong x-text="hapusData.tahun"></strong>.
                        <span x-show="hapusData.jumlah > 0" class="block mt-2 text-rose-600 font-semibold">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            Tim ini masih memiliki <strong x-text="hapusData.jumlah"></strong> anggota pada tahun tersebut.
                            Hapus anggota terlebih dahulu.
                        </span>
                        <span x-show="hapusData.jumlah == 0" class="block mt-2">
                            Tindakan ini tidak dapat dibatalkan.
                        </span>
                    </p>
                </div>
                <div class="flex items-center gap-3 w-full">
                    <button type="button" @click="modalHapus = false"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <form :action="'/admin/tim/' + hapusData.id" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" x-bind:disabled="hapusData.jumlah > 0"
                                class="w-full px-4 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Ya, Hapus Tim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Modal Salin Struktur Tim ─────────────────────────────────────── --}}
    <div x-show="modalSalin" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Salin Struktur Tim</h3>
                <button @click="modalSalin = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                <i class="fa-solid fa-circle-info mr-1"></i>
                Fitur ini menyalin seluruh susunan tim dan anggotanya dari <strong>Tahun Asal</strong> ke <strong>Tahun Tujuan</strong>. Anda bebas mengetikkan tahun berapa pun.
            </div>

            <form method="POST" action="{{ route('admin.tim.salin_tahun') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun Asal</label>
                        <input type="number" name="tahun_asal" list="listTahunAsal"
                               value="{{ $yearsWithTeams[0] ?? ($selectedTahun - 1) }}" min="2000" max="2100" required
                               placeholder="Misal: 2026"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <datalist id="listTahunAsal">
                            @foreach($yearsWithTeams as $yw)
                                <option value="{{ $yw }}">Tahun {{ $yw }} (Ada Tim)</option>
                            @endforeach
                        </datalist>
                        <p class="text-[10px] text-slate-400 mt-1">Sumber yang disalin.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun Tujuan</label>
                        <input type="number" name="tahun_tujuan" value="{{ $selectedTahun }}" min="2000" max="2100" required
                               placeholder="Misal: 2028"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <p class="text-[10px] text-slate-400 mt-1">Target tahun baru.</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalSalin = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                        <i class="fa-solid fa-copy"></i>
                        <span>Salin Struktur</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
