@props([
    'cards' => [],
])

<div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs space-y-8">
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
            Selamat Datang di <span class="text-emerald-600">SIMAKINBPS</span>
        </h2>
    </div>

    @if(count($cards) > 0)
    <div class="space-y-3">
        <h3 class="text-sm font-bold text-slate-700">Dashboard</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($cards as $card)
                @php
                    $isAmber = ($card['tone'] ?? 'green') === 'amber';
                    $bgClass = $isAmber
                        ? 'bg-amber-500 hover:bg-amber-600'
                        : 'bg-lime-600 hover:bg-lime-700';
                @endphp
                <a href="{{ $card['href'] ?? '#' }}"
                   class="{{ $bgClass }} text-white rounded-xl p-5 flex flex-col items-center justify-center text-center min-h-[116px] shadow-xs transition-colors">
                    <span class="text-3xl font-extrabold leading-none">{{ $card['value'] ?? '0' }}</span>
                    <span class="text-[11px] font-medium mt-2.5 leading-snug opacity-95">{{ $card['label'] ?? '' }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center pt-2 border-t border-slate-100">
        <div class="lg:col-span-7 space-y-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
            <h3 class="text-base font-bold text-slate-800">Tentang Aplikasi</h3>
            <p>
                <strong>SIMAKINBPS</strong> merupakan aplikasi berbasis web untuk mendukung penyelenggaraan Pengelolaan Kinerja ASN di lingkungan <strong>Badan Pusat Statistik Kabupaten Manggarai</strong>.
            </p>
            <p>Sesuai <strong>PermenPAN RB 6 Tahun 2022 Tentang Pengelolaan Kinerja ASN</strong>, Pengelolaan Kinerja Pegawai terdiri atas:</p>
            <ol class="list-alpha pl-5 space-y-1 text-xs">
                <li>Perencanaan Kinerja yang meliputi penetapan dan klarifikasi Ekspektasi;</li>
                <li>Pelaksanaan, pemantauan, dan pembinaan kinerja Pegawai yang meliputi pendokumentasian kinerja dan pemberian Umpan Balik;</li>
                <li>Penilaian kinerja pegawai yang meliputi evaluasi kinerja pegawai; dan</li>
                <li>Tindak lanjut hasil evaluasi kinerja pegawai.</li>
            </ol>
            <p class="text-xs">
                Aplikasi SIMAKINBPS membantu dalam perencanaan, alokasi pekerjaan, dan capaian kinerja (CKP) dari level unit kerja sampai dengan level pegawai di lingkungan BPS Kabupaten Manggarai.
            </p>
        </div>
        <div class="lg:col-span-5 flex justify-center">
            <div class="w-full max-w-xs rounded-2xl bg-slate-50 border border-slate-200/70 p-6 flex flex-col items-center text-center gap-3">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <p class="text-sm font-bold text-slate-800">Manajemen Kinerja Terintegrasi</p>
                <p class="text-xs text-slate-500">BPS Kabupaten Manggarai</p>
            </div>
        </div>
    </div>
</div>
