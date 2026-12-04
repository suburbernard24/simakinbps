<!-- BEGIN: PublikasiSection -->
@php
    \App\Models\Publikasi::seedDefaultsIfEmpty();
    \App\Models\PublikasiTabel::seedDefaultsIfEmpty();

    $publikasiList = \App\Models\Publikasi::with('tabels')
        ->where('is_active', true)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();
@endphp
<section class="py-14 sm:py-18 bg-white border-b border-slate-200" data-purpose="publications" id="publikasi">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <p class="text-xs font-semibold text-[#1E5B91] mb-1.5">
                    Katalog Resmi BPS
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#123B63] tracking-tight">
                    Publikasi Statistik Terkini
                </h1>
                <p class="text-slate-600 text-xs sm:text-sm mt-1.5 max-w-2xl leading-relaxed">
                    Koleksi publikasi resmi Badan Pusat Statistik Kabupaten Manggarai dengan akses tabel dinamis.
                </p>
            </div>
        </div>

        <!-- Categories Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2 mb-8 pb-4 border-b border-slate-200">
            <button type="button" onclick="filterPubCategory('semua', this)" class="pub-filter-btn px-4 py-2 min-h-[40px] rounded-md text-xs font-semibold bg-[#123B63] text-white transition-colors">Semua Publikasi</button>
            <button type="button" onclick="filterPubCategory('dda', this)" class="pub-filter-btn px-4 py-2 min-h-[40px] rounded-md text-xs font-medium bg-white border border-slate-200 text-slate-700 hover:bg-[#F4F7FA] transition-colors">Tahunan (DDA)</button>
            <button type="button" onclick="filterPubCategory('statda', this)" class="pub-filter-btn px-4 py-2 min-h-[40px] rounded-md text-xs font-medium bg-white border border-slate-200 text-slate-700 hover:bg-[#F4F7FA] transition-colors">Statistik Daerah</button>
            <button type="button" onclick="filterPubCategory('pdrb', this)" class="pub-filter-btn px-4 py-2 min-h-[40px] rounded-md text-xs font-medium bg-white border border-slate-200 text-slate-700 hover:bg-[#F4F7FA] transition-colors">PDRB &amp; Ekonomi</button>
        </div>

        <!-- Publication Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($publikasiList as $pub)
                <article class="pub-card-item pub-cat-{{ strtolower($pub->kategori ?? 'dda') }} bg-white rounded-lg border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-[#1E5B91] transition-colors">
                    <div>
                        <!-- Catalog Header Band -->
                        <div class="p-5 bg-[#123B63] text-white">
                            <div class="flex items-center justify-end text-[11px] text-slate-300 mb-3">
                                <span class="tabular-nums">{{ $pub->katalog ?: 'BPS Manggarai' }}</span>
                            </div>
                            <h2 class="font-bold text-base leading-snug text-white">
                                {{ $pub->judul }}
                            </h2>
                            @if($pub->sub_judul)
                                <p class="text-xs text-slate-300 mt-1">{{ $pub->sub_judul }}</p>
                            @endif
                        </div>

                        <!-- Content Details -->
                        <div class="p-5">
                            @if($pub->tanggal_rilis)
                                <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                                    <span class="font-medium text-slate-600">{{ $pub->tanggal_rilis }}</span>
                                </div>
                            @endif
                            @if($pub->deskripsi)
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $pub->deskripsi }}
                                </p>
                            @endif

                            <!-- Included Tables Snippet -->
                            <div class="mt-4 bg-[#F4F7FA] p-3.5 rounded-md border border-slate-200 text-xs">
                                <span class="font-semibold text-[#123B63] block mb-2">
                                    {{ $pub->daftar_tabel_label ?: 'Daftar Tabel Publikasi' }}
                                </span>
                                <ul class="space-y-1.5 text-slate-600 text-[11px]">
                                    @forelse($pub->tabels->take(5) as $tbl)
                                        <li class="flex items-center justify-between gap-2">
                                            <span class="truncate">{{ $tbl->judul }}</span>
                                            @if($tbl->sudah_muncul && $tbl->link_url)
                                                <a class="text-[#1E5B91] font-semibold hover:underline shrink-0" href="{{ $tbl->link_url }}" target="_blank" rel="noopener noreferrer">Unduh XLS</a>
                                            @else
                                                <span class="text-slate-400 shrink-0">-</span>
                                            @endif
                                        </li>
                                    @empty
                                        <li class="text-slate-400">Belum ada tabel terdaftar.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Actions -->
                    <div class="p-5 pt-0 flex items-center gap-2">
                        <a class="flex-1 py-2.5 px-3 min-h-[40px] rounded-md bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold text-center transition-colors flex items-center justify-center gap-1.5" href="{{ route('publikasi.tabel', $pub->slug) }}">
                            <span>Lihat Tabel Dinamis</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full p-8 text-center text-xs text-slate-500 bg-[#F4F7FA] rounded-xl border border-slate-200">
                    Belum ada publikasi aktif.
                </div>
            @endforelse
        </div>
    </div>
</section>
<!-- END: PublikasiSection -->
