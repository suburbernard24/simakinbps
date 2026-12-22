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

        $logoFavicon   = FrontendSetting::imageUrl($fs['img_logo_natas'] ?? null, 'images/LogoFE_natas.webp');
        $logoBps       = FrontendSetting::imageUrl($fs['img_logo_bps'] ?? null, 'images/logo_bps.png');
        $logoNatas     = FrontendSetting::imageUrl($fs['img_logo_natas'] ?? null, 'images/LogoFE_natas.webp');
        $logoPst       = FrontendSetting::imageUrl($fs['img_logo_pst'] ?? null, 'images/logo_pst.png');

        $navMenus      = FrontendSetting::getNavMenu();
    @endphp
    <title>Daftar Tabel Dinamis - {{ $publikasiJudul }} | {{ $brandName }}</title>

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
@include('frontend.partials.seo', [
    'seoTitle' => 'Daftar Tabel Dinamis - ' . $publikasiJudul . ' | ' . $brandName,
    'seoDesc'  => 'Daftar tabel dinamis ' . $publikasiJudul . ' resmi BPS Kabupaten Manggarai.',
])
</head>
<body class="bg-[#F4F7FA] text-slate-800 antialiased selection:bg-[#1E5B91] selection:text-white">

<!-- BEGIN: MainNavbar -->
<header class="sticky top-0 z-40 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-6">
        <a class="flex items-center gap-3 shrink-0" href="{{ url('/') }}" title="{{ $brandName }} - {{ $brandTagline }}">
            <img src="{{ $logoNatas }}" alt="{{ $brandName }}" width="280" height="56" class="h-12 sm:h-14 w-auto max-w-[280px] sm:max-w-[360px] object-contain">
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-[13px] font-medium text-slate-600">
            @foreach($navMenus as $nav)
                @if(!empty($nav['is_active']))
                    @php
                        $navHref     = $nav['url'] ?? '#';
                        $navTarget   = $nav['target'] ?? '_self';
                        $isActiveNav = request()->is('publikasi*') && str_contains($navHref, 'publikasi');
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
            <a class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] rounded-md text-xs font-semibold bg-[#1E5B91] text-white hover:bg-[#123B63] transition-colors" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                <span>{{ $btnLabel }}</span>
            </a>
        </div>
    </div>
</header>
<!-- END: MainNavbar -->

<main>
    <section class="py-12 sm:py-16 bg-[#F4F7FA] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-2">
                    <a href="{{ route('publikasi') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E5B91] hover:text-[#123B63]">
                        <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i>
                        <span>Kembali ke Katalog Publikasi</span>
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#123B63] tracking-tight">
                        Daftar Tabel Dinamis
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600">
                        {{ $publikasiJudul }}
                    </p>
                </div>

                <form method="GET" action="{{ route('publikasi.tabel', $kategori) }}" class="flex gap-2 w-full sm:w-auto">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul tabel..." class="w-full sm:w-64 text-xs px-3.5 py-2.5 rounded-lg border border-slate-200 bg-white focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">
                    <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#123B63] hover:bg-[#1E5B91] text-white text-xs font-semibold transition-colors">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Filter per Publikasi -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('publikasi.tabel') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $kategori === null ? 'bg-[#123B63] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Semua Publikasi
                </a>
                @foreach($publikasiMap as $slug => $label)
                    <a href="{{ route('publikasi.tabel', $slug) }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $kategori === $slug ? 'bg-[#123B63] text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Tabel Daftar Tabel Dinamis (Format Katalog Tabel Dinamis BPS) -->
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-[#123B63] text-white font-bold uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="p-3.5 w-24 text-center border-r border-blue-800/50">Nomor Tabel</th>
                                <th class="p-3.5 min-w-[260px] border-r border-blue-800/50">Judul Tabel</th>
                                <th class="p-3.5 w-36 text-center border-r border-blue-800/50">Sudah menjadi Tabel Dinamis?</th>
                                <th class="p-3.5 w-32 text-center border-r border-blue-800/50">Perkiraan Tahun Data</th>
                                <th class="p-3.5 w-32 text-center border-r border-blue-800/50">Metode Kompilasi</th>
                                <th class="p-3.5 w-20 text-center border-r border-blue-800/50">Wajib DDA</th>
                                <th class="p-3.5 w-24 text-center border-r border-blue-800/50">Entri Simdasi</th>
                                <th class="p-3.5 min-w-[180px] border-r border-blue-800/50">Keterangan</th>
                                <th class="p-3.5 w-36 text-center">Kondisi / Link</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($tabels as $idx => $row)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="p-3.5 text-center font-bold text-slate-700 tabular-nums border-r border-slate-100">{{ $row->nomor_tabel ?: ($idx + 1) }}</td>
                                    <td class="p-3.5 font-semibold text-[#123B63] border-r border-slate-100">
                                        <div>{{ $row->judul }}</div>
                                        @if($row->halaman)
                                            <div class="text-[10px] font-normal text-slate-400 mt-0.5">Halaman: {{ $row->halaman }}</div>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-center border-r border-slate-100">
                                        @if($row->sudah_muncul)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fa-solid fa-check text-[9px]" aria-hidden="true"></i>
                                                <span>Sudah</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                Belum
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-center text-slate-600 tabular-nums border-r border-slate-100">{{ $row->tahun_data ?: '-' }}</td>
                                    <td class="p-3.5 text-center text-slate-600 border-r border-slate-100">{{ $row->metode_kompilasi ?: '-' }}</td>
                                    <td class="p-3.5 text-center font-bold border-r border-slate-100">
                                        @if(strtolower((string) $row->wajib_dda) === 'v')
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-emerald-50 text-emerald-700">v</span>
                                        @elseif(strtolower((string) $row->wajib_dda) === 'x')
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-slate-100 text-slate-500">x</span>
                                        @else
                                            <span class="text-slate-400">{{ $row->wajib_dda ?: '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-center font-bold border-r border-slate-100">
                                        @if(strtolower((string) $row->entri_simdasi) === 'v')
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-emerald-50 text-emerald-700">v</span>
                                        @elseif(strtolower((string) $row->entri_simdasi) === 'x')
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-slate-100 text-slate-500">x</span>
                                        @else
                                            <span class="text-slate-400">{{ $row->entri_simdasi ?: '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-slate-600 text-[11px] leading-relaxed border-r border-slate-100">{{ $row->keterangan ?: '-' }}</td>
                                    <td class="p-3.5 text-center">
                                        @if($row->sudah_muncul && $row->link_url)
                                            <a href="{{ $row->link_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-[#1E5B91] hover:bg-[#123B63] text-white text-[11px] font-semibold transition-colors">
                                                <span>Buka Tabel</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]" aria-hidden="true"></i>
                                            </a>
                                        @elseif($row->kondisi)
                                            <span class="text-[11px] font-medium text-slate-600">{{ $row->kondisi }}</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="p-8 text-center text-slate-500">
                                        Tidak ada tabel yang cocok dengan pencarian Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</main>

@include('frontend.partials.footer')
</body>
</html>
