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
        $skmLink       = trim($fs['skm_link'] ?? '');

        $logoFavicon   = !empty($fs['img_logo_natas']) ? asset('storage/' . $fs['img_logo_natas']) : asset('images/LogoFE_natas.webp');
        $logoBps       = !empty($fs['img_logo_bps']) ? asset('storage/' . $fs['img_logo_bps']) : asset('images/logo_bps.png');
        $logoNatas     = !empty($fs['img_logo_natas']) ? asset('storage/' . $fs['img_logo_natas']) : asset('images/LogoFE_natas.webp');
        $logoPst       = !empty($fs['img_logo_pst']) ? asset('storage/' . $fs['img_logo_pst']) : asset('images/logo_pst.png');

        $navMenus      = FrontendSetting::getNavMenu();
    @endphp
    <title>Survei Kepuasan Masyarakat (SKM) - {{ $brandName }} | {{ $headerNama }}</title>
    <meta name="description" content="Penjelasan mengenai Survei Kepuasan Masyarakat (SKM) Pelayanan Statistik Terpadu BPS Kabupaten Manggarai.">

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
        @keyframes pageEnter {
          from { opacity: 0; transform: translateY(8px); }
          to { opacity: 1; transform: translateY(0); }
        }
        main { animation: pageEnter 0.28s cubic-bezier(0.22, 1, 0.36, 1); }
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
                        $isActiveNav = request()->is('skm') && str_contains($navHref, 'skm');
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
                <a href="{{ $nav['url'] ?? '#' }}" target="{{ $nav['target'] ?? '_self' }}" @if(($nav['target'] ?? '_self') === '_blank') rel="noopener noreferrer" @endif onclick="document.getElementById('mobile-nav-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-md hover:bg-[#F4F7FA] hover:text-[#123B63]">{{ $nav['label'] }}</a>
            @endif
        @endforeach
    </div>
</header>
<!-- END: MainNavbar -->

