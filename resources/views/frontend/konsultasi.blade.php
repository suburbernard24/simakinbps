<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        use App\Models\FrontendSetting;

        $fs = FrontendSetting::allKeyed();

        $brandName     = $fs['brand_name']      ?? 'NATAS BPS MANGGARAI';
        $brandSub      = $fs['brand_sub']       ?? 'Navigasi Akses Terpadu Layanan Statistik BPS Manggarai';
        $brandTagline  = $fs['brand_tagline']   ?? 'Satu Ruang, Beragam Layanan Statistik.';
        $btnLabel      = $fs['btn_masuk_label'] ?? 'Masuk';
        $headerNama    = $fs['header_nama']     ?? 'BPS Kabupaten Manggarai';

        $pstWa         = $fs['pst_whatsapp']    ?? '08113904990';
        $pstWaClean    = preg_replace('/[^0-9]/', '', $pstWa);
        if (str_starts_with($pstWaClean, '0')) {
            $pstWaClean = '62' . substr($pstWaClean, 1);
        }
        $pengaduanMail = $fs['pengaduan_email'] ?? 'bps5310@bps.go.id';

        $logoFavicon   = !empty($fs['img_logo_natas']) ? asset('storage/' . $fs['img_logo_natas']) : asset('images/LogoFE_natas.webp');
        $logoBps       = !empty($fs['img_logo_bps']) ? asset('storage/' . $fs['img_logo_bps']) : asset('images/logo_bps.png');
        $logoNatas     = !empty($fs['img_logo_natas']) ? asset('storage/' . $fs['img_logo_natas']) : asset('images/LogoFE_natas.webp');
        $logoPst       = !empty($fs['img_logo_pst']) ? asset('storage/' . $fs['img_logo_pst']) : asset('images/logo_pst.png');

        $navMenus      = FrontendSetting::getNavMenu();
    @endphp
    <title>Konsultasi Q&amp;A Statistik - {{ $brandName }} | {{ $headerNama }}</title>
    <meta name="description" content="Forum Tanya Jawab (Q&A) Konsultasi Data dan Metodologi Statistik BPS Kabupaten Manggarai.">

    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script data-purpose="tailwind-config">
        tailwind.config = {
          theme: {
            extend: {
              fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
              },
              colors: {
                primary: { DEFAULT: '#123B63' },
                secondary: { DEFAULT: '#1E5B91' },
                accent: { DEFAULT: '#3686C8' },
                surface: '#FFFFFF'
              }
            }
          }
        }
    </script>

    <link rel="icon" type="image/png" href="{{ $logoFavicon }}?v=4">
    <link rel="shortcut icon" href="{{ $logoFavicon }}?v=4">

    <style data-purpose="base-enhancements">
        html { scroll-behavior: smooth; scroll-padding-top: 72px; }
        body { font-feature-settings: "cv02", "cv03", "cv04", "cv11"; }
        a[href], button:not(:disabled), select:not(:disabled), summary, label[for] { cursor: pointer; }
        button:disabled { cursor: not-allowed; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
          outline: 2px solid #1E5B91;
          outline-offset: 2px;
        }
        @view-transition { navigation: auto; }
        @keyframes pageEnter {
          from { opacity: 0; transform: translateY(8px); }
          to { opacity: 1; transform: translateY(0); }
        }
        main {
          animation: pageEnter 0.28s cubic-bezier(0.22, 1, 0.36, 1);
          transition: opacity 0.18s ease, transform 0.18s ease;
        }
        body.page-leaving main { opacity: 0; transform: translateY(6px); }
    </style>
</head>
<body class="bg-[#F4F7FA] text-slate-800 antialiased selection:bg-[#1E5B91] selection:text-white">

