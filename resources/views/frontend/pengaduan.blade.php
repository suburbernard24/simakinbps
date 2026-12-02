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

        $navMenus      = FrontendSetting::getNavMenu();
    @endphp
    <title>Saluran Pengaduan Resmi - {{ $brandName }} | {{ $headerNama }}</title>
    <meta name="description" content="Saluran pengaduan layanan publik resmi BPS Kabupaten Manggarai, BPS Provinsi NTT, dan BPS Republik Indonesia.">

    <!-- Plus Jakarta Sans & JetBrains Mono Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"/>

    <!-- Font Awesome Icons 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS v3 CDN -->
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
        @media (prefers-reduced-motion: reduce) {
          *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
          }
        }
        @view-transition {
          navigation: auto;
        }
        @keyframes pageEnter {
          from { opacity: 0; transform: translateY(8px); }
          to { opacity: 1; transform: translateY(0); }
        }
        main {
          animation: pageEnter 0.28s cubic-bezier(0.22, 1, 0.36, 1);
          transition: opacity 0.18s ease, transform 0.18s ease;
        }
        body.page-leaving main {
          opacity: 0;
          transform: translateY(6px);
        }
    </style>
</head>
<body class="bg-[#F4F7FA] text-slate-800 antialiased selection:bg-[#1E5B91] selection:text-white">

