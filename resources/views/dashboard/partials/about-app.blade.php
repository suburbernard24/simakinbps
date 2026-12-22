<div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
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
            <img src="{{ !empty($appSettings['logo_path']) ? Storage::url($appSettings['logo_path']) : asset('images/simakin.png') }}"
                 alt="Logo SIMAKINBPS"
                 class="w-full max-w-[240px] h-auto object-contain" />
        </div>
    </div>
</div>