<!-- BEGIN: MainNavbar -->
<header class="sticky top-0 z-40 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
        <a class="flex items-center gap-2.5 shrink-0" href="{{ url('/') }}" title="{{ $brandName }} - {{ $brandTagline }}">
            <img src="{{ $logoNatas }}" alt="{{ $brandName }}" width="180" height="44" class="h-9 sm:h-11 w-auto max-w-[200px] object-contain">
            <span class="h-6 w-px bg-slate-200" aria-hidden="true"></span>
            <img src="{{ $logoPst }}" alt="Logo PST BPS" width="36" height="44" class="h-8 sm:h-10 w-auto object-contain">
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-[13px] font-medium text-slate-600">
            @foreach($navMenus as $nav)
                @if(!empty($nav['is_active']))
                    @php
                        $navHref     = $nav['url'] ?? '#';
                        $navTarget   = $nav['target'] ?? '_self';
                        $isActiveNav = request()->is('konsultasi*') && str_contains($navHref, 'konsultasi');
                    @endphp
                    <a class="px-3 py-2 rounded-md transition-colors {{ $isActiveNav ? 'text-[#123B63] font-semibold bg-[#F4F7FA]' : 'hover:text-[#1E5B91] hover:bg-[#F4F7FA]' }}"
                       href="{{ $navHref }}"
                       target="{{ $navTarget }}"
                       @if($navTarget === '_blank') rel="noopener noreferrer" @endif>
                        {{ $nav['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2.5">
            @auth
                <a class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-md text-xs font-semibold bg-[#1E5B91] text-white hover:bg-[#123B63] transition-colors" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            @else
                <a class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-md text-xs font-semibold bg-[#1E5B91] text-white hover:bg-[#123B63] transition-colors" href="{{ route('login') }}">
                    {{ $btnLabel }}
                </a>
            @endauth

            <button type="button" onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-md text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Buka Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav-menu" class="hidden lg:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-1 text-sm font-medium text-slate-700">
        @foreach($navMenus as $nav)
            @if(!empty($nav['is_active']))
                @php
                    $navHref   = $nav['url'] ?? '#';
                    $navTarget = $nav['target'] ?? '_self';
                @endphp
                <a href="{{ $navHref }}" target="{{ $navTarget }}" @if($navTarget === '_blank') rel="noopener noreferrer" @endif onclick="document.getElementById('mobile-nav-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-md hover:bg-[#F4F7FA] hover:text-[#123B63]">{{ $nav['label'] }}</a>
            @endif
        @endforeach
    </div>
</header>
<!-- END: MainNavbar -->

<main>
    <section class="py-10 sm:py-14 bg-[#F4F7FA] border-b border-slate-200/80" data-purpose="konsultasi-qa">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-[#1E5B91] mb-1">
                        <i class="fa-solid fa-comments" aria-hidden="true"></i>
                        <span>Forum Konsultasi Statistik · Q&amp;A</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#123B63] tracking-tight">
                        Konsultasi &amp; Tanya Jawab Statistik
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">
                        Ajukan pertanyaan seputar data statistik, publikasi, metodologi, maupun rekomendasi kegiatan statistik (Romantik).
                    </p>
                </div>

                <button type="button" onclick="document.getElementById('modal-tanya').classList.remove('hidden')" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[42px] rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0 shadow-xs">
                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                    <span>Ajukan Pertanyaan</span>
                </button>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- CARA KERJA (Bagian Atas) -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-4 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#123B63]">Cara Kerja Layanan Konsultasi Q&amp;A</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Alur pengajuan pertanyaan hingga mendapatkan jawaban resmi dari Admin / Petugas PST BPS Kabupaten Manggarai.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div class="rounded-xl border border-slate-200 p-4 space-y-1.5 bg-[#F4F7FA]/50">
                        <span class="w-6 h-6 rounded-md bg-[#123B63] text-white text-xs font-bold inline-flex items-center justify-center">1</span>
                        <h3 class="text-xs sm:text-sm font-bold text-[#123B63]">Ajukan Pertanyaan</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Klik tombol <strong>Ajukan Pertanyaan</strong>, isi judul, kategori topik, detail kebutuhan data, serta identitas Anda.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-4 space-y-1.5 bg-[#F4F7FA]/50">
                        <span class="w-6 h-6 rounded-md bg-[#123B63] text-white text-xs font-bold inline-flex items-center justify-center">2</span>
                        <h3 class="text-xs sm:text-sm font-bold text-[#123B63]">Tinjauan Admin PST</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Pertanyaan masuk ke dashboard Admin BPS Kabupaten Manggarai untuk diperiksa dan ditindaklanjuti.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-4 space-y-1.5 bg-[#F4F7FA]/50">
                        <span class="w-6 h-6 rounded-md bg-[#123B63] text-white text-xs font-bold inline-flex items-center justify-center">3</span>
                        <h3 class="text-xs sm:text-sm font-bold text-[#123B63]">Jawaban Resmi BPS</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Admin / Petugas PST memberikan jawaban resmi lengkap dengan tanggal dan rujukan data/tabel.</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-4 space-y-1.5 bg-[#F4F7FA]/50">
                        <span class="w-6 h-6 rounded-md bg-[#123B63] text-white text-xs font-bold inline-flex items-center justify-center">4</span>
                        <h3 class="text-xs sm:text-sm font-bold text-[#123B63]">Tampil di FAQ</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Jawaban langsung tampil di bawah pertanyaan pada tab <strong>FAQ</strong> sehingga dapat dibaca kapan saja.</p>
                    </div>
                </div>
            </div>

            <!-- SEARCH BAR (Tepat Setelah Cara Kerja) -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-4 space-y-3 shadow-xs mb-6">
                <form method="GET" action="{{ route('konsultasi.index') }}" class="flex flex-col sm:flex-row gap-2.5">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true"></i>
                        <input type="text" id="konsultasi-search-input" name="q" value="{{ $search }}" oninput="runKonsultasiSearch(this.value)" placeholder="Cari pertanyaan, topik data, atau kata kunci..." class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#123B63] hover:bg-[#1E5B91] text-white text-xs font-semibold transition-colors">
                        Cari
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-1 text-xs pt-1 border-t border-slate-100">
                    @php
                        $tabs = [
                            'terbaru'        => 'Terbaru',
                            'populer'        => 'Populer',
                            'terjawab'       => 'Terjawab',
                            'belum_terjawab' => 'Belum Terjawab',
                        ];
                    @endphp
                    @foreach($tabs as $key => $label)
                        <a href="{{ route('konsultasi.index', ['filter' => $key, 'q' => $search]) }}"
                           class="px-3 py-1.5 rounded-md font-medium transition-colors {{ $filter === $key ? 'bg-[#123B63] text-white' : 'text-slate-600 hover:bg-[#F4F7FA] hover:text-[#123B63]' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- HASIL PENCARIAN (FAQ & PUBLIKASI MUNCUL SAAT MENGETIK KATA KUNCI YANG COCOK) -->
            <div id="konsultasi-live-results" class="{{ $search !== '' ? '' : 'hidden' }} mb-6 space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <!-- Hasil FAQ Cocok -->
                    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-[#123B63]">FAQ yang Cocok</h3>
                            <span id="live-faq-count" class="text-[11px] font-semibold text-slate-500">0 hasil</span>
                        </div>
                        <div id="live-faq-list" class="space-y-3"></div>
                    </div>

                    <!-- Hasil Publikasi Cocok -->
                    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-[#123B63]">Publikasi &amp; Tabel yang Cocok</h3>
                            <span id="live-pub-count" class="text-[11px] font-semibold text-slate-500">0 hasil</span>
                        </div>
                        <div id="live-pub-list" class="space-y-3"></div>
                    </div>
                </div>
            </div>

            <!-- Tab Bar: Tabel Statistik & FAQ -->
            <div class="flex flex-wrap items-center gap-2 mb-6 pb-3 border-b border-slate-200" role="tablist" aria-label="Menu Konsultasi">
                @php
                    $konsultasiTabs = [
                        'tabel' => ['label' => 'Tabel Statistik', 'icon' => 'fa-table'],
                        'qna'   => ['label' => 'FAQ',             'icon' => 'fa-comments'],
                    ];
                @endphp
                @foreach($konsultasiTabs as $tabKey => $tabMeta)
                    <button type="button"
                            role="tab"
                            data-konsultasi-tab="{{ $tabKey }}"
                            onclick="switchKonsultasiTab('{{ $tabKey }}')"
                            aria-selected="{{ $activeTab === $tabKey ? 'true' : 'false' }}"
                            class="konsultasi-tab-btn inline-flex items-center gap-2 px-4 py-2.5 min-h-[40px] rounded-lg text-xs sm:text-sm font-semibold transition-colors {{ $activeTab === $tabKey ? 'bg-[#123B63] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-[#123B63]' }}">
                        <i class="fa-solid {{ $tabMeta['icon'] }} text-xs" aria-hidden="true"></i>
                        <span>{{ $tabMeta['label'] }}</span>
                        @if($tabKey === 'qna')
                            <span class="px-1.5 py-0.5 rounded text-[10px] tabular-nums {{ $activeTab === 'qna' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $stats['total'] }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- TAB 2: TABEL STATISTIK -->
            <div id="tab-panel-tabel" class="konsultasi-tab-panel {{ $activeTab === 'tabel' ? '' : 'hidden' }} space-y-5">
                <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-lg font-bold text-[#123B63]">Tabel Statistik &amp; Indikator Utama</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Ringkasan indikator makro dan tautan tabel dinamis resmi BPS Kabupaten Manggarai.</p>
                        </div>
                        <a href="https://manggaraikab.bps.go.id/id/statistics-table" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors shrink-0">
                            <span>Buka Tabel Dinamis BPS</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border border-slate-200 rounded-xl overflow-hidden">
                            <thead class="bg-[#F4F7FA] text-[#123B63] font-bold uppercase text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="p-3.5 w-12 text-center">No</th>
                                    <th class="p-3.5">Indikator Statistik</th>
                                    <th class="p-3.5">Nilai</th>
                                    <th class="p-3.5">Satuan / Periode</th>
                                    <th class="p-3.5 text-center">Tautan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($indikatorList as $idx => $ind)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="p-3.5 text-center text-slate-500 font-semibold">{{ $idx + 1 }}</td>
                                        <td class="p-3.5 font-bold text-[#123B63]">{{ $ind->judul }}</td>
                                        <td class="p-3.5 font-extrabold text-[#1E5B91] tabular-nums">{{ $ind->nilai }}</td>
                                        <td class="p-3.5 text-slate-600">{{ trim(($ind->satuan ?? '') . ' ' . ($ind->periode ?? '')) ?: '-' }}</td>
                                        <td class="p-3.5 text-center">
                                            <a href="{{ $ind->link_url ?: 'https://manggaraikab.bps.go.id/id/statistics-table' }}" target="_blank" rel="noopener noreferrer" class="text-[#1E5B91] font-semibold hover:underline">Buka</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-6 text-center text-slate-500">
                                            Data tabel statistik lengkap tersedia di <a href="https://manggaraikab.bps.go.id/id/statistics-table" target="_blank" rel="noopener noreferrer" class="text-[#1E5B91] font-semibold hover:underline">Portal Tabel Statistik BPS Manggarai</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: JAWABAN QnA (STACK OVERFLOW STYLE) -->
            <div id="tab-panel-qna" class="konsultasi-tab-panel {{ $activeTab === 'qna' ? '' : 'hidden' }}">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left / Main Q&A Column -->
                <div class="lg:col-span-8 space-y-4">
                    <!-- Questions List (Stack Overflow Style) -->
                    <div class="bg-white rounded-xl border border-slate-200/80 divide-y divide-slate-100 shadow-xs overflow-hidden">
                        @forelse($questions as $q)
                            <article class="p-5 hover:bg-slate-50/70 transition-colors flex flex-col sm:flex-row gap-4 sm:gap-5">
                                <!-- Left Stats Column -->
                                <div class="flex sm:flex-col items-center sm:items-end justify-start gap-3 sm:gap-1.5 shrink-0 sm:w-24 text-xs">
                                    <div class="px-2 py-0.5 rounded-md font-semibold tabular-nums text-[11px] {{ $q->is_resolved ? 'bg-emerald-600 text-white' : ($q->answers_count > 0 ? 'border border-emerald-500 text-emerald-700 bg-emerald-50' : 'border border-slate-200 text-slate-500 bg-slate-50') }}">
                                        @if($q->is_resolved)
                                            <i class="fa-solid fa-check mr-0.5 text-[10px]" aria-hidden="true"></i>
                                        @endif
                                        {{ $q->answers_count }} jawaban
                                    </div>

                                    <div class="text-[11px] text-slate-400 tabular-nums">
                                        {{ $q->views }} dilihat
                                    </div>
                                </div>

                                <!-- Right Question Summary -->
                                <div class="min-w-0 flex-1 space-y-2">
                                    <h2 class="text-base font-bold text-[#1E5B91] hover:text-[#123B63] leading-snug">
                                        <a href="{{ route('konsultasi.show', $q->id) }}" class="hover:underline underline-offset-2">
                                            {{ $q->judul }}
                                        </a>
                                    </h2>

                                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($q->isi), 180) }}
                                    </p>

                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-md bg-[#F4F7FA] border border-slate-200/80 text-[11px] font-semibold text-[#123B63]">
                                                {{ $q->kategori }}
                                            </span>
                                            @if($q->is_resolved)
                                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-semibold">
                                                    Terjawab
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-[11px] text-slate-500 flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-700">{{ $q->penanya_nama }}</span>
                                            @if($q->penanya_instansi)
                                                <span class="text-slate-400">· {{ $q->penanya_instansi }}</span>
                                            @endif
                                            <span class="text-slate-400">· {{ $q->created_at->translatedFormat('d M Y, H:i') }}</span>
                                        </div>
                                    </div>

                                    @if($q->answers->isNotEmpty())
                                        <div class="mt-3 pt-3 border-t border-slate-100 space-y-2.5">
                                            @foreach($q->answers as $ans)
                                                <div class="rounded-lg border {{ $ans->is_accepted ? 'border-emerald-200 bg-emerald-50/60' : 'border-slate-200 bg-[#F4F7FA]' }} p-3.5 space-y-2">
                                                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                                        <div class="flex items-center gap-1.5">
                                                            @if($ans->is_accepted)
                                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-bold">
                                                                    <i class="fa-solid fa-check text-[9px]" aria-hidden="true"></i>
                                                                    <span>Jawaban Resmi</span>
                                                                </span>
                                                            @endif
                                                            <span class="font-bold text-[#123B63]">{{ $ans->penjawab_nama }}</span>
                                                            @if($ans->user_id)
                                                                <span class="px-1.5 py-0.5 rounded bg-[#123B63] text-white text-[9px] font-semibold">Admin BPS</span>
                                                            @endif
                                                        </div>
                                                        <span class="text-slate-500 tabular-nums">{{ $ans->created_at->translatedFormat('d M Y, H:i') }}</span>
                                                    </div>
                                                    <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $ans->isi }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="p-10 text-center space-y-3">
                                <div class="w-12 h-12 rounded-full bg-[#F4F7FA] text-[#1E5B91] flex items-center justify-center mx-auto">
                                    <i class="fa-regular fa-comments text-lg" aria-hidden="true"></i>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm font-bold text-[#123B63]">Belum ada pertanyaan ditemukan</p>
                                    <p class="text-xs text-slate-500">Jadilah yang pertama mengajukan pertanyaan konsultasi statistik di forum ini.</p>
                                </div>
                                <button type="button" onclick="document.getElementById('modal-tanya').classList.remove('hidden')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors">
                                    <i class="fa-solid fa-plus text-[10px]" aria-hidden="true"></i>
                                    <span>Ajukan Pertanyaan Pertama</span>
                                </button>
                            </div>
                        @endforelse
                    </div>

                    @if($questions->hasPages())
                        <div class="pt-2">
                            {{ $questions->links() }}
                        </div>
                    @endif
                </div>

                <!-- Right Sidebar -->
                <aside class="lg:col-span-4 space-y-5">
                    <!-- Direct PST Card -->
                    <div class="bg-[#123B63] text-white rounded-xl p-5 space-y-3">
                        <h3 class="text-sm font-bold">Butuh Konsultasi Langsung?</h3>
                        <p class="text-xs text-slate-200 leading-relaxed">
                            Anda juga dapat berkonsultasi langsung melalui WhatsApp Halo PST atau mengambil nomor antrian loket PST.
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="https://wa.me/{{ $pstWaClean }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-[#123B63] hover:bg-sky-50 text-xs font-semibold transition-colors">
                                <i class="fa-brands fa-whatsapp text-emerald-600" aria-hidden="true"></i>
                                <span>Halo PST</span>
                            </a>
                            <a href="{{ route('antrian') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors">
                                <span>Antrian PST</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
            </div><!-- END TAB 4: JAWABAN QnA -->
        </div>
    </section>
</main>

<script>
function switchKonsultasiTab(tabKey) {
    document.querySelectorAll('.konsultasi-tab-panel').forEach(function (el) {
        el.classList.add('hidden');
    });
    const activePanel = document.getElementById('tab-panel-' + tabKey);
    if (activePanel) {
        activePanel.classList.remove('hidden');
    }

    document.querySelectorAll('.konsultasi-tab-btn').forEach(function (btn) {
        const isSelected = btn.getAttribute('data-konsultasi-tab') === tabKey;
        btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        if (isSelected) {
            btn.className = 'konsultasi-tab-btn inline-flex items-center gap-2 px-4 py-2.5 min-h-[40px] rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-[#123B63] text-white shadow-xs';
        } else {
            btn.className = 'konsultasi-tab-btn inline-flex items-center gap-2 px-4 py-2.5 min-h-[40px] rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:text-[#123B63]';
        }
    });

    const url = new URL(window.location.href);
    url.searchParams.set('tab', tabKey);
    window.history.replaceState({}, '', url);
}
</script>

<!-- Modal Ajukan Pertanyaan -->
<div id="modal-tanya" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/60 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="modal-tanya-title">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 sm:p-7 shadow-2xl space-y-4 my-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 id="modal-tanya-title" class="text-base font-bold text-[#123B63]">Ajukan Pertanyaan Konsultasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pertanyaan Anda akan tampil di forum Q&amp;A dan ditanggapi petugas PST BPS Manggarai.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-tanya').classList.add('hidden')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('konsultasi.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="tanya-judul" class="block text-xs font-semibold text-slate-700 mb-1">Judul Pertanyaan <span class="text-rose-600">*</span></label>
                <input type="text" id="tanya-judul" name="judul" required value="{{ old('judul') }}" placeholder="Contoh: Cara mendapatkan data PDRB Manggarai tahun 2020-2024?" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
            </div>

            <div>
                <label for="tanya-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Topik <span class="text-rose-600">*</span></label>
                <select id="tanya-kategori" name="kategori" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-lg border border-slate-200 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanya-isi" class="block text-xs font-semibold text-slate-700 mb-1">Detail Pertanyaan <span class="text-rose-600">*</span></label>
                <textarea id="tanya-isi" name="isi" rows="4" required placeholder="Jelaskan pertanyaan Anda secara lengkap (indikator, periode tahun, cakupan wilayah, atau kendala yang dihadapi)..." class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">{{ old('isi') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="tanya-nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Anda <span class="text-rose-600">*</span></label>
                    <input type="text" id="tanya-nama" name="penanya_nama" required value="{{ old('penanya_nama', auth()->user()->name ?? '') }}" placeholder="Nama lengkap" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                </div>
                <div>
                    <label for="tanya-instansi" class="block text-xs font-semibold text-slate-700 mb-1">Instansi / Asal</label>
                    <input type="text" id="tanya-instansi" name="penanya_instansi" value="{{ old('penanya_instansi') }}" placeholder="Contoh: Mahasiswa / OPD / Umum" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                </div>
            </div>

            <div>
                <label for="tanya-kontak" class="block text-xs font-semibold text-slate-700 mb-1">Email / No. WhatsApp (Opsional)</label>
                <input type="text" id="tanya-kontak" name="penanya_kontak" value="{{ old('penanya_kontak') }}" placeholder="Untuk notifikasi tindak lanjut jika diperlukan" class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-tanya').classList.add('hidden')" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors">Publikasikan Pertanyaan</button>
            </div>
        </form>
    </div>
</div>

@include('frontend.partials.footer')

<script>
const KONSULTASI_FAQ_DATA = @json($allFaqForSearch);
const KONSULTASI_PUB_DATA = @json($allPubForSearch);

function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function (m) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
    });
}

function runKonsultasiSearch(rawVal) {
    const q = (rawVal || '').trim().toLowerCase();
    const panel = document.getElementById('konsultasi-live-results');
    const faqList = document.getElementById('live-faq-list');
    const pubList = document.getElementById('live-pub-list');
    const faqCount = document.getElementById('live-faq-count');
    const pubCount = document.getElementById('live-pub-count');

    if (!panel || !faqList || !pubList) return;

    if (q === '') {
        panel.classList.add('hidden');
        faqList.innerHTML = '';
        pubList.innerHTML = '';
        return;
    }

    panel.classList.remove('hidden');

    const matchedFaq = KONSULTASI_FAQ_DATA.filter(function (item) {
        return (item.judul || '').toLowerCase().includes(q)
            || (item.isi || '').toLowerCase().includes(q)
            || (item.jawaban || '').toLowerCase().includes(q)
            || (item.kategori || '').toLowerCase().includes(q);
    });

    const matchedPub = KONSULTASI_PUB_DATA.filter(function (item) {
        const tabelMatch = (item.tabels || []).some(function (t) { return t.toLowerCase().includes(q); });
        return (item.judul || '').toLowerCase().includes(q)
            || (item.sub_judul || '').toLowerCase().includes(q)
            || (item.katalog || '').toLowerCase().includes(q)
            || (item.deskripsi || '').toLowerCase().includes(q)
            || tabelMatch;
    });

    faqCount.textContent = matchedFaq.length + ' hasil';
    pubCount.textContent = matchedPub.length + ' hasil';

    if (matchedFaq.length === 0) {
        faqList.innerHTML = '<p class="text-xs text-slate-500">Tidak ada FAQ yang cocok dengan kata kunci tersebut.</p>';
    } else {
        faqList.innerHTML = matchedFaq.map(function (item) {
            return '<div class="rounded-lg border border-slate-200 p-3.5 space-y-1.5 bg-[#F4F7FA]/50">'
                + '<a href="' + escapeHtml(item.url) + '" class="block text-xs sm:text-sm font-bold text-[#1E5B91] hover:underline">' + escapeHtml(item.judul) + '</a>'
                + '<div class="text-[11px] text-slate-500">' + escapeHtml(item.kategori) + ' · ' + escapeHtml(item.tanggal) + '</div>'
                + (item.jawaban ? '<div class="text-xs text-slate-700 bg-white rounded border border-emerald-200 p-2.5 mt-1"><strong>Jawaban:</strong> ' + escapeHtml(item.jawaban) + '</div>' : '')
                + '</div>';
        }).join('');
    }

    if (matchedPub.length === 0) {
        pubList.innerHTML = '<p class="text-xs text-slate-500">Tidak ada publikasi yang cocok dengan kata kunci tersebut.</p>';
    } else {
        pubList.innerHTML = matchedPub.map(function (item) {
            return '<div class="rounded-lg border border-slate-200 p-3.5 space-y-1.5 bg-[#F4F7FA]/50">'
                + '<div class="text-[10px] font-semibold text-slate-500">' + escapeHtml(item.katalog || 'BPS Manggarai') + '</div>'
                + '<a href="' + escapeHtml(item.url) + '" class="block text-xs sm:text-sm font-bold text-[#123B63] hover:text-[#1E5B91] hover:underline">' + escapeHtml(item.judul) + '</a>'
                + (item.deskripsi ? '<p class="text-xs text-slate-600 line-clamp-2">' + escapeHtml(item.deskripsi) + '</p>' : '')
                + '<a href="' + escapeHtml(item.url) + '" class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#1E5B91] hover:underline pt-0.5">Lihat Tabel Dinamis →</a>'
                + '</div>';
        }).join('');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('konsultasi-search-input');
    if (input && input.value.trim() !== '') {
        runKonsultasiSearch(input.value);
    }
});
</script>
</body>
</html>