<!-- BEGIN: MainNavbar -->
<header class="sticky top-0 z-40 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
        <a class="flex items-center gap-2.5 shrink-0" href="{{ url('/') }}" title="{{ $brandName }} - {{ $brandTagline }}">
            <img src="{{ $logoNatas }}" alt="{{ $brandName }}" width="180" height="44" class="h-9 sm:h-11 w-auto max-w-[200px] object-contain">
            <span class="h-6 w-px bg-slate-200" aria-hidden="true"></span>
            <img src="{{ asset('images/logo_pst.png') }}" alt="Logo PST BPS" width="36" height="44" class="h-8 sm:h-10 w-auto object-contain">
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-[13px] font-medium text-slate-600">
            @foreach($navMenus as $nav)
                @if(!empty($nav['is_active']))
                    @php
                        $isSkmMenu   = strtolower(trim($nav['label'] ?? '')) === 'skm';
                        $navHref     = ($isSkmMenu && !empty($fs['skm_link'])) ? $fs['skm_link'] : ($nav['url'] ?? '#');
                        $navTarget   = ($isSkmMenu && !empty($fs['skm_link'])) ? '_blank' : ($nav['target'] ?? '_self');
                        $isActiveNav = request()->is('pengaduan') && str_contains($nav['url'] ?? '', 'pengaduan');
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
            @if(auth()->check())
                <a class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-md text-xs font-semibold bg-[#1E5B91] text-white hover:bg-[#123B63] transition-colors" href="{{ route('dashboard') }}">
                    <span>Dashboard</span>
                </a>
            @else
                <a class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-md text-xs font-semibold bg-[#1E5B91] text-white hover:bg-[#123B63] transition-colors" href="{{ route('login') }}">
                    <span>{{ $btnLabel }}</span>
                </a>
            @endif

            <button type="button" onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')" class="lg:hidden p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-md text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Buka Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1">
        @foreach($navMenus as $nav)
            @if(!empty($nav['is_active']))
                @php
                    $isSkmMenu = strtolower(trim($nav['label'] ?? '')) === 'skm';
                    $navHref   = ($isSkmMenu && !empty($fs['skm_link'])) ? $fs['skm_link'] : ($nav['url'] ?? '#');
                    $navTarget = ($isSkmMenu && !empty($fs['skm_link'])) ? '_blank' : ($nav['target'] ?? '_self');
                @endphp
                <a class="block px-3 py-2.5 text-sm font-medium text-slate-700 hover:text-[#1E5B91] hover:bg-[#F4F7FA] rounded-md transition-colors"
                   href="{{ $navHref }}"
                   target="{{ $navTarget }}"
                   @if($navTarget === '_blank') rel="noopener noreferrer" @endif
                   onclick="document.getElementById('mobile-nav-menu').classList.add('hidden')">
                    {{ $nav['label'] }}
                </a>
            @endif
        @endforeach
    </div>
</header>
<!-- END: MainNavbar -->

<main>
    <!-- BEGIN: Form Pengaduan & Aspirasi -->
    <section class="py-12 sm:py-16 bg-[#F4F7FA] border-b border-slate-200" id="form-wbs">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-5">
                <div>
                    <p class="text-xs font-semibold text-[#1E5B91] mb-1">
                        Layanan Pengaduan &amp; Aspirasi · NATAS BPS Manggarai
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#123B63] tracking-tight">
                        Pengaduan &amp; Aspirasi Layanan Statistik
                    </h1>
                    <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed max-w-2xl">
                        Sampaikan pengaduan pelanggaran, keluhan layanan, atau aspirasi perbaikan untuk BPS Kabupaten Manggarai.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button" onclick="pilihJenisWbs('pengaduan')" class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[42px] rounded-lg bg-[#123B63] hover:bg-[#1E5B91] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs">
                        <i class="fa-solid fa-triangle-exclamation text-xs" aria-hidden="true"></i>
                        <span>Buat Pengaduan</span>
                    </button>
                    <button type="button" onclick="pilihJenisWbs('aspirasi')" class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[42px] rounded-lg bg-[#3686C8] hover:bg-[#1E5B91] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs">
                        <i class="fa-regular fa-lightbulb text-xs" aria-hidden="true"></i>
                        <span>Kirim Saran / Aspirasi</span>
                    </button>
                </div>
            </div>
            @if(session('wbs_success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-xs sm:text-sm text-emerald-800 flex items-center gap-3 shadow-xs">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base" aria-hidden="true"></i>
                    <span>{{ session('wbs_success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs text-rose-800">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="wbs-form-card" class="{{ $errors->any() ? '' : 'hidden' }} bg-[#F3F4F6] rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-10 relative">
                <button type="button" onclick="tutupFormWbs()" class="absolute top-4 right-4 w-8 h-8 rounded-lg bg-white hover:bg-slate-200 text-slate-600 flex items-center justify-center border border-slate-200 transition-colors" aria-label="Tutup form">
                    <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                </button>

                <div class="text-center mb-8">
                    <h2 id="wbs-form-heading" class="text-xl sm:text-2xl font-extrabold text-slate-900 uppercase tracking-wide">PENGADUAN</h2>
                    <div class="w-8 h-1 bg-[#3B82F6] mx-auto mt-2 rounded-full"></div>
                </div>

                <form method="POST" action="{{ route('pengaduan.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="jenis" id="wbs-jenis-input" value="{{ old('jenis', 'pengaduan') }}">

                    <!-- Nama Pelapor -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-nama" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">Nama Pelapor</label>
                        <div class="sm:col-span-9">
                            <input type="text" id="wbs-nama" name="nama" value="{{ old('nama') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                        </div>
                    </div>

                    <!-- Email Pelapor -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-start">
                        <label for="wbs-email" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700 sm:pt-2">
                            Email Pelapor<br><span class="italic text-slate-500">(Opsional)</span>
                        </label>
                        <div class="sm:col-span-9 space-y-2.5">
                            <input type="email" id="wbs-email" name="email" value="{{ old('email') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="kirim_email" value="1" @checked(old('kirim_email')) class="w-3.5 h-3.5 rounded text-[#1E5B91] border-slate-400">
                                <span>Kirim tiket dan tindak lanjut ke email saya</span>
                            </label>
                        </div>
                    </div>

                    <!-- No. Telepon -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-telepon" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">No. Telepon</label>
                        <div class="sm:col-span-9">
                            <input type="text" id="wbs-telepon" name="no_telepon" value="{{ old('no_telepon') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                        </div>
                    </div>

                    <!-- Alamat Pelapor -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-alamat" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">Alamat Pelapor</label>
                        <div class="sm:col-span-9">
                            <input type="text" id="wbs-alamat" name="alamat_pelapor" value="{{ old('alamat_pelapor') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                        </div>
                    </div>

                    <!-- Materi Pengaduan (Khusus Pengaduan) -->
                    <div id="wbs-row-materi" class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-materi" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">Materi<br class="hidden sm:inline"> Pengaduan</label>
                        <div class="sm:col-span-9">
                            <select id="wbs-materi" name="materi_pengaduan" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                                <option value="">--Pilih--</option>
                                @foreach($materiList as $materi)
                                    <option value="{{ $materi }}" @selected(old('materi_pengaduan') === $materi)>{{ $materi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Tanggal Kejadian (Khusus Pengaduan) -->
                    <div id="wbs-row-tanggal" class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-tanggal" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">Tanggal<br class="hidden sm:inline"> Kejadian</label>
                        <div class="sm:col-span-9">
                            <input type="date" id="wbs-tanggal" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                        </div>
                    </div>

                    <!-- Terlapor (Khusus Pengaduan) -->
                    <div id="wbs-row-terlapor" class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-center">
                        <label for="wbs-terlapor" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700">Terlapor</label>
                        <div class="sm:col-span-9">
                            <input type="text" id="wbs-terlapor" name="terlapor" value="{{ old('terlapor') }}" class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                        </div>
                    </div>

                    <!-- Kronologis Kejadian / Uraian Aspirasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 items-start">
                        <label id="wbs-isi-label" for="wbs-isi" class="sm:col-span-3 sm:text-right text-xs font-medium text-slate-700 sm:pt-2">Kronologis<br class="hidden sm:inline"> Kejadian</label>
                        <div class="sm:col-span-9">
                            <textarea id="wbs-isi" name="isi" rows="4" required class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-md border border-slate-300 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">{{ old('isi') }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-5 pt-2">
                        <div class="sm:col-start-4 sm:col-span-9">
                            <button type="submit" id="wbs-submit-btn" class="px-6 py-2.5 rounded-md bg-[#0B9E0B] hover:bg-[#088008] text-white text-xs sm:text-sm font-semibold transition-colors">
                                Kirim Pengaduan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- END: Form Pengaduan & Aspirasi -->

    <!-- BEGIN: Saluran Pengaduan BPS Provinsi NTT & BPS RI -->
    <section class="py-12 sm:py-14 bg-white border-b border-slate-200" data-purpose="pengaduan-eksternal" id="pengaduan">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 max-w-2xl">
                <p class="text-xs font-semibold text-[#1E5B91] mb-1">
                    Saluran Resmi Tingkat Provinsi &amp; Pusat
                </p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#123B63] tracking-tight">
                    Pengaduan BPS Provinsi NTT &amp; BPS RI
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <!-- BPS Provinsi NTT -->
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-[#F4F7FA] border-b border-slate-200">
                        <p class="text-[11px] font-semibold text-[#1E5B91]">Tingkat Provinsi</p>
                        <h3 class="text-base font-bold text-[#123B63] mt-0.5">
                            Pengaduan yang Ditangani oleh BPS Provinsi NTT
                        </h3>
                    </div>

                    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h4 class="text-xs sm:text-sm font-semibold text-[#123B63]">Akses Website Pengaduan BPS NTT</h4>
                            <p class="text-xs text-slate-500 mt-0.5">https://pengaduan.bpsntt.id/</p>
                        </div>
                        <a href="https://pengaduan.bpsntt.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[40px] rounded-md bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors shrink-0">
                            <span>Buka Portal Pengaduan</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <!-- BPS RI -->
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 bg-[#F4F7FA] border-b border-slate-200">
                        <p class="text-[11px] font-semibold text-[#1E5B91]">Tingkat Pusat</p>
                        <h3 class="text-base font-bold text-[#123B63] mt-0.5">
                            Pengaduan yang Ditangani oleh BPS RI
                        </h3>
                    </div>

                    <div class="p-6 divide-y divide-slate-100 text-xs sm:text-sm">
                        <div class="pb-3.5 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-md bg-[#F4F7FA] text-[#123B63] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <div>
                                <h4 class="font-semibold text-[#123B63]">Melalui Website</h4>
                                <a href="https://webapps.bps.go.id/pengaduan" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 mt-1 text-xs font-semibold text-[#1E5B91] hover:text-[#123B63] underline underline-offset-2">
                                    <span>https://webapps.bps.go.id/pengaduan</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>

                        <div class="py-3.5 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-md bg-[#F4F7FA] text-[#123B63] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <div>
                                <h4 class="font-semibold text-[#123B63]">Via E-mail</h4>
                                <a href="mailto:bpshq@bps.go.id" class="inline-block mt-1 text-xs font-semibold text-[#1E5B91] hover:text-[#123B63] underline underline-offset-2">
                                    bpshq@bps.go.id
                                </a>
                            </div>
                        </div>

                        <div class="pt-3.5 flex items-start gap-3.5">
                            <span class="w-6 h-6 rounded-md bg-[#F4F7FA] text-[#123B63] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <div>
                                <h4 class="font-semibold text-[#123B63]">Kontak SMS Layanan BPS RI</h4>
                                <a href="sms:+6281119500500" class="inline-block mt-1 text-xs font-semibold text-[#123B63] hover:text-[#1E5B91] tabular-nums">
                                    0811-1950-0500
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

@include('frontend.partials.footer')
@include('frontend.partials.modals')
@include('frontend.partials.scripts')

<script>
function pilihJenisWbs(jenis, scrollToForm = true) {
    const card = document.getElementById('wbs-form-card');
    const input = document.getElementById('wbs-jenis-input');
    const heading = document.getElementById('wbs-form-heading');
    const submitBtn = document.getElementById('wbs-submit-btn');
    const isiLabel = document.getElementById('wbs-isi-label');
    const rowMateri = document.getElementById('wbs-row-materi');
    const rowTanggal = document.getElementById('wbs-row-tanggal');
    const rowTerlapor = document.getElementById('wbs-row-terlapor');

    if (card) card.classList.remove('hidden');
    if (input) input.value = jenis;

    if (jenis === 'aspirasi') {
        if (heading) heading.textContent = 'ASPIRASI';
        if (submitBtn) submitBtn.textContent = 'Kirim Aspirasi';
        if (isiLabel) isiLabel.innerHTML = 'Uraian<br class="hidden sm:inline"> Aspirasi / Saran';
        if (rowMateri) rowMateri.classList.add('hidden');
        if (rowTanggal) rowTanggal.classList.add('hidden');
        if (rowTerlapor) rowTerlapor.classList.add('hidden');
    } else {
        if (heading) heading.textContent = 'PENGADUAN';
        if (submitBtn) submitBtn.textContent = 'Kirim Pengaduan';
        if (isiLabel) isiLabel.innerHTML = 'Kronologis<br class="hidden sm:inline"> Kejadian';
        if (rowMateri) rowMateri.classList.remove('hidden');
        if (rowTanggal) rowTanggal.classList.remove('hidden');
        if (rowTerlapor) rowTerlapor.classList.remove('hidden');
    }

    if (scrollToForm && card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function tutupFormWbs() {
    const card = document.getElementById('wbs-form-card');
    if (card) card.classList.add('hidden');
}
</script>
</body>
</html>