<main>
    <section class="py-12 sm:py-16 bg-[#F4F7FA] border-b border-slate-200/80" data-purpose="skm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Header & CTA Card -->
            <div class="bg-[#123B63] text-white rounded-2xl border border-[#1E5B91]/40 p-8 sm:p-10 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-3">
                        <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-sky-200">
                            <span class="w-2 h-2 rounded-full bg-[#3686C8]" aria-hidden="true"></span>
                            <span>Pelayanan Statistik Terpadu · BPS Kabupaten Manggarai</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                            Survei Kepuasan Masyarakat (SKM)
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-2xl">
                            <strong>Survei Kepuasan Masyarakat (SKM)</strong> adalah kegiatan pengukuran secara komprehensif mengenai tingkat kepuasan masyarakat terhadap kualitas layanan yang diberikan oleh penyelenggara pelayanan publik di lingkungan BPS Kabupaten Manggarai, mengacu pada <strong>PermenPANRB Nomor 14 Tahun 2017</strong>.
                        </p>
                    </div>

                    <div class="lg:col-span-4 flex flex-col items-start lg:items-end justify-center gap-3">
                        @if($skmLink !== '')
                            <a href="{{ $skmLink }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 min-h-[44px] rounded-lg bg-white hover:bg-sky-50 text-[#123B63] font-bold text-xs sm:text-sm transition-colors shadow-xs">
                                <span>Isi Kuesioner SKM</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-[#1E5B91]" aria-hidden="true"></i>
                            </a>
                            <p class="text-[11px] text-sky-200/90 lg:text-right">Partisipasi Anda membantu kami meningkatkan kualitas layanan statistik.</p>
                        @else
                            <button type="button" disabled class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 min-h-[44px] rounded-lg bg-white/80 text-[#123B63]/70 font-bold text-xs sm:text-sm cursor-not-allowed">
                                <span>Isi Kuesioner SKM</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                            </button>
                            <p class="text-[11px] text-sky-200/90 lg:text-right">Tautan survei SKM akan aktif setelah diatur oleh Admin di menu Layanan PST &amp; Aduan.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tujuan & Manfaat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl border border-slate-200/80 p-6 space-y-2 shadow-xs">
                    <div class="w-9 h-9 rounded-lg bg-[#F4F7FA] text-[#123B63] flex items-center justify-center">
                        <i class="fa-solid fa-bullseye text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-bold text-[#123B63]">Tujuan Pelaksanaan SKM</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Mengetahui tingkat kinerja unit Pelayanan Statistik Terpadu (PST) secara berkala sebagai bahan untuk menetapkan kebijakan peningkatan kualitas pelayanan publik.
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 p-6 space-y-2 shadow-xs">
                    <div class="w-9 h-9 rounded-lg bg-[#F4F7FA] text-[#123B63] flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-bold text-[#123B63]">Indeks Kepuasan Masyarakat (IKM)</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Hasil pengolahan kuesioner menghasilkan nilai Indeks Kepuasan Masyarakat (IKM) yang menjadi indikator keberhasilan pelayanan yang transparan, cepat, dan bebas biaya (Rp 0,-).
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 p-6 space-y-2 shadow-xs">
                    <div class="w-9 h-9 rounded-lg bg-[#F4F7FA] text-[#123B63] flex items-center justify-center">
                        <i class="fa-solid fa-handshake-angle text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-bold text-[#123B63]">Mendorong Partisipasi Publik</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Membuka ruang evaluasi objektif bagi akademisi, instansi pemerintah (OPD), pelaku usaha, dan masyarakat umum setelah menerima layanan data BPS Manggarai.
                    </p>
                </div>
            </div>

            <!-- 9 Unsur Pelayanan SKM -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#123B63]">9 Unsur Penilaian Survei Kepuasan Masyarakat</h2>
                    <p class="text-xs text-slate-500 mt-1">Berdasarkan Peraturan Menteri PANRB Nomor 14 Tahun 2017 tentang Pedoman Penyusunan Survei Kepuasan Masyarakat Unit Penyelenggara Pelayanan Publik.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                    @php
                        $unsurSkm = [
                            ['no' => '1', 'judul' => 'Persyaratan', 'ket' => 'Kesesuaian persyaratan teknis dan administratif pelayanan dengan jenis layanan yang diberikan.'],
                            ['no' => '2', 'judul' => 'Sistem, Mekanisme & Prosedur', 'ket' => 'Kemudahan tata cara pelayanan yang dibakukan bagi penerima maupun pemberi layanan.'],
                            ['no' => '3', 'judul' => 'Waktu Penyelesaian', 'ket' => 'Ketepatan jangka waktu yang diperlukan untuk menyelesaikan seluruh proses pelayanan.'],
                            ['no' => '4', 'judul' => 'Biaya / Tarif', 'ket' => 'Kejelasan dan kewajaran biaya pelayanan (layanan konsultasi & tabel dasar PST BPS bebas biaya / Rp 0,-).'],
                            ['no' => '5', 'judul' => 'Produk Spesifikasi Jenis Pelayanan', 'ket' => 'Kesesuaian hasil pelayanan data dan publikasi dengan standar yang telah ditetapkan.'],
                            ['no' => '6', 'judul' => 'Kompetensi Pelaksana', 'ket' => 'Kemampuan, pengetahuan, keahlian, dan keterampilan petugas PST dalam memberikan layanan statistik.'],
                            ['no' => '7', 'judul' => 'Perilaku Pelaksana', 'ket' => 'Sikap kesopanan dan keramahan petugas dalam melayani pengguna data.'],
                            ['no' => '8', 'judul' => 'Penanganan Pengaduan, Saran & Masukan', 'ket' => 'Ketersediaan dan tindak lanjut atas pengaduan serta aspirasi pengguna layanan.'],
                            ['no' => '9', 'judul' => 'Sarana & Prasarana', 'ket' => 'Kelayakan fasilitas fisik maupun layanan digital yang mendukung kenyamanan pengguna data.'],
                        ];
                    @endphp
                    @foreach($unsurSkm as $u)
                        <div class="rounded-xl border border-slate-200/80 p-4 bg-[#F4F7FA]/50 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-[#123B63] text-white font-bold text-[11px] flex items-center justify-center shrink-0">{{ $u['no'] }}</span>
                                <h3 class="font-bold text-[#123B63]">{{ $u['judul'] }}</h3>
                            </div>
                            <p class="text-slate-600 leading-relaxed">{{ $u['ket'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</main>

@include('frontend.partials.footer')
</body>
</html>
