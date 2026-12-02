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
    <title>{{ $question->judul }} - Konsultasi Q&amp;A | {{ $brandName }}</title>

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
            <img src="{{ asset('images/logo_pst.png') }}" alt="Logo PST BPS" width="36" height="44" class="h-8 sm:h-10 w-auto object-contain">
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1 text-[13px] font-medium text-slate-600">
            @foreach($navMenus as $nav)
                @if(!empty($nav['is_active']))
                    @php
                        $isSkmMenu   = strtolower(trim($nav['label'] ?? '')) === 'skm';
                        $navHref     = ($isSkmMenu && !empty($fs['skm_link'])) ? $fs['skm_link'] : ($nav['url'] ?? '#');
                        $navTarget   = ($isSkmMenu && !empty($fs['skm_link'])) ? '_blank' : ($nav['target'] ?? '_self');
                        $isActiveNav = request()->is('konsultasi*') && str_contains($nav['url'] ?? '', 'konsultasi');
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
        </div>
    </div>
</header>
<!-- END: MainNavbar -->

<main>
    <section class="py-10 sm:py-14 bg-[#F4F7FA] border-b border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <a href="{{ route('konsultasi.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1E5B91] hover:text-[#123B63]">
                    <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i>
                    <span>Kembali ke Daftar Pertanyaan</span>
                </a>
            </div>

            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Question Card -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-[#F4F7FA] border border-slate-200 text-[11px] font-semibold text-[#123B63]">{{ $question->kategori }}</span>
                        @if($question->is_resolved)
                            <span class="px-2.5 py-0.5 rounded-md bg-emerald-600 text-white text-[11px] font-semibold">
                                <i class="fa-solid fa-check mr-1 text-[10px]" aria-hidden="true"></i>Terjawab
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-semibold">
                                Menunggu Jawaban
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#123B63] leading-snug">
                        {{ $question->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                        <span>Ditanyakan <strong>{{ $question->created_at->translatedFormat('d M Y, H:i') }}</strong></span>
                        <span>Dilihat <strong class="tabular-nums">{{ $question->views }}</strong> kali</span>
                        <span><strong class="tabular-nums">{{ $question->answers->count() }}</strong> jawaban</span>
                    </div>
                </div>

                <div class="flex gap-5 items-start">
                    <!-- Stack Overflow Vote Column -->
                    <div class="flex flex-col items-center gap-1 shrink-0 pt-1">
                        <form method="POST" action="{{ route('konsultasi.vote', $question->id) }}">
                            @csrf
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" title="Vote naik" class="w-9 h-9 rounded-full border border-slate-200 hover:border-[#1E5B91] hover:bg-sky-50 text-slate-600 hover:text-[#1E5B91] flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-caret-up text-base" aria-hidden="true"></i>
                            </button>
                        </form>
                        <span class="text-base font-extrabold text-[#123B63] tabular-nums py-0.5">{{ $question->votes }}</span>
                        <form method="POST" action="{{ route('konsultasi.vote', $question->id) }}">
                            @csrf
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" title="Vote turun" class="w-9 h-9 rounded-full border border-slate-200 hover:border-slate-400 hover:bg-slate-50 text-slate-500 flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-caret-down text-base" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Question Body -->
                    <div class="min-w-0 flex-1 space-y-5">
                        <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $question->isi }}</div>

                        <div class="flex justify-end">
                            <div class="bg-[#F4F7FA] border border-slate-200/80 rounded-lg px-3.5 py-2.5 text-xs">
                                <div class="text-[10px] text-slate-400">Penanya</div>
                                <div class="font-bold text-[#123B63]">{{ $question->penanya_nama }}</div>
                                @if($question->penanya_instansi)
                                    <div class="text-[11px] text-slate-500">{{ $question->penanya_instansi }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Answers List -->
            <div class="space-y-4">
                <h2 class="text-base font-bold text-[#123B63]">
                    {{ $question->answers->count() }} Jawaban
                </h2>

                @forelse($question->answers as $ans)
                    <div class="bg-white rounded-xl border {{ $ans->is_accepted ? 'border-emerald-400 ring-1 ring-emerald-200' : 'border-slate-200/80' }} p-6 shadow-xs flex gap-5 items-start">
                        <!-- Answer Vote & Accepted Column -->
                        <div class="flex flex-col items-center gap-1 shrink-0">
                            <form method="POST" action="{{ route('konsultasi.answer.vote', $ans->id) }}">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button type="submit" title="Vote naik" class="w-8 h-8 rounded-full border border-slate-200 hover:border-[#1E5B91] hover:bg-sky-50 text-slate-600 hover:text-[#1E5B91] flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-caret-up" aria-hidden="true"></i>
                                </button>
                            </form>
                            <span class="text-sm font-extrabold text-[#123B63] tabular-nums">{{ $ans->votes }}</span>
                            <form method="POST" action="{{ route('konsultasi.answer.vote', $ans->id) }}">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button type="submit" title="Vote turun" class="w-8 h-8 rounded-full border border-slate-200 hover:border-slate-400 hover:bg-slate-50 text-slate-500 flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-caret-down" aria-hidden="true"></i>
                                </button>
                            </form>

                            @if($ans->is_accepted)
                                <div class="mt-2 w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center" title="Jawaban Terbaik">
                                    <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Answer Body -->
                        <div class="min-w-0 flex-1 space-y-4">
                            @if($ans->is_accepted)
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                    <span>Jawaban Terbaik / Terverifikasi</span>
                                </div>
                            @endif

                            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $ans->isi }}</div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                                <div>
                                    @auth
                                        @if(!$ans->is_accepted)
                                            <form method="POST" action="{{ route('konsultasi.answer.accept', $ans->id) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[11px] font-semibold transition-colors">
                                                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                                                    <span>Tandai Jawaban Terbaik</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>

                                <div class="text-right text-xs">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <span class="font-bold text-[#123B63]">{{ $ans->penjawab_nama }}</span>
                                        @if($ans->user_id)
                                            <span class="px-2 py-0.5 rounded bg-[#123B63] text-white text-[10px] font-semibold">Petugas BPS</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-400">Dijawab {{ $ans->created_at->translatedFormat('d M Y, H:i') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl border border-slate-200/80 p-6 text-center text-xs text-slate-500">
                        Belum ada jawaban resmi dari Admin BPS Manggarai untuk pertanyaan ini.
                    </div>
                @endforelse
            </div>

            <!-- Answer Form (Admin / Petugas BPS Only) -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
                @auth
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-bold text-[#123B63]">Tulis Jawaban Resmi Admin</h3>
                        <span class="px-2.5 py-1 rounded-md bg-[#F4F7FA] text-[#123B63] text-[11px] font-semibold">
                            Masuk sebagai: {{ auth()->user()->name }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('konsultasi.answer', $question->id) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="jawab-isi" class="block text-xs font-semibold text-slate-700 mb-1">Jawaban <span class="text-rose-600">*</span></label>
                            <textarea id="jawab-isi" name="isi" rows="5" required placeholder="Tuliskan penjelasan, referensi tabel/publikasi, atau langkah solusi secara jelas..." class="w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-lg border border-slate-200 focus:border-[#1E5B91] focus:ring-1 focus:ring-[#1E5B91]">{{ old('isi') }}</textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs sm:text-sm font-semibold transition-colors">
                                Kirim Jawaban Resmi
                            </button>
                        </div>
                    </form>
                @else
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-[#123B63]">Jawaban Diberikan oleh Admin BPS</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Pertanyaan Anda akan ditinjau dan dijawab langsung oleh Admin / Petugas PST BPS Kabupaten Manggarai.</p>
                        </div>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#1E5B91] hover:bg-[#123B63] text-white text-xs font-semibold transition-colors shrink-0">
                            <span>Masuk sebagai Admin</span>
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </section>
</main>

@include('frontend.partials.footer')
</body>
</html>
