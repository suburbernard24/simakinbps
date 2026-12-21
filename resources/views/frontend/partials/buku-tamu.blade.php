<!-- BEGIN: BukuTamuSection -->
<section class="reveal-on-scroll py-14 sm:py-16 bg-[#F4F7FA] border-b border-slate-200/80" data-purpose="buku-tamu" id="buku-tamu">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-[#123B63] text-white border border-[#1E5B91]/40 shadow-sm">
            <!-- Subtle decorative grid/accent -->
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-8 p-8 sm:p-10 lg:p-12 space-y-4">
                    <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-sky-200">
                        <span class="w-2 h-2 rounded-full bg-[#3686C8]" aria-hidden="true"></span>
                        <span>Pelayanan Statistik Terpadu · Digilib BPS Republik indonesia</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-tight">
                        Buku Tamu Digital Pelayanan Statistik Terpadu
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed max-w-2xl">
                        Pencatatan kehadiran pengunjung Pelayanan Statistik Terpadu (PST) BPS Kabupaten Manggarai sesuai standar <em class="italic">digilib guestbook</em> BPS RI.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-sky-100/90">
                        <div class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-[#3686C8]" aria-hidden="true"></i>
                            <span>Terintegrasi Digilib BPS RI</span>
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-clock text-[#3686C8]" aria-hidden="true"></i>
                            <span>Registrasi Cepat &amp; Resmi</span>
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-[#3686C8]" aria-hidden="true"></i>
                            <span>Layanan Gratis (Rp 0,-)</span>
                        </div>
                    </div>
                </div>

                <!-- Right Action Panel -->
                <div class="lg:col-span-4 bg-white/5 lg:border-l border-t lg:border-t-0 border-white/10 p-8 sm:p-10 flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-4 h-full">
                    <div class="w-12 h-12 rounded-xl bg-white p-2 flex items-center justify-center shadow-xs">
                        <img src="{{ $logoPst ?? asset('images/logo_pst.png') }}" alt="Logo PST BPS" width="32" height="32" loading="lazy" decoding="async" class="w-full h-full object-contain">
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-white">Portal Guestbook Resmi</p>
                        <p class="text-xs text-slate-300 leading-relaxed">Silakan isi buku tamu kunjungan Anda melalui portal Digilib BPS RI.</p>
                    </div>
                    <a href="https://perpustakaan.bps.go.id/digilib/guestbook" target="_blank" rel="noopener noreferrer" class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 min-h-[44px] rounded-lg bg-white hover:bg-sky-50 text-[#123B63] font-bold text-xs sm:text-sm transition-colors shadow-xs">
                        <span>Akses Buku Tamu Digilib BPS RI</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs text-[#1E5B91]" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
