@php
    $selectedKode = $selectedKode ?? 'VS.330';
    $klasifikasiGroups = [
        'PS — Perumusan Kebijakan di Bidang Statistik' => [
            'PS.000' => 'Pengkajian dan Pengusulan Kebijakan',
            'PS.100' => 'Penyiapan Kebijakan',
            'PS.200' => 'Masukan dan Dukungan dalam Penyusunan Kebijakan',
            'PS.300' => 'Pengembangan Desain dan Standardisasi',
            'PS.400' => 'Penetapan Norma, Standar, Prosedur dan Kriteria (NSPK)',
        ],
        'SS — Sensus Penduduk, Sensus Pertanian dan Sensus Ekonomi' => [
            'SS.000' => 'PERENCANAAN',
            'SS.010' => 'Master Plan dan Network Planning',
            'SS.020' => 'Perumusan dan Penyusunan Bahan',
            'SS.021' => 'Penyiapan Bahan Penyusunan Rancangan Sensus',
            'SS.022' => 'Penyusunan Metode Pencacahan Sensus',
            'SS.023' => 'Penentuan Volume Sensus',
            'SS.024' => 'Penyusunan Desain Penarikan Sampel',
            'SS.025' => 'Penyusunan Kerangka Sampel',
            'SS.030' => 'Studi Pendahuluan (Desk Study)',
            'SS.100' => 'PERSIAPAN KEGIATAN SENSUS',
            'SS.110' => 'Penyusunan Rancangan Organisasi',
            'SS.120' => 'Penyusunan Kuesioner',
            'SS.130' => 'Penyusunan Konsep dan Definisi',
            'SS.140' => 'Penyusunan Metodologi (Organisasi, Lapangan, Ukuran Statistik)',
            'SS.150' => 'Penyusunan Buku Pedoman (Pencacahan, Pengawasan dan Pengolahan)',
            'SS.160' => 'Penyusunan Peta Wilayah Kerja dan Muatan Peta Wilayah',
            'SS.170' => 'Penyusunan Pedoman Sosialisasi',
            'SS.180' => 'Penyusunan Program Pengolahan (Rule Validasi, Pemeriksaan, Entri, Tabulasi)',
            'SS.190' => 'Koordinasi Intern / Ekstern',
            'SS.200' => 'PELATIHAN / UJICOBA SENSUS',
            'SS.210' => 'Pelatihan Instruktur',
            'SS.220' => 'Pelatihan Petugas',
            'SS.230' => 'Pelatihan Petugas Pengolahan',
            'SS.240' => 'Perancangan Tabel',
            'SS.250' => 'Pelaksanaan Ujicoba Kuesioner Sensus (Reliabilitas Kuesioner & Sistem Pengolahan)',
            'SS.260' => 'Pelaksanaan Ujicoba Kuesioner Metodologi Sensus (Pencacahan, Organisasi & Jumlah Sampel)',
            'SS.300' => 'PELAKSANAAN LAPANGAN SENSUS',
            'SS.310' => 'Listing',
            'SS.320' => 'Pemilihan Sampel',
            'SS.330' => 'Pengumpulan Data',
            'SS.340' => 'Pemeriksaan Data',
            'SS.350' => 'Pengawasan Lapangan',
            'SS.360' => 'Monitoring Kualitas',
            'SS.400' => 'PENGOLAHAN SENSUS',
            'SS.410' => 'Pengelolaan Dokumen (Penerimaan/Pengiriman, Pengelompokkan/Batching)',
            'SS.420' => 'Pemeriksaan Dokumen dan Pengkodean (Editing/Coding)',
            'SS.430' => 'Perekaman Data (Entri/Scanner)',
            'SS.440' => 'Tabulasi Data',
            'SS.450' => 'Pemeriksaan Tabulasi',
            'SS.460' => 'Laporan Konsistensi Tabulasi',
            'SS.500' => 'ANALISIS DAN PENYAJIAN HASIL SENSUS',
            'SS.510' => 'Pembahasan Angka Hasil Pengolahan',
            'SS.520' => 'Penyusunan Angka Sementara',
            'SS.530' => 'Penyusunan Angka Tetap',
            'SS.540' => 'Penyusunan / Pembahasan Draft Publikasi',
            'SS.550' => 'Analisis Data Sensus',
            'SS.560' => 'Penyusunan Diseminasi Hasil Sensus',
            'SS.600' => 'DISEMINASI HASIL SENSUS',
            'SS.610' => 'Penyusunan Bahan Diseminasi (Leaflet, Booklet, Website, CD & Sejenisnya)',
            'SS.620' => 'Sosialisasi Hasil Sensus Melalui Berbagai Media',
            'SS.630' => 'Layanan Promosi Statistik',
        ],
        'VS — Survei' => [
            'VS.000' => 'PERENCANAAN',
            'VS.010' => 'Master Plan dan Network Planning',
            'VS.020' => 'Perumusan dan Penyusunan Bahan',
            'VS.021' => 'Penyiapan Bahan Penyusunan Rancangan Survei',
            'VS.022' => 'Penyusunan Metode Pencacahan Survei',
            'VS.023' => 'Penentuan Volume Survei',
            'VS.024' => 'Penyusunan Desain Penarikan Sampel',
            'VS.025' => 'Penyusunan Kerangka Sampel',
            'VS.030' => 'Studi Pendahuluan (Desk Study)',
            'VS.100' => 'PERSIAPAN SURVEI',
            'VS.110' => 'Rancangan Organisasi',
            'VS.120' => 'Penyusunan Kuesioner',
            'VS.130' => 'Penyusunan Konsep dan Definisi',
            'VS.140' => 'Penyusunan Metodologi (Organisasi, Lapangan, Ukuran Statistik)',
            'VS.150' => 'Penyusunan Buku Pedoman (Pencacahan, Pengawasan, Pengolahan)',
            'VS.160' => 'Penyusunan Peta Wilayah Kerja dan Muatan Peta Wilayah',
            'VS.170' => 'Penyusunan Pedoman Sosialisasi',
            'VS.180' => 'Penyusunan Program Pengolahan (Rule Validasi, Pemeriksaan, Entri, Tabulasi)',
            'VS.190' => 'Koordinasi Intern / Ekstern',
            'VS.200' => 'PELATIHAN / UJICOBA',
            'VS.210' => 'Pelatihan Instruktur',
            'VS.220' => 'Pelatihan Petugas',
            'VS.230' => 'Pelatihan Petugas Pengolahan',
            'VS.240' => 'Perancangan Tabel',
            'VS.250' => 'Pelaksanaan Ujicoba Kuesioner Survei (Reliabilitas Kuesioner & Sistem Pengolahan)',
            'VS.260' => 'Pelaksanaan Ujicoba Kuesioner Metodologi Survei (Pencacahan, Organisasi & Jumlah Sampel)',
            'VS.300' => 'PELAKSANAAN LAPANGAN',
            'VS.310' => 'Listing',
            'VS.320' => 'Pemilihan Sampel',
            'VS.330' => 'Pengumpulan Data',
            'VS.340' => 'Pemeriksaan Data',
            'VS.350' => 'Pengawasan Lapangan',
            'VS.360' => 'Monitoring Kualitas',
            'VS.400' => 'PENGOLAHAN',
            'VS.410' => 'Pengelolaan Dokumen (Penerimaan/Pengiriman, Pengelompokkan/Batching)',
            'VS.420' => 'Pemeriksaan Dokumen dan Pengkodean (Editing/Coding)',
            'VS.430' => 'Perekaman Data (Entri/Scanner)',
            'VS.440' => 'Tabulasi Data',
            'VS.450' => 'Pemeriksaan Tabulasi',
            'VS.460' => 'Laporan Konsistensi Tabulasi',
            'VS.500' => 'ANALISIS DAN PENYAJIAN HASIL SURVEI',
            'VS.510' => 'Pembahasan Angka Hasil Pengolahan',
            'VS.520' => 'Penyusunan Angka Sementara',
            'VS.530' => 'Penyusunan Angka Proyeksi / Ramalan',
            'VS.540' => 'Penyusunan Angka Tetap',
            'VS.550' => 'Penyusunan / Pembahasan Draft Publikasi',
            'VS.560' => 'Analisis Data Survei',
            'VS.570' => 'Penyusunan Diseminasi Hasil Survei',
            'VS.600' => 'DISEMINASI HASIL SURVEI',
            'VS.610' => 'Penyusunan Bahan Diseminasi (Leaflet, Booklet, Website, CD & Sejenisnya)',
            'VS.620' => 'Sosialisasi Hasil Survei Melalui Berbagai Media',
            'VS.630' => 'Layanan Promosi Statistik',
        ],
        'KS — Konsolidasi Data Statistik' => [
            'KS.000' => 'Kompilasi Data',
            'KS.100' => 'Analisis Data',
            'KS.200' => 'Penyusunan Publikasi Evaluasi dan Pelaporan Sensus, Survei dan Konsolidasi Data',
        ],
    ];

    $allKnownCodes = [];
    foreach ($klasifikasiGroups as $items) {
        foreach ($items as $code => $label) {
            $allKnownCodes[$code] = true;
        }
    }
    $flatOptions = [];
    if (!empty($selectedKode) && !isset($allKnownCodes[$selectedKode])) {
        $flatOptions[] = [
            'code'  => $selectedKode,
            'desc'  => 'Kode Sebelumnya',
            'group' => 'Lainnya',
        ];
    }
    foreach ($klasifikasiGroups as $groupLabel => $items) {
        foreach ($items as $code => $desc) {
            $flatOptions[] = [
                'code'  => $code,
                'desc'  => $desc,
                'group' => $groupLabel,
            ];
        }
    }
