@extends('layouts.app')

@section('title', 'Kelola Pegawai')
@section('page_title', 'Kelola Pegawai BPS')

@section('content')
<div class="space-y-6" x-data="{
    deleteModal: false,
    deleteId: null,
    deleteName: '',
    deleteUsername: '',
    deleteRole: '',
    pilihMetodeModal: false,
    importModal: false,
    openDropdown: false,
    toggleModal: false,
    toggleId: null,
    toggleName: '',
    toggleIsActive: false,
    toggleFormAction: '',
    detailPelengkapModal: false,
    detailData: {},
    openDetail(data) {
        this.detailData = data;
        this.detailPelengkapModal = true;
    },
    confirmDelete(id, name, username, role) {
        this.deleteId = id;
        this.deleteName = name;
        this.deleteUsername = username;
        this.deleteRole = role;
        this.deleteModal = true;
    },
    confirmToggle(id, name, isActive, formAction) {
        this.toggleId = id;
        this.toggleName = name;
        this.toggleIsActive = isActive;
        this.toggleFormAction = formAction;
        this.toggleModal = true;
    }
}">

    <!-- Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-lg mt-0.5 flex-shrink-0"></i>
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs" id="import-error-alert">
            <p class="font-bold flex items-center gap-2 mb-2"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</p>
            @if(session('import_errors'))
                <ul class="list-disc pl-5 space-y-1 max-h-48 overflow-y-auto">
                    @foreach(session('import_errors') as $importErr)
                        <li>{{ $importErr }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <!-- Top Bar & Filters -->
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-900">Daftar Pegawai &amp; Role</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun, role, tim kerja, dan status aktif seluruh pegawai BPS Kabupaten Manggarai</p>
        </div>

        @if(Auth::user()->isAdmin())
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Tombol Unduh Excel Data Lengkap Pegawai -->
            <a href="{{ route('admin.pegawai.export') }}"
               id="btn-export-pegawai"
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shrink-0"
               title="Unduh seluruh data lengkap pegawai dalam format Excel (.xlsx)">
                <i class="fa-solid fa-file-excel"></i>
                <span>Unduh Excel</span>
            </a>

            <!-- Dropdown Pilihan Tambah Pegawai (Satu Pegawai atau Excel Banyak Pegawai) -->
            <div class="relative" @click.outside="openDropdown = false">
                <button @click="openDropdown = !openDropdown"
                        type="button"
                        id="btn-tambah-pegawai"
                        class="px-4 py-2.5 rounded-xl bg-bps-blue hover:bg-bps-light text-white text-xs font-bold transition flex items-center gap-2 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Tambah Pegawai Baru</span>
                    <i class="fa-solid fa-chevron-down text-[10px] ml-1 transition-transform duration-200" :class="openDropdown ? 'rotate-180' : ''"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="openDropdown"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                     class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200/90 p-2 z-50">

                    <!-- Pilihan 1: Satu Pegawai (Seperti Biasa) -->
                    <a href="{{ route('admin.pegawai.create') }}"
                       @click="openDropdown = false"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-bps-faint/60 transition group text-left">
                        <div class="w-10 h-10 rounded-xl bg-bps-faint text-bps-blue flex items-center justify-center flex-shrink-0 group-hover:bg-bps-blue group-hover:text-white transition">
                            <i class="fa-solid fa-user-pen text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-xs">Satu Pegawai (Formulir)</p>
                            <p class="text-[10px] text-slate-500 mt-0.5">Input formulir langsung seperti biasa (1 pegawai)</p>
                        </div>
                    </a>

                    <div class="my-1 border-t border-slate-100"></div>

                    <!-- Pilihan 2: Excel (Banyak Pegawai Sekaligus) -->
                    <button type="button"
                            @click="openDropdown = false; importModal = true"
                            class="w-full flex items-center gap-3 p-3 rounded-xl hover:bg-emerald-50 transition group text-left cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition">
                            <i class="fa-solid fa-file-excel text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-xs flex items-center gap-1.5">
                                <span>Banyak Pegawai Sekaligus</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-emerald-100 text-emerald-700">Excel</span>
                            </p>
                            <p class="text-[10px] text-slate-500 mt-0.5">Unduh template &amp; import data Excel sekaligus</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
        @else
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold border border-slate-200/80 shrink-0">
            <i class="fa-solid fa-eye text-bps-blue"></i> Mode Lihat Saja
        </span>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.pegawai.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, username, No HP, jabatan..." class="w-full text-xs font-semibold px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
            </div>

            <div class="w-40">
                <select name="role" onchange="this.form.submit()" class="w-full text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                    <option value="">Semua Role</option>
                    @if(Auth::user()->isAdmin())
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    @endif
                    <option value="kepala_bps" {{ request('role') === 'kepala_bps' ? 'selected' : '' }}>Kepala BPS</option>
                    <option value="ketua_tim" {{ request('role') === 'ketua_tim' ? 'selected' : '' }}>Ketua Tim</option>
                    <option value="pegawai" {{ request('role') === 'pegawai' ? 'selected' : '' }}>Anggota Tim</option>
                </select>
            </div>

            <div class="w-48">
                <select name="tim_id" onchange="this.form.submit()" class="w-full text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none cursor-pointer">
                    <option value="">Semua Tim</option>
                    @foreach($teams as $t)
                        <option value="{{ $t->id }}" {{ request('tim_id') == $t->id ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
            </button>

            @if(request()->hasAny(['search', 'role', 'tim_id', 'nip', 'jabatan', 'pendidikan', 'status', 'sort_by']))
                <a href="{{ route('admin.pegawai.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px] text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-extrabold uppercase text-slate-500 tracking-wider">
                    <tr>
                        <x-server-th label="Pegawai" sortKey="name" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="search" filterType="text" filterPlaceholder="Cari nama..." class="min-w-[240px]" />
                        <x-server-th label="NIP & Jabatan" sortKey="nip" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="nip" filterType="text" filterPlaceholder="Cari NIP..." class="min-w-[150px]" />
                        <x-server-th label="Role" sortKey="role" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="role" filterType="select" :filterOptions="Auth::user()->isAdmin() ? ['admin' => 'Administrator', 'kepala_bps' => 'Kepala BPS', 'ketua_tim' => 'Ketua Tim', 'pegawai' => 'Anggota Tim'] : ['kepala_bps' => 'Kepala BPS', 'ketua_tim' => 'Ketua Tim', 'pegawai' => 'Anggota Tim']" class="min-w-[110px]" />
                        <x-server-th label="Tim Kerja" sortKey="tim_kerja" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="tim_id" filterType="select" :filterOptions="$teams->pluck('nama_tim', 'id')->toArray()" class="min-w-[130px]" />
                        <x-server-th label="Pendidikan Terakhir" sortKey="pendidikan" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="pendidikan" filterType="select" :filterOptions="($pendidikans ?? collect())->mapWithKeys(fn($p) => [$p => $p])->toArray()" class="min-w-[110px]" />
                        <x-server-th label="Data Rekening" sortKey="rekening" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterType="none" class="min-w-[190px]" />
                        <x-server-th label="Keterangan Kendaraan" sortKey="kendaraan" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterType="none" class="min-w-[130px]" />
                        <x-server-th label="Status" sortKey="status" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="status" filterType="select" :filterOptions="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']" align="center" class="min-w-[85px]" />
                        @if(Auth::user()->isAdmin())
                        <th class="py-3.5 px-4 text-center min-w-[85px]">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pegawais as $p)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->avatar_url }}" alt="{{ $p->name }}" class="w-10 h-10 rounded-xl object-cover ring-1 ring-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 leading-snug">{{ $p->name }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">@ {{ $p->username }}</p>
                                        @if($p->no_hp || $p->no_whatsapp)
                                            <p class="text-[10px] text-emerald-600 font-medium flex items-center gap-1 mt-0.5" title="Nomor HP / WhatsApp">
                                                <i class="fa-solid fa-phone text-[9px]"></i>
                                                <span>{{ $p->no_hp ?? $p->no_whatsapp }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-mono text-slate-700 font-semibold">{{ $p->nip ?? '-' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $p->jabatan ?? '-' }} {{ $p->golongan ? '('.$p->golongan.')' : '' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider
                                    @if($p->role === 'admin') bg-purple-50 text-purple-700 border border-purple-200
                                    @elseif($p->role === 'kepala_bps') bg-rose-50 text-rose-700 border border-rose-200
                                    @elseif($p->role === 'ketua_tim' || $p->is_ketua_tim) bg-blue-50 text-bps-blue border border-blue-200
                                    @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                                    {{ $p->role_display }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($p->tim)
                                    <span class="font-bold text-slate-800">{{ $p->tim->nama_tim }}</span>
                                    @if($p->is_ketua_tim)
                                        <span class="ml-1 text-[10px] font-extrabold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">Ketua</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic">Belum ada tim</span>
                                @endif
                            </td>
                            <!-- Kolom 1: Pendidikan Terakhir -->
                            <td class="py-3.5 px-4">
                                @if($p->pendidikan_terakhir)
                                    <span class="font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg text-[11px] border border-slate-200/80">
                                        {{ $p->pendidikan_terakhir }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum diisi</span>
                                @endif
                            </td>
                            <!-- Kolom 2: Data Rekening -->
                            <td class="py-3.5 px-4">
                                @if($p->nomor_rekening || $p->nama_rekening || $p->nama_bank)
                                    <div class="flex items-center justify-between gap-2 max-w-[210px]">
                                        <div class="space-y-0.5 text-[11px] leading-tight text-slate-700 min-w-0">
                                            <p class="font-semibold text-slate-800 truncate" title="{{ $p->nama_bank ?? 'Bank' }}">
                                                <i class="fa-solid fa-building-columns text-[10px] text-slate-400 mr-1"></i>
                                                {{ $p->nama_bank ? (str_starts_with($p->nama_bank, 'Bank ') ? $p->nama_bank : 'Bank ' . $p->nama_bank) : 'Bank' }}
                                            </p>
                                            @if($p->nama_rekening)
                                                <p class="text-slate-600 truncate text-[10px]" title="Nama Pemilik: {{ $p->nama_rekening }}">
                                                    a.n. <span class="font-medium text-slate-800">{{ $p->nama_rekening }}</span>
                                                </p>
                                            @endif
                                            @if($p->nomor_rekening)
                                                <p class="font-mono text-[10px] text-slate-500" title="Nomor rekening disamarkan">
                                                    {{ $p->nomor_rekening_masked }}
                                                </p>
                                            @endif
                                        </div>
                                        <button type="button"
                                                @click="openDetail({{ json_encode([
                                                    'name' => $p->name,
                                                    'nip' => $p->nip ?? '-',
                                                    'jabatan' => $p->jabatan ?? '-',
                                                    'role' => $p->role_display,
                                                    'tim' => $p->tim ? $p->tim->nama_tim : 'Belum ada tim',
                                                    'pendidikan_terakhir' => $p->pendidikan_terakhir ?: 'Belum diisi',
                                                    'keterangan_kendaraan' => $p->keterangan_kendaraan ?: 'Belum diisi',
                                                    'nomor_rekening' => $p->nomor_rekening ?: 'Belum diisi',
                                                    'nama_rekening' => $p->nama_rekening ?: 'Belum diisi',
                                                    'nama_bank' => $p->nama_bank ?: 'Belum diisi',
                                                    'avatar_url' => $p->avatar_url,
                                                ]) }})"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-bps-blue hover:bg-blue-50 transition shrink-0 cursor-pointer"
                                                title="Lihat Detail Lengkap Rekening & Data Pelengkap">
                                            <i class="fa-solid fa-circle-info text-base text-bps-blue"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum diisi</span>
                                @endif
                            </td>
                            <!-- Kolom 3: Keterangan Kendaraan -->
                            <td class="py-3.5 px-4">
                                @if($p->keterangan_kendaraan)
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-700 max-w-[150px] truncate" title="{{ $p->keterangan_kendaraan }}">
                                        @if(stripos($p->keterangan_kendaraan, 'motor') !== false)
                                            <i class="fa-solid fa-motorcycle text-slate-400 shrink-0"></i>
                                        @elseif(stripos($p->keterangan_kendaraan, 'mobil') !== false)
                                            <i class="fa-solid fa-car text-slate-400 shrink-0"></i>
                                        @else
                                            <i class="fa-solid fa-shield-halved text-slate-400 shrink-0"></i>
                                        @endif
                                        <span class="font-medium text-slate-800 truncate">{{ $p->keterangan_kendaraan }}</span>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Belum diisi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-600 border border-red-200' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            @if(Auth::user()->isAdmin())
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.pegawai.edit', $p->id) }}" class="p-2 rounded-lg text-slate-500 hover:text-bps-blue hover:bg-bps-faint transition" title="Edit Pegawai">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    @if($p->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.pegawai.toggle', $p->id) }}"
                                              x-ref="toggleForm{{ $p->id }}"
                                              id="toggle-form-{{ $p->id }}">
                                            @csrf
                                            <button type="button"
                                                @click="confirmToggle({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->is_active ? 'true' : 'false' }}, '{{ route('admin.pegawai.toggle', $p->id) }}')"
                                                class="p-2 rounded-lg {{ $p->is_active ? 'text-amber-500 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }} transition cursor-pointer"
                                                title="{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fa-solid {{ $p->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </form>

                                        <button type="button"
                                            @click="confirmDelete({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ addslashes($p->username) }}', '{{ addslashes($p->role_display) }}')"
                                            class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition"
                                            title="Hapus Pegawai">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->isAdmin() ? 9 : 8 }}" class="py-8 text-center text-slate-400 text-xs">
                                Tidak ada data pegawai yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pegawais->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pegawais->withQueryString()->links() }}
            </div>
        @endif
    </div>

    @if(Auth::user()->isAdmin())
    <!-- Modal Konfirmasi Toggle Status Pegawai -->
    <div x-show="toggleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">

            {{-- Icon --}}
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl mx-auto shadow-inner"
                 :class="toggleIsActive ? 'bg-amber-50 text-amber-500' : 'bg-emerald-50 text-emerald-600'">
                <i class="fa-solid" :class="toggleIsActive ? 'fa-ban' : 'fa-circle-check'"></i>
            </div>

            {{-- Judul & Deskripsi --}}
            <div class="text-center space-y-2">
                <h3 class="text-lg font-black text-slate-900"
                    x-text="toggleIsActive ? 'Nonaktifkan Pegawai?' : 'Aktifkan Pegawai?'"></h3>
                <p class="text-xs text-slate-500">
                    <span x-text="toggleIsActive ? 'Anda akan menonaktifkan akun pegawai berikut:' : 'Anda akan mengaktifkan kembali akun pegawai berikut:'"></span>
                </p>

                {{-- Info Pegawai --}}
                <div class="p-3 rounded-2xl border text-left mt-2"
                     :class="toggleIsActive ? 'bg-amber-50/60 border-amber-200/80' : 'bg-emerald-50/60 border-emerald-200/80'">
                    <p class="text-xs font-bold text-slate-900" x-text="toggleName"></p>
                    <p class="text-[11px] mt-1"
                       :class="toggleIsActive ? 'text-amber-700' : 'text-emerald-700'"
                       x-text="toggleIsActive ? 'Pegawai tidak akan bisa login setelah dinonaktifkan.' : 'Pegawai dapat login kembali setelah diaktifkan.'"></p>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-1 flex items-center justify-end gap-2.5">
                <button type="button" @click="toggleModal = false"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    <i class="fa-solid fa-xmark mr-1"></i> Tidak, Batal
                </button>
                <button type="button"
                        @click="toggleModal = false; $nextTick(() => { document.getElementById('toggle-form-' + toggleId).submit(); })"
                        class="px-5 py-2.5 rounded-xl text-white text-xs font-bold transition shadow-md flex items-center gap-1.5 cursor-pointer"
                        :class="toggleIsActive ? 'bg-amber-500 hover:bg-amber-600 shadow-amber-500/20' : 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20'">
                    <i class="fa-solid" :class="toggleIsActive ? 'fa-ban' : 'fa-circle-check'"></i>
                    <span x-text="toggleIsActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus User -->
    <div x-show="deleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div class="text-center space-y-1.5">
                <h3 class="text-lg font-black text-slate-900">Konfirmasi Hapus User</h3>
                <p class="text-xs text-slate-500">
                    Apakah Anda yakin ingin menghapus akun pegawai berikut?
                </p>
                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200/80 text-left mt-3">
                    <p class="text-xs font-bold text-slate-900" x-text="deleteName"></p>
                    <p class="text-[11px] text-slate-500 font-mono mt-0.5" x-text="'@' + deleteUsername"></p>
                    <span class="inline-block mt-1.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200" x-text="deleteRole"></span>
                </div>
                <div class="p-3 bg-amber-50/70 border border-amber-200/70 rounded-xl text-left mt-2 space-y-1">
                    <p class="text-[11px] text-amber-800 font-bold flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-exclamation"></i> Dampak Penghapusan User:
                    </p>
                    <ul class="text-[11px] text-amber-700 list-disc list-inside space-y-0.5 pl-1">
                        <li>Akun login &amp; sesi aktif user akan langsung dihapus.</li>
                        <li>User ini tidak akan dapat login lagi ke dalam sistem.</li>
                        <li>Data pekerjaan khusus pegawai ini akan dibersihkan.</li>
                    </ul>
                </div>
            </div>

            <form :action="'{{ url('admin/pegawai') }}/' + deleteId" method="POST" class="pt-2 flex items-center justify-end gap-2.5">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-md shadow-rose-600/20 flex items-center gap-1.5">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Ya, Hapus User</span>
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL: PILIH METODE TAMBAH PEGAWAI ==================== --}}
    <div x-show="pilihMetodeModal" x-cloak style="display:none;"
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div
             x-show="pilihMetodeModal" x-transition.duration.300ms
             class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">

            {{-- Header Modal --}}
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-bps-blue/5 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-bps-faint text-bps-blue flex items-center justify-center">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Tambah Pegawai Baru</h3>
                        <p class="text-[10px] text-slate-500">Pilih metode penambahan pegawai</p>
                    </div>
                </div>
                <button @click="pilihMetodeModal = false" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 space-y-3">
                {{-- Opsi 1: Satu Pegawai (Formulir Web) --}}
                <a href="{{ route('admin.pegawai.create') }}"
                   class="w-full flex items-center gap-4 p-4 rounded-xl border-2 border-slate-200 hover:border-bps-blue hover:bg-bps-faint/50 transition-all duration-200 text-left group">
                    <div class="w-12 h-12 rounded-xl bg-bps-faint group-hover:bg-bps-blue/10 flex items-center justify-center flex-shrink-0 transition-colors">
                        <i class="fa-solid fa-user-pen text-bps-blue text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800 text-sm">Satu Pegawai (Formulir Web)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Tambahkan satu pegawai melalui formulir isian langsung</p>
                    </div>
                    <i class="fa-solid fa-chevron-right text-slate-300 group-hover:text-bps-blue ml-auto transition-colors"></i>
                </a>

                {{-- Opsi 2: Banyak Pegawai Sekaligus via Excel --}}
                <button @click="pilihMetodeModal = false; importModal = true"
                        class="w-full flex items-center gap-4 p-4 rounded-xl border-2 border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition-all duration-200 text-left group">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 group-hover:bg-emerald-100 flex items-center justify-center flex-shrink-0 transition-colors">
                        <i class="fa-solid fa-file-excel text-emerald-600 text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800 text-sm">Banyak Pegawai Sekaligus (Excel)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Unduh template, isi data banyak pegawai, lalu unggah sekaligus</p>
                    </div>
                    <i class="fa-solid fa-chevron-right text-slate-300 group-hover:text-emerald-500 ml-auto transition-colors"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL: IMPORT EXCEL PEGAWAI ==================== --}}
    <div x-show="importModal" x-cloak style="display:none;"
         class="fixed inset-0 z-[60] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div
             x-show="importModal" x-transition.duration.300ms
             class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

            {{-- Header Modal Import --}}
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-file-excel text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Import Banyak Pegawai via Excel</h3>
                        <p class="text-[10px] text-slate-500">Tambahkan banyak pegawai sekaligus</p>
                    </div>
                </div>
                <button @click="importModal = false" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 space-y-5">

                {{-- Langkah 1: Unduh Template --}}
                <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-bps-blue text-white flex items-center justify-center flex-shrink-0 text-xs font-bold">1</div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800 text-sm mb-1">Unduh Template Excel</p>
                        <p class="text-[11px] text-slate-500 mb-3">Unduh template terlebih dahulu. Template berisi kolom: <strong>Nama &amp; Gelar, Username, Password, Tim Kerja, NIP, Email, No. Handphone / WhatsApp, Jabatan, Golongan, Role, Status Akun</strong>. Isi mulai baris ke-4.</p>
                        <a href="{{ route('admin.pegawai.template') }}" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition-all">
                            <i class="fa-solid fa-download"></i> Unduh Template (.xlsx)
                        </a>
                    </div>
                </div>

                {{-- Langkah 2: Upload Excel --}}
                <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-bps-blue text-white flex items-center justify-center flex-shrink-0 text-xs font-bold">2</div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800 text-sm mb-1">Unggah File yang Sudah Diisi</p>
                        <form method="POST" action="{{ route('admin.pegawai.import') }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1.5">Pilih File (.xlsx / .xls, maks. 5MB)</label>
                                <input type="file" name="file_excel" accept=".xlsx,.xls" required
                                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-bps-faint file:text-bps-blue hover:file:bg-bps-blue hover:file:text-white file:transition-colors cursor-pointer border border-slate-200 rounded-lg py-1.5 bg-white">
                            </div>
                            <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-[11px] text-amber-700 space-y-1">
                                <p class="font-bold flex items-center gap-1.5"><i class="fa-solid fa-triangle-exclamation"></i> Perhatian:</p>
                                <ul class="list-disc pl-4 space-y-0.5">
                                    <li>Gunakan hanya template resmi yang diunduh dari sistem ini.</li>
                                    <li>Kolom Tim, Role, dan Status Akun wajib diisi dari opsi dropdown di template.</li>
                                    <li>Username dan Email harus unik (belum terdaftar di sistem).</li>
                                    <li>Baris contoh (baris 4) akan dilewati otomatis jika tidak diubah.</li>
                                </ul>
                            </div>
                            <div class="flex justify-end gap-2 pt-1">
                                <button type="button" @click="importModal = false"
                                        class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">Batal</button>
                                <button type="submit"
                                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-xl text-xs font-bold text-white shadow-sm flex items-center gap-2 transition-colors">
                                    <i class="fa-solid fa-upload"></i> Import Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endif

    <!-- Modal Detail Data Pelengkap Pegawai -->
    <div x-show="detailPelengkapModal" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div
             x-show="detailPelengkapModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-5">

            {{-- Header Modal --}}
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <img :src="detailData.avatar_url" :alt="detailData.name" class="w-11 h-11 rounded-2xl object-cover ring-2 ring-bps-blue/20">
                    <div>
                        <h3 class="text-sm font-black text-slate-900" x-text="detailData.name"></h3>
                        <p class="text-[11px] text-slate-400">
                            NIP: <span class="font-mono font-semibold text-slate-600" x-text="detailData.nip"></span> • <span x-text="detailData.jabatan"></span>
                        </p>
                    </div>
                </div>
                <button type="button" @click="detailPelengkapModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            {{-- Detail Cards --}}
            <div class="space-y-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Pendidikan Terakhir --}}
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider block mb-1">
                            <i class="fa-solid fa-graduation-cap mr-1 text-bps-blue"></i> Pendidikan Terakhir
                        </span>
                        <p class="text-xs font-bold text-slate-800" x-text="detailData.pendidikan_terakhir"></p>
                    </div>

                    {{-- Keterangan Kendaraan --}}
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider block mb-1">
                            <i class="fa-solid fa-motorcycle mr-1 text-emerald-600"></i> Keterangan Kendaraan
                        </span>
                        <p class="text-xs font-bold text-slate-800" x-text="detailData.keterangan_kendaraan"></p>
                    </div>
                </div>

                {{-- Informasi Rekening Bank (Dalam Box Khusus Terlindungi) --}}
                <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-50/70 to-indigo-50/70 border border-blue-100 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-blue-100/80">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-bps-blue text-white flex items-center justify-center text-[11px]">
                                <i class="fa-solid fa-credit-card"></i>
                            </span>
                            <span class="text-xs font-bold text-slate-800">Data Rekening Bank</span>
                        </div>
                        <span class="text-[10px] font-semibold text-bps-blue px-2 py-0.5 rounded-full bg-white/80 border border-blue-100">
                            Administrasi Pegawai
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider block mb-0.5">Nama Bank</span>
                            <p class="text-xs font-black text-slate-900" x-text="detailData.nama_bank"></p>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider block mb-0.5">Nama Pemilik Rekening</span>
                            <p class="text-xs font-bold text-slate-900" x-text="detailData.nama_rekening"></p>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-blue-100/60" x-data="{ copied: false }">
                        <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider block mb-1">Nomor Rekening</span>
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-blue-200">
                            <span class="font-mono text-sm font-black text-slate-900 tracking-wider select-all" x-text="detailData.nomor_rekening"></span>
                            <button type="button"
                                    x-show="detailData.nomor_rekening && detailData.nomor_rekening !== 'Belum diisi'"
                                    @click="navigator.clipboard.writeText(detailData.nomor_rekening); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-bps-blue hover:text-white text-[11px] font-bold text-slate-700 transition flex items-center gap-1.5 cursor-pointer">
                                <i class="fa-solid" :class="copied ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Modal --}}
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                <button type="button" @click="detailPelengkapModal = false"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
