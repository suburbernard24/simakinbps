@extends('layouts.app')

@section('title', 'Kelola Konsultasi Q&A')
@section('page-title', 'Konsultasi Q&A (NATAS)')

@section('content')
<div class="space-y-6" x-data="{ modalJawab: false, selectedId: null, selectedJudul: '', selectedIsi: '' }">
    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Front Office · NATAS BPS Manggarai</span>
            <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Kelola Pertanyaan Konsultasi (Q&amp;A)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Jawab pertanyaan statistik dari pengunjung portal NATAS secara resmi.</p>
        </div>
        <a href="{{ route('konsultasi.index') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Lihat Forum Q&amp;A Publik</span>
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-xs font-semibold text-emerald-800 flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats & Filter -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('admin.konsultasi.index', ['status' => 'all']) }}" class="bg-white rounded-2xl border p-4 transition {{ $status === 'all' ? 'border-blue-500 ring-1 ring-blue-200' : 'border-slate-200 hover:border-slate-300' }}">
            <div class="text-xs text-slate-500 font-semibold">Total Pertanyaan</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </a>
        <a href="{{ route('admin.konsultasi.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border p-4 transition {{ $status === 'pending' ? 'border-amber-500 ring-1 ring-amber-200' : 'border-slate-200 hover:border-slate-300' }}">
            <div class="text-xs text-amber-700 font-semibold">Menunggu Jawaban Admin</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
        </a>
        <a href="{{ route('admin.konsultasi.index', ['status' => 'resolved']) }}" class="bg-white rounded-2xl border p-4 transition {{ $status === 'resolved' ? 'border-emerald-500 ring-1 ring-emerald-200' : 'border-slate-200 hover:border-slate-300' }}">
            <div class="text-xs text-emerald-700 font-semibold">Sudah Dijawab</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['resolved'] }}</div>
        </a>
    </div>

    <!-- Questions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="p-4 w-12 text-center">No</th>
                        <x-server-th label="Pertanyaan" sortKey="judul" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="search" filterType="text" filterPlaceholder="Cari pertanyaan..." class="min-w-[280px]" />
                        <x-server-th label="Penanya" sortKey="penanya" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="kategori" filterType="select" :filterOptions="collect($kategoriList ?? [])->mapWithKeys(fn($k) => [$k => $k])->toArray()" />
                        <x-server-th label="Status" sortKey="status" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="status" filterType="select" :filterOptions="['pending' => 'Menunggu', 'resolved' => 'Terjawab']" align="center" />
                        <x-server-th label="Tampil di FE" sortKey="published" :currentSortBy="$sortBy ?? null" :currentSortDir="$sortDir ?? null" filterName="published" filterType="select" :filterOptions="['1' => 'Publik', '0' => 'Sembunyi']" align="center" />
                        <th class="p-4 text-center w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($questions as $idx => $q)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-4 text-center font-semibold text-slate-500">{{ $questions->firstItem() + $idx }}</td>
                            <td class="p-4 space-y-1">
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $q->kategori }}</span>
                                <div class="font-bold text-slate-900">{{ $q->judul }}</div>
                                <p class="text-[11px] text-slate-500 line-clamp-2">{{ $q->isi }}</p>
                                @if($q->answers->isNotEmpty())
                                    <div class="mt-2 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900">
                                        <span class="font-bold">Jawaban Admin ({{ $q->answers->first()->penjawab_nama }}):</span>
                                        {{ \Illuminate\Support\Str::limit($q->answers->first()->isi, 140) }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-slate-800">{{ $q->penanya_nama }}</div>
                                @if($q->penanya_instansi)
                                    <div class="text-[11px] text-slate-500">{{ $q->penanya_instansi }}</div>
                                @endif
                                @if($q->penanya_kontak)
                                    <div class="text-[11px] text-blue-600">{{ $q->penanya_kontak }}</div>
                                @endif
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $q->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="p-4 text-center">
                                @if($q->is_resolved)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Terjawab</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($q->is_published)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Ditampilkan</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.konsultasi.toggle_publish', $q->id) }}">
                                        @csrf
                                        <button type="submit" title="{{ $q->is_published ? 'Sembunyikan dari publik' : 'Tampilkan ke publik' }}"
                                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $q->is_published ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                            {{ $q->is_published ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>
                                    <button type="button"
                                        @click="selectedId = {{ $q->id }}; selectedJudul = '{{ addslashes($q->judul) }}'; selectedIsi = `{{ str_replace(['`', '$'], ['\`', '\$'], $q->isi) }}`; modalJawab = true"
                                        class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition">
                                        {{ $q->is_resolved ? 'Tambah Jawaban' : 'Jawab' }}
                                    </button>
                                    <form method="POST" action="{{ route('admin.konsultasi.destroy', $q->id) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Pertanyaan" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada pertanyaan konsultasi masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($questions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $questions->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Jawab Pertanyaan -->
    <div x-show="modalJawab" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900">Jawab Pertanyaan Konsultasi</h3>
                <button type="button" @click="modalJawab = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>

            <div class="bg-slate-50 rounded-2xl p-4 space-y-1 border border-slate-200">
                <div class="text-xs font-bold text-slate-900" x-text="selectedJudul"></div>
                <div class="text-xs text-slate-600 whitespace-pre-line" x-text="selectedIsi"></div>
            </div>

            <form method="POST" :action="`/admin/konsultasi/${selectedId}/jawab`" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jawaban Resmi Admin *</label>
                    <textarea name="isi" rows="5" required placeholder="Tuliskan jawaban resmi dari BPS Kabupaten Manggarai..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalJawab = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow">Kirim Jawaban Resmi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
