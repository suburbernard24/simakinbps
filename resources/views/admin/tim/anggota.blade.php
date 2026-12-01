@extends('layouts.app')

@section('title', 'Anggota Tim ' . $tim->nama_tim)
@section('page_title', 'Kelola Anggota Tim Kerja')

@section('content')
<div class="space-y-6" x-data="{ modalTambah: false }">

    {{-- Breadcrumb & Header --}}
    <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.tim.index', ['tahun' => $tahun]) }}" class="hover:text-bps-blue flex items-center gap-1 font-semibold">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Tim
                </a>
                <span>•</span>
                <span class="font-bold text-slate-700">Tahun {{ $tahun }}</span>
            </div>
            <h2 class="text-lg font-black text-slate-900">
                Anggota Tim: {{ $tim->nama_tim }}
                <span class="text-xs font-bold px-2.5 py-1 rounded-xl bg-indigo-50 text-indigo-700 uppercase ml-2">
                    {{ $tim->singkatan ?? 'Tim' }}
                </span>
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur ketua dan anggota tim yang bertugas pada tahun {{ $tahun }}.</p>
        </div>
        @if(Auth::user()->isAdmin())
        <button @click="modalTambah = true"
                class="px-4 py-2.5 rounded-xl bg-bps-blue hover:bg-bps-light text-white text-xs font-bold transition flex items-center gap-2 shadow-sm shrink-0">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Anggota</span>
        </button>
        @else
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold border border-slate-200/80 shrink-0">
            <i class="fa-solid fa-eye text-bps-blue"></i> Mode Lihat Saja
        </span>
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

    {{-- Tabel Anggota --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-800">Daftar Pegawai dalam Tim (Tahun {{ $tahun }})</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-xs font-bold text-slate-700">
                    {{ $anggota->count() }} Orang
                </span>
            </div>
        </div>

        @if($anggota->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <i class="fa-solid fa-users text-4xl mb-3 text-slate-300"></i>
                <p class="text-sm font-bold text-slate-600">Belum ada anggota di tim ini untuk tahun {{ $tahun }}</p>
                <p class="text-xs text-slate-400 mt-1">Klik tombol "Tambah Anggota" di atas untuk memasukkan pegawai ke tim ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                            <th class="py-3.5 px-6">No</th>
                            <th class="py-3.5 px-6">Nama Pegawai</th>
                            <th class="py-3.5 px-6">NIP</th>
                            <th class="py-3.5 px-6">Jabatan / Role Tim</th>
                            @if(Auth::user()->isAdmin())
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($anggota as $index => $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-6 font-bold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->user->avatar_url }}" alt="{{ $item->user->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $item->user->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $item->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-6 font-mono text-slate-500">{{ $item->user->nip ?? '-' }}</td>
                                <td class="py-3.5 px-6">
                                    @if($item->role_dalam_tim === 'ketua')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-blue-50 text-bps-blue font-bold text-[11px]">
                                            <i class="fa-solid fa-crown text-[10px]"></i> Ketua Tim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                            <i class="fa-solid fa-user text-[10px]"></i> Anggota Tim
                                        </span>
                                    @endif
                                </td>
                                @if(Auth::user()->isAdmin())
                                <td class="py-3.5 px-6 text-right">
                                    <form method="POST" action="{{ route('admin.tim.anggota.update', ['id' => $tim->id]) }}" onsubmit="return confirm('Hapus {{ addslashes($item->user->name) }} dari tim {{ addslashes($tim->nama_tim) }} tahun {{ $tahun }}?');">
                                        @csrf
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        <input type="hidden" name="user_id" value="{{ $item->user_id }}">
                                        <input type="hidden" name="role_dalam_tim" value="{{ $item->role_dalam_tim }}">
                                        <input type="hidden" name="action" value="hapus">
                                        <button type="submit" class="p-2 rounded-xl text-rose-500 hover:bg-rose-50 transition" title="Hapus dari Tim">
                                            <i class="fa-solid fa-user-minus"></i>
                                        </button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if(Auth::user()->isAdmin())
    {{-- Modal Tambah Anggota --}}
    <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.outside="modalTambah = false" class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Tambah Anggota ke Tim</h3>
                <button @click="modalTambah = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <form method="POST" action="{{ route('admin.tim.anggota.update', ['id' => $tim->id]) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="action" value="tambah">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih Pegawai <span class="text-rose-500">*</span></label>
                    <select name="user_id" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="">-- Pilih Pegawai --</option>
                        @php
                            $existingUserIds = $anggota->pluck('user_id')->toArray();
                        @endphp
                        @foreach($allPegawai as $p)
                            <option value="{{ $p->id }}" {{ in_array($p->id, $existingUserIds) ? 'disabled' : '' }}>
                                {{ $p->name }} ({{ $p->nip ?? '-' }}) {{ in_array($p->id, $existingUserIds) ? '- [Sudah Ada]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Peran dalam Tim <span class="text-rose-500">*</span></label>
                    <select name="role_dalam_tim" required class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        <option value="anggota">Anggota Tim</option>
                        <option value="ketua">Ketua Tim</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" @click="modalTambah = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-bps-blue text-white text-xs font-bold shadow-sm">Tambahkan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
