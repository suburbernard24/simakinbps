<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi CKP Digital - SIMAKINBPS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/simakin-favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased flex flex-col">

    <!-- 1. Header SIMAKINBPS -->
    <header class="bg-white border-b border-slate-200 shadow-xs sticky top-0 z-30">
        <div class="max-w-xl mx-auto px-4 py-3.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/simakin.png') }}" alt="SIMAKINBPS" class="h-9 w-auto object-contain">
                <div class="border-l border-slate-200 pl-3">
                    <p class="text-xs font-extrabold tracking-tight text-slate-900">Verifikasi Dokumen CKP</p>
                    <p class="text-[10px] font-semibold text-slate-500">BPS Kabupaten Manggarai</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-extrabold uppercase tracking-wider">
                Resmi Digital
            </span>
        </div>
    </header>

    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-6 sm:py-8 space-y-5">

        @if($verifyState === 'valid' && $approval && $pegawai)
            <!-- 2. Card Status Persetujuan Hijau -->
            <div class="rounded-3xl bg-gradient-to-br from-emerald-600 to-emerald-700 text-white p-5 sm:p-6 shadow-lg shadow-emerald-600/20">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0 relative">
                        <i class="fa-solid fa-shield-halved text-2xl text-white"></i>
                        <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-white text-emerald-600 flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-check text-xs font-black"></i>
                        </span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-200 text-sm"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-100">Dokumen Terverifikasi</span>
                        </div>
                        <h1 class="text-lg sm:text-xl font-black leading-snug mt-0.5 text-white">
                            CKP Pegawai telah disetujui
                        </h1>
                        <p class="text-xs text-emerald-100 mt-1">
                            Tanda tangan elektronik Kepala BPS pada dokumen {{ $approval->jenis_dokumen }} dinyatakan sah dan sesuai data sistem.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. Foto & Identitas Pegawai Ringkas -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
                <div class="flex items-center gap-4">
                    <img src="{{ $pegawai->avatar_url }}"
                         alt="{{ $pegawai->name }}"
                         class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover ring-4 ring-emerald-50 border border-slate-200 shrink-0 shadow-xs">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 leading-tight break-words">
                            {{ $pegawai->name }}
                        </h2>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold">
                                <i class="fa-solid fa-id-badge text-[10px]"></i>
                                <span>Mitra BPS &bull; {{ $pegawai->role_display }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-bold">
                                <i class="fa-solid fa-sitemap text-[10px]"></i>
                                <span>{{ $timKerja }}</span>
                            </span>
                        </div>

                        <p class="text-xs sm:text-sm font-semibold text-slate-600 pt-0.5">
                            {{ $pegawai->jabatan ?? 'Pegawai BPS Kabupaten Manggarai' }}
                            @if($pegawai->golongan)
                                <span class="text-slate-400 font-normal">({{ $pegawai->golongan }})</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4. Card IDENTITAS PEGAWAI -->
            <div class="bg-slate-50 rounded-3xl border border-slate-200/90 p-5 sm:p-6 space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <i class="fa-solid fa-address-card text-slate-400"></i>
                    <span>IDENTITAS PEGAWAI</span>
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center gap-3.5 bg-white p-3.5 rounded-2xl border border-slate-200/70">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-fingerprint text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">NIP</p>
                            <p class="text-xs sm:text-sm font-mono font-bold text-slate-800">{{ $pegawai->nip ?: '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 bg-white p-3.5 rounded-2xl border border-slate-200/70">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</p>
                            <p class="text-xs sm:text-sm font-semibold text-slate-800 break-all">{{ $maskedEmail }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 bg-white p-3.5 rounded-2xl border border-slate-200/70">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor HP</p>
                            <p class="text-xs sm:text-sm font-mono font-semibold text-slate-800">{{ $maskedPhone }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Card INFORMASI PERSETUJUAN CKP -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <i class="fa-solid fa-file-signature text-emerald-600"></i>
                    <span>INFORMASI PERSETUJUAN CKP</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Jenis Dokumen</span>
                        <span class="font-extrabold text-slate-900 mt-0.5 block">{{ $approval->jenis_dokumen }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Periode CKP</span>
                        <span class="font-extrabold text-slate-900 mt-0.5 block">{{ $daftarBulan[$approval->bulan] ?? $approval->bulan }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tahun Penilaian</span>
                        <span class="font-extrabold text-slate-900 mt-0.5 block">{{ $approval->tahun }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200/70">
                        <span class="text-[10px] font-bold uppercase text-emerald-600 block">Status</span>
                        <span class="font-extrabold text-emerald-700 mt-0.5 inline-flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> Disetujui
                        </span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Pejabat yang Menyetujui</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $approval->approver_name ?? ($approval->approver->name ?? '-') }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Jabatan Pejabat Penilai</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $approval->approver_jabatan ?? 'Kepala BPS Kabupaten Manggarai' }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tanggal Persetujuan</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $approval->approved_at ? $approval->approved_at->translatedFormat('d M Y, H:i') . ' WITA' : '-' }}</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Kode Verifikasi Dokumen</span>
                        <span class="font-mono font-extrabold text-blue-700 mt-0.5 block">{{ $approval->verification_code ?? '-' }}</span>
                    </div>
                </div>
            </div>

        @elseif($verifyState === 'invalidated' && $approval)
            <div class="rounded-3xl bg-amber-600 text-white p-6 shadow-lg">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black">Persetujuan Tidak Berlaku</h1>
                        <p class="text-xs text-amber-100 mt-1 leading-relaxed">
                            Data CKP pada dokumen ini telah mengalami perubahan setelah disetujui sehingga tanda tangan digital sebelumnya dinonaktifkan. Dokumen memerlukan pengajuan dan persetujuan ulang Kepala BPS.
                        </p>
                    </div>
                </div>
            </div>
        @elseif($verifyState === 'unapproved')
            <div class="rounded-3xl bg-amber-600 text-white p-6 shadow-lg">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-clock text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black">Dokumen Belum Disetujui</h1>
                        <p class="text-xs text-amber-100 mt-1">
                            Dokumen CKP ini belum mendapatkan persetujuan resmi dari Kepala BPS Kabupaten Manggarai.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-3xl bg-rose-600 text-white p-6 shadow-lg">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-xmark text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black">Dokumen Tidak Dapat Diverifikasi</h1>
                        <p class="text-xs text-rose-100 mt-1">
                            Token verifikasi QR Code tidak ditemukan atau tidak terdaftar pada sistem SIMAKINBPS. Pastikan Anda memindai QR Code dari dokumen CKP resmi.
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </main>

    <footer class="py-5 text-center text-[11px] text-slate-400">
        &copy; {{ date('Y') }} SIMAKINBPS &bull; Badan Pusat Statistik Kabupaten Manggarai
    </footer>
</body>
</html>