@endphp

<div class="relative" x-data="{
    open: false,
    search: '',
    selected: @js($selectedKode),
    options: @js($flatOptions),
    get selectedLabel() {
        const found = this.options.find(o => o.code === this.selected);
        return found ? `${found.code} — ${found.desc}` : (this.selected || '-- Pilih Kode Klasifikasi --');
    },
    get filteredGroups() {
        const q = this.search.trim().toLowerCase();
        const groups = {};
        for (const opt of this.options) {
            if (!q || opt.code.toLowerCase().includes(q) || opt.desc.toLowerCase().includes(q) || opt.group.toLowerCase().includes(q)) {
                if (!groups[opt.group]) groups[opt.group] = [];
                groups[opt.group].push(opt);
            }
        }
        return groups;
    },
    pick(code) {
        this.selected = code;
        this.open = false;
        this.search = '';
    }
}" @click.outside="open = false" @keydown.escape.window="open = false">
    <input type="hidden" name="kode_klasifikasi" :value="selected">

    <button type="button" @click="open = !open; if (open) $nextTick(() => $refs.kodeSearch.focus())"
        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-left text-xs font-mono text-slate-800 flex items-center justify-between gap-2 focus:outline-none focus:ring-2 focus:ring-bps-blue focus:border-bps-blue">
        <span class="truncate" x-text="selectedLabel"></span>
        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''"></i>
    </button>

    <div x-show="open" x-cloak x-transition
        class="absolute left-0 right-0 z-50 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl overflow-hidden">
        <div class="p-2 border-b border-slate-100 bg-slate-50">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-[11px] absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" x-ref="kodeSearch" x-model="search"
                    placeholder="Cari kode atau uraian (misal: VS.330, Sensus, Tabulasi)..."
                    class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-bps-blue focus:ring-1 focus:ring-bps-blue">
            </div>
        </div>

        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
            <template x-for="(items, groupName) in filteredGroups" :key="groupName">
                <div>
                    <div class="px-3 py-1.5 bg-slate-100/80 text-[10px] font-extrabold text-slate-600 uppercase tracking-wider sticky top-0" x-text="groupName"></div>
                    <template x-for="item in items" :key="item.code">
                        <button type="button" @click="pick(item.code)"
                            class="w-full text-left px-3 py-2 text-xs hover:bg-blue-50 flex items-start gap-2 transition-colors"
                            :class="selected === item.code ? 'bg-blue-50 text-bps-blue font-bold' : 'text-slate-700'">
                            <span class="font-mono font-bold shrink-0" x-text="item.code"></span>
                            <span class="text-slate-600" x-text="'— ' + item.desc"></span>
                        </button>
                    </template>
                </div>
            </template>

            <div x-show="Object.keys(filteredGroups).length === 0" class="p-4 text-center text-xs text-slate-400">
                Tidak ada kode klasifikasi yang cocok.
            </div>
        </div>
    </div>
</div>
