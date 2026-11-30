@extends('layouts.app')

@section('title', 'Kelola Tim BPS')
@section('page_title', 'Kelola Tim Kerja BPS')

@section('content')
<div class="space-y-6"
     x-data="{
         modalTambah: false,
         modalEdit: false,
         modalHapus: false,
         modalSalin: false,
         modalAnggota: false,
         editData: {},
         hapusData: {},
         anggotaData: {},
         anggotaList: []
     }">

    {{-- ── Header: Filter Tahun + Tombol ──────────────────────────────────── --}}
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-black text-slate-900">Manajemen Tim Kerja BPS Manggarai</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola divisi, nama tim kerja, serta penetapan Ketua Tim per tahun</p>
            </div>
            <div class="flex items-center gap-2 shrink-0 flex-wrap">
                {{-- Selector Tahun --}}
                <form method="GET" action="{{ route('admin.tim.index') }}" class="flex items-center gap-2">
                    <select name="tahun" onchange="this.form.submit()"
                            class="text-xs font-bold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-white text-slate-800">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $yr == $selectedTahun ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                </form>

                {{-- Tombol Salin Tahun (hanya jika ada tahun sebelumnya) --}}
                @if($hasPreviousYear && $teams->isEmpty())
                    <button @click="modalSalin = true"
                            class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-copy"></i>
                        <span>Salin dari {{ $selectedTahun - 1 }}</span>
                    </button>
                @elseif($hasPreviousYear)
                    <button @click="modalSalin = true"
                            class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-copy"></i>
                        <span>Salin Struktur</span>
                    </button>
                @endif

                <button @click="modalTambah = true"
                        class="px-4 py-2.5 rounded-xl bg-bps-blue hover:bg-bps-light text-white text-xs font-bold transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Tim {{ $selectedTahun }}</span>
                </button>
            </div>
        </div>

        {{-- Info banner tahun kosong --}}
        @if($teams->isEmpty())
            <div class="mt-4 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center gap-3">
                <i class="fa-solid fa-circle-info text-amber-500 text-lg shrink-0"></i>
                <div>
                    <p class="text-xs font-bold text-amber-800">Belum ada tim untuk tahun {{ $selectedTahun }}</p>
                    <p class="text-xs text-amber-700 mt-0.5">
                        @if($hasPreviousYear)
                            Gunakan tombol <strong>Salin dari {{ $selectedTahun - 1 }}</strong> untuk menyalin struktur tim tahun lalu, atau klik <strong>Tambah Tim</strong> untuk membuat tim baru.
                        @else
                            Klik <strong>Tambah Tim</strong> untuk mulai membuat struktur tim tahun {{ $selectedTahun }}.
                        @endif
                    </p>
                </div>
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
                            {{-- Tombol Kelola Anggota --}}
                            <a href="{{ route('admin.tim.anggota', ['id' => $tim->id, 'tahun' => $selectedTahun]) }}"
                               class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-50 transition" title="Kelola Anggota">
                                <i class="fa-solid fa-users text-sm"></i>
                            </a>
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
                        <i class="fa-solid fa-calendar-days text-slate-300"></i>
                        Tahun {{ $tim->tahun }}
                    </span>
                    <a href="{{ route('admin.tim.anggota', ['id' => $tim->id, 'tahun' => $selectedTahun]) }}"
                       class="px-2.5 py-0.5 rounded-full bg-slate-100 font-bold text-slate-800 hover:bg-bps-blue hover:text-white transition">
                        {{ $tim->jumlah_anggota ?? 0 }} Anggota
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    @endunless

    {{-- ── Modal Tambah Tim ─────────────────────────────────────────────── --}}
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalTambah = false" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tambah Tim Kerja — Tahun {{ $selectedTahun }}</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('admin.tim.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $selectedTahun }}">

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

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ketua Tim</label>
                    <select name="ketua_id" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Tentukan Nanti --</option>
                        @foreach($ketuaCandidates as $kc)
                            <option value="{{ $kc->id }}">{{ $kc->name }} ({{ $kc->nip ?? '-' }})</option>
                        @endforeach
                    </select>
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
        <div @click.outside="modalEdit = false" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Perbarui Tim Kerja</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tahun: <span x-text="editData.tahun" class="font-bold text-slate-600"></span></p>
                </div>
                <button @click="modalEdit = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" :action="'/admin/tim/' + editData.id + '/update'" class="space-y-4">
                @csrf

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

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ketua Tim</label>
                    <select name="ketua_id" x-model="editData.ketua_id"
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Kosongkan / Tanpa Ketua --</option>
                        @foreach($ketuaCandidates as $kc)
                            <option value="{{ $kc->id }}">{{ $kc->name }} ({{ $kc->nip ?? '-' }})</option>
                        @endforeach
                    </select>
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
        <div @click.outside="modalHapus = false" class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100">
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
                            Tim ini masih memiliki <strong x-text="hapusData.jumlah"></strong> anggota.
                            Hapus atau pindahkan anggota terlebih dahulu.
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
        <div @click.outside="modalSalin = false" class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Salin Struktur Tim</h3>
                <button @click="modalSalin = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                <i class="fa-solid fa-circle-info mr-1"></i>
                Fitur ini akan menyalin seluruh tim aktif dari tahun sebelumnya ke tahun tujuan.
                Perubahan pada tim yang disalin <strong>tidak akan</strong> mempengaruhi data tahun asal.
            </div>

            <form method="POST" action="{{ route('admin.tim.salin_tahun') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun Asal</label>
                        <select name="tahun_asal" class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                            @foreach($availableYears as $yr)
                                @if($yr !== $selectedTahun)
                                    <option value="{{ $yr }}" {{ $yr == ($selectedTahun - 1) ? 'selected' : '' }}>{{ $yr }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun Tujuan</label>
                        <input type="number" name="tahun_tujuan" value="{{ $selectedTahun }}" min="2020" max="2099"
                               class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalSalin = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm">
                        <i class="fa-solid fa-copy mr-1"></i> Salin Struktur
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
