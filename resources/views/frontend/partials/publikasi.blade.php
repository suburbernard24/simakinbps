<!-- BEGIN: PublikasiSection -->
@php
    \App\Models\Publikasi::seedDefaultsIfEmpty();
    \App\Models\PublikasiTabel::seedDefaultsIfEmpty();

    $publikasiList = \App\Models\Publikasi::with('tabels')
        ->where('is_active', true)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    $kategoriLabels = [
        'dda'    => 'Tahunan/Annually',
        'statda' => 'Statistik Daerah',
        'pdrb'   => 'PDRB & Ekonomi',
    ];

    $detectedYears = $publikasiList
        ->map(function ($pub) {
            if (preg_match('/\b(20\d{2})\b/', ($pub->tanggal_rilis ?? '') . ' ' . ($pub->judul ?? ''), $m)) {
                return (int) $m[1];
            }
            return null;
        })
        ->filter();

    $maxYear = max((int) date('Y'), (int) ($detectedYears->max() ?: date('Y')));
    $minYear = min(2015, (int) ($detectedYears->min() ?: 2015));

    $availableYears = collect(range($maxYear, $minYear))
        ->merge($detectedYears)
        ->unique()
        ->sortDesc()
        ->map(fn($y) => (string) $y)
        ->values();
@endphp
<section class="py-10 sm:py-14 bg-white border-b border-slate-200" data-purpose="publications" id="publikasi">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="mb-5">
            <h1 class="text-xl sm:text-2xl font-bold text-[#008FD5] tracking-tight">
                Katalog Publikasi
            </h1>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">
                Berikut adalah daftar publikasi yang diterbitkan oleh BPS Kabupaten Manggarai.
            </p>
        </div>

        <!-- Grey Filter Bar (ala Katalog Publikasi BPS) -->
        <div class="bg-[#E9ECEF] rounded-md p-4 sm:p-5 mb-6">
            <div class="max-w-4xl mx-auto flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                <select id="pub-category-filter" aria-label="Filter Kategori Publikasi"
                    class="flex-1 bg-white border border-slate-300 rounded px-3.5 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-[#008FD5]">
                    <option value="semua">Semua Kategori (BPS Kabupaten Manggarai)</option>
                    <option value="dda">Tahunan (DDA)</option>
                    <option value="statda">Statistik Daerah</option>
                    <option value="pdrb">PDRB &amp; Ekonomi</option>
                </select>

                <select id="pub-year-filter" aria-label="Filter Tahun Publikasi"
                    class="sm:w-48 bg-white border border-slate-300 rounded px-3.5 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-[#008FD5]">
                    <option value="semua">Semua Tahun</option>
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}">{{ $yr }}</option>
                    @endforeach
                </select>

                <button type="button" onclick="applyPubFilters()"
                    class="px-5 py-2 rounded bg-[#2B3E50] hover:bg-[#1E2B38] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0">
                    Pilih
                </button>
            </div>
        </div>

        <!-- Count & Search Row -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200">
            <p class="text-xs text-slate-600">
                Daftar <span id="pub-start-num">{{ $publikasiList->count() > 0 ? 1 : 0 }}</span> sampai <span id="pub-visible-count">{{ $publikasiList->count() }}</span> dari <span id="pub-total-count">{{ $publikasiList->count() }}</span> hasil
            </p>

            <div class="flex items-center gap-2">
                <label for="pub-search-input" class="text-xs font-medium text-slate-700">Cari</label>
                <input id="pub-search-input" type="search" oninput="applyPubFilters()" placeholder="Judul atau nomor katalog..."
                    class="w-full sm:w-64 bg-white border border-slate-300 rounded px-3 py-1.5 text-xs text-slate-700 focus:outline-none focus:border-[#008FD5]">
            </div>
        </div>

        <!-- Publication List Rows -->
        <div class="divide-y divide-slate-200">
            @forelse($publikasiList as $pub)
                @php
                    $catKey = strtolower($pub->kategori ?? 'dda');
                    $catText = $kategoriLabels[$catKey] ?? 'Publikasi Statistik';
                    $pubYear = '';
                    if (preg_match('/\b(20\d{2})\b/', ($pub->tanggal_rilis ?? '') . ' ' . ($pub->judul ?? ''), $ym)) {
                        $pubYear = $ym[1];
                    }
                    $coverBg = match ($catKey) {
                        'statda' => 'from-[#087E8B] to-[#055861]',
                        'pdrb'   => 'from-[#D97706] to-[#92400E]',
                        default  => 'from-[#123B63] to-[#1E5B91]',
                    };
                    $searchBlob = strtolower(trim(($pub->katalog ?? '') . ' ' . ($pub->judul ?? '') . ' ' . ($pub->sub_judul ?? '') . ' ' . ($pub->deskripsi ?? '')));
                @endphp
                <article class="pub-card-item pub-cat-{{ $catKey }} py-6 flex flex-col sm:flex-row gap-5 sm:gap-6 items-start"
                    data-cat="{{ $catKey }}"
                    data-year="{{ $pubYear }}"
                    data-search="{{ $searchBlob }}">
                    <!-- Left Book Cover Thumbnail -->
                    <a href="{{ route('publikasi.tabel', $pub->slug) }}"
                        class="w-28 sm:w-36 aspect-[3/4] shrink-0 rounded border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow block">
                        @if($pub->cover_url)
                            <img src="{{ $pub->cover_url }}" alt="Sampul {{ $pub->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br {{ $coverBg }} text-white p-3 flex flex-col justify-between">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[9px] font-bold uppercase tracking-wider bg-white/15 px-1.5 py-0.5 rounded">BPS</span>
                                    @if($pubYear)
                                        <span class="text-[10px] font-bold tabular-nums text-white/90">{{ $pubYear }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold leading-snug line-clamp-4">{{ $pub->judul }}</p>
                                </div>
                                <div class="pt-2 border-t border-white/20 text-[9px] text-white/80 truncate">
                                    BPS Kab. Manggarai
                                </div>
                            </div>
                        @endif
                    </a>

                    <!-- Right Publication Details -->
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-slate-400 tabular-nums">
                            Katalog/Catalog : {{ str_ireplace('Katalog ', '', $pub->katalog ?: '-') }}
                        </p>

                        <h2 class="mt-1">
                            <a href="{{ route('publikasi.tabel', $pub->slug) }}"
                                class="text-base sm:text-lg font-bold text-[#008FD5] hover:text-[#123B63] leading-snug transition-colors">
                                {{ $pub->judul }}
                            </a>
                        </h2>

                        @if($pub->sub_judul)
                            <p class="text-xs sm:text-sm font-semibold italic text-[#008FD5] mt-0.5">
                                {{ $pub->sub_judul }}
                            </p>
                        @endif

                        <p class="text-xs text-slate-500 mt-1.5">
                            {{ $catText }}; Indonesia; {{ $pub->tanggal_rilis ?: '-' }}; {{ $pub->daftar_tabel_label ?: ($pub->tabels->count() . ' Tabel') }}
                        </p>

                        @if($pub->deskripsi)
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-3">
                                {{ $pub->deskripsi }}
                            </p>
                        @endif

                        <!-- Action & Quick Table Links -->
                        <div class="mt-4 flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('publikasi.tabel', $pub->slug) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-table-list text-[11px]" aria-hidden="true"></i>
                                <span>Lihat Tabel Dinamis ({{ $pub->tabels->count() }})</span>
                            </a>

                            @foreach($pub->tabels->where('sudah_muncul', true)->whereNotNull('link_url')->take(2) as $tbl)
                                <a href="{{ $tbl->link_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-slate-200 bg-[#F8FAFC] hover:border-[#008FD5] text-slate-700 hover:text-[#008FD5] text-xs font-medium transition-colors">
                                    <i class="fa-solid fa-file-excel text-emerald-600 text-[11px]" aria-hidden="true"></i>
                                    <span class="max-w-[200px] truncate">{{ $tbl->judul }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <div class="py-10 text-center text-xs sm:text-sm text-slate-500">
                    Belum ada publikasi aktif.
                </div>
            @endforelse
        </div>

        <div id="pub-empty-filter" class="hidden py-10 text-center text-xs sm:text-sm text-slate-500 border-t border-slate-200">
            Tidak ada publikasi yang sesuai dengan filter atau kata kunci pencarian.
        </div>
    </div>
</section>

<script>
function applyPubFilters() {
    const cat = (document.getElementById('pub-category-filter')?.value || 'semua').toLowerCase();
    const year = (document.getElementById('pub-year-filter')?.value || 'semua').toLowerCase();
    const query = (document.getElementById('pub-search-input')?.value || '').trim().toLowerCase();

    const cards = document.querySelectorAll('.pub-card-item');
    let visibleCount = 0;

    cards.forEach(card => {
        const cardCat = (card.dataset.cat || '').toLowerCase();
        const cardYear = (card.dataset.year || '').toLowerCase();
        const cardSearch = (card.dataset.search || '').toLowerCase();

        const matchCat = (cat === 'semua' || cardCat === cat);
        const matchYear = (year === 'semua' || cardYear === year);
        const matchQuery = (!query || cardSearch.includes(query));

        if (matchCat && matchYear && matchQuery) {
            card.style.display = 'flex';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const startEl = document.getElementById('pub-start-num');
    const visEl = document.getElementById('pub-visible-count');
    const emptyEl = document.getElementById('pub-empty-filter');
    if (startEl) startEl.textContent = visibleCount > 0 ? '1' : '0';
    if (visEl) visEl.textContent = String(visibleCount);
    if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
}
</script>
<!-- END: PublikasiSection -->
