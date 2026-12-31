<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $surat->jenisSurat->nama }} - {{ !empty($surat->nomor_surat) ? $surat->nomor_surat : ($surat->nomorSuratRecord->nomor_lengkap ?? 'Resmi') }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/simakin-favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    
    <!-- System fonts only — no external CDN for fast print loading -->

    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
            font-size: 12pt;
            line-height: 1.5;
        }

        .paper {
            background: #fff;
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm 20mm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            box-sizing: border-box;
            position: relative;
        }

        /* Kop Surat BPS */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 80px;
            text-align: center;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 75px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            vertical-align: middle;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 14pt;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .kop-text h3 {
            margin: 2px 0 0 0;
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
        }

        .kop-text p {
            margin: 4px 0 0 0;
            font-size: 9pt;
            font-weight: 400;
            color: #333;
        }

        /* Title */
        .doc-title {
            text-align: center;
            margin: 20px 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .doc-title h1 {
            margin: 0;
            font-size: 13pt;
            font-weight: 800;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-title p {
            margin: 3px 0 0 0;
            font-size: 11pt;
            font-weight: 600;
        }

        /* Content */
        .content {
            margin-top: 20px;
            text-align: justify;
        }

        .content p {
            margin-bottom: 12px;
        }

        /* Docx uploaded content — let inline styles from parseDocxToHtml take full control */
        .docx-content {
            margin-top: 0;
            text-align: left;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
        }

        /* Reset paragraph spacing override for docx — honour margin from inline style */
        div.docx-content p {
            margin: 0 !important;
        }

        /* Tables inside docx */
        .docx-content table {
            width: 100%;
            border-collapse: collapse;
        }

        .docx-content td, .docx-content th {
            vertical-align: top;
        }

        /* Embedded images inside docx */
        .docx-content img {
            max-width: 100%;
            height: auto;
        }

        /* Table Pegawai */
        .pegawai-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10.5pt;
        }

        .pegawai-table th, .pegawai-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }

        .pegawai-table th {
            background-color: #f8fafc;
            text-align: center;
            font-weight: bold;
        }

        /* Signature */
        .signature-block {
            margin-top: 35px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .signature-box {
            width: 250px;
            text-align: center;
        }

        .qr-tte {
            margin: 10px auto;
            width: 70px;
            height: 70px;
            border: 1px solid #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 8pt;
            color: #1565C0;
            font-family: sans-serif;
        }

        /* Print Controls floating bar */
        .print-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.9);
            color: #fff;
            padding: 10px 20px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 1000;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .print-btn {
            background: #1565C0;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 9999px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .print-btn:hover {
            background: #0D47A1;
        }

        .close-btn {
            background: transparent;
            color: #cbd5e1;
            border: none;
            font-size: 13px;
            cursor: pointer;
        }

        .close-btn:hover {
            color: #fff;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .paper {
                box-shadow: none;
                padding: 0;
                margin: 0;
                width: 100%;
                min-height: auto;
            }
            .print-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    @php
        $ttdMode = request('ttd', 'langsung');
        $isSrikandi = ($ttdMode === 'srikandi');
        $jenisKode = strtoupper($surat->jenisSurat->kode ?? '');
        $isSuratKeluar = $surat->penerimas->isNotEmpty() || !in_array($jenisKode, ['ST', 'SK'], true);
        $nomorDisplay = !empty($surat->nomor_surat)
            ? $surat->nomor_surat
            : ($surat->nomorSuratRecord->nomor_lengkap ?? 'B-...../5313/' . ($surat->kode_klasifikasi ?? 'OT.130') . '/' . date('Y'));
        $tanggalFormatted = \Carbon\Carbon::parse($surat->tanggal_surat ?? now())->translatedFormat('d F Y');
    @endphp

    <!-- Floating Print Toolbar -->
    <div class="print-bar" style="flex-wrap: wrap; justify-content: center; max-width: 95vw;">
        <span style="font-size: 12px; font-weight: 600;">Mode TTD:</span>
        <a href="{{ request()->fullUrlWithQuery(['ttd' => 'langsung']) }}"
           style="padding: 6px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600; text-decoration: none; {{ !$isSrikandi ? 'background:#10B981;color:#fff;' : 'background:rgba(255,255,255,0.12);color:#e2e8f0;' }}">
            TTD Langsung (Kosongan)
        </a>
        <a href="{{ request()->fullUrlWithQuery(['ttd' => 'srikandi']) }}"
           style="padding: 6px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600; text-decoration: none; {{ $isSrikandi ? 'background:#F59E0B;color:#111827;' : 'background:rgba(255,255,255,0.12);color:#e2e8f0;' }}">
            TTD SRIKANDI ($)
        </a>
        <button class="print-btn" style="background:#0F766E;" onclick="exportSuratWord()">
            Unduh Word (.doc)
        </button>
        <button class="print-btn" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg> Cetak / Simpan PDF
        </button>
        <button class="close-btn" onclick="window.close()">Tutup</button>
    </div>

    <div class="paper" id="surat-paper">
        @if($surat->isDibuatDiLuar())
            <!-- Naskah Asli Dokumen yang Diunggah (Identik dengan Dokumen Asli) -->
            <div class="content docx-content">
                {!! $renderedContent !!}
            </div>
        @elseif($jenisKode === 'ST')
            @php
                $isDenganSppd = (($surat->detail?->jenis_st ?: 'dengan_sppd') === 'dengan_sppd');
                $pegawaiUtama = $surat->pegawais->first()?->pegawai;
                $menimbangB = trim((string) ($surat->detail?->dasar_penetapan ?: $surat->perihal));
                $mengingat5 = trim((string) ($surat->detail?->nomor_sk ?: 'Keputusan Kepala BPS Kabupaten Manggarai tentang Pelaksanaan Kegiatan Statistik Tahun ' . date('Y')));
                $tglMulaiObj = $surat->detail?->tanggal_kegiatan ? \Carbon\Carbon::parse($surat->detail->tanggal_kegiatan) : null;
                $tglSelesaiObj = $surat->detail?->tanggal_selesai ? \Carbon\Carbon::parse($surat->detail->tanggal_selesai) : null;
                $tglMulai = $tglMulaiObj ? $tglMulaiObj->translatedFormat('d F Y') : '-';
                $tglSelesai = $tglSelesaiObj ? $tglSelesaiObj->translatedFormat('d F Y') : $tglMulai;
                $lamaHari = ($tglMulaiObj && $tglSelesaiObj) ? max(1, $tglMulaiObj->diffInDays($tglSelesaiObj) + 1) : 1;
                $rentangTgl = $tglMulaiObj ? ($tglSelesaiObj && $tglSelesai !== $tglMulai ? "{$tglMulai} s.d. {$tglSelesai}" : $tglMulai) : '';
                $tempatTugas = $surat->detail?->tempat_kegiatan ? " di {$surat->detail->tempat_kegiatan}" : '';
                $untukText = trim(($surat->detail?->uraian_kegiatan ?: $surat->perihal) . $tempatTugas . ($rentangTgl ? " pada tanggal {$rentangTgl}" : ''));
                $daftarNamaPegawai = $surat->pegawais->isNotEmpty()
                    ? $surat->pegawais->map(fn($sp) => $sp->pegawai?->name)->filter()->implode('; ')
                    : ($surat->pemohon?->name ?? '-');
                $sppd = $surat->detail?->sppd_data ?? [];
                $ppkNama = $sppd['ppk_nama'] ?? 'Devi Daria';
                $ppkNip = $sppd['ppk_nip'] ?? '199304232019032001';
                $tingkatBiaya = $sppd['tingkat_biaya'] ?? 'C';
                $alatAngkutan = $sppd['alat_angkutan'] ?? 'Kendaraan Umum';
                $tempatBerangkat = $sppd['tempat_berangkat'] ?? 'Ruteng';
                $akunAnggaran = $sppd['akun'] ?? ($surat->detail?->keterangan ?: '054.01.GG.2903.BMA.007.052.A.524111');
            @endphp

            <!-- HALAMAN 1: SURAT PERINTAH / SURAT TUGAS (TANPA SPPD) -->
            <div style="text-align: center; margin-bottom: 18px;">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" style="width: 68px; height: auto; margin: 0 auto 6px auto; display: block;">
                <div style="font-size: 13pt; font-weight: bold; font-style: italic; letter-spacing: 0.3px;">
                    BADAN PUSAT STATISTIK KABUPATEN MANGGARAI
                </div>
            </div>

            <div style="text-align: center; margin-bottom: 18px; font-size: 11.5pt;">
                <div style="font-weight: bold;">SURAT PERINTAH/SURAT TUGAS</div>
                <div>NOMOR {{ $nomorDisplay }}</div>
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 11pt; line-height: 1.45;">
                <tr>
                    <td style="width: 115px; vertical-align: top; padding-bottom: 8px;">Menimbang</td>
                    <td style="width: 15px; vertical-align: top; padding-bottom: 8px;">:</td>
                    <td style="vertical-align: top; padding-bottom: 8px; text-align: justify;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 20px; vertical-align: top;">a.</td>
                                <td style="vertical-align: top; padding-bottom: 4px;">
                                    bahwa dalam rangka kelancaran kegiatan Badan Pusat Statistik Kabupaten Manggarai, perlu menetapkan Surat Perintah/Surat Tugas Kepala Badan Pusat Statistik Kabupaten Manggarai Pada Tahun {{ \Carbon\Carbon::parse($surat->tanggal_surat ?? now())->year }};
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align: top;">b.</td>
                                <td style="vertical-align: top;">
                                    dalam rangka {{ $menimbangB }} pada Badan Pusat Statistik Kabupaten Manggarai maka menetapkan {{ $menimbangB }} pada Badan Pusat Statistik Kabupaten Manggarai;
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="vertical-align: top; padding-bottom: 10px;">Mengingat</td>
                    <td style="vertical-align: top; padding-bottom: 10px;">:</td>
                    <td style="vertical-align: top; padding-bottom: 10px; text-align: justify;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr><td style="width: 20px; vertical-align: top;">1.</td><td style="padding-bottom: 2px;">Undang-Undang Nomor 16 Tahun 1997 tentang Statistik;</td></tr>
                            <tr><td style="vertical-align: top;">2.</td><td style="padding-bottom: 2px;">Peraturan Pemerintah Nomor 51 Tahun 1999 tentang Penyelenggaraan Statistik;</td></tr>
                            <tr><td style="vertical-align: top;">3.</td><td style="padding-bottom: 2px;">Peraturan Presiden Nomor 86 Tahun 2007 tentang Badan Pusat Statistik;</td></tr>
                            <tr><td style="vertical-align: top;">4.</td><td style="padding-bottom: 2px;">Peraturan Kepala Badan Pusat Statistik Nomor 116 Tahun 2014 tentang Perubahan atas Peraturan Kepala Badan Pusat Statistik Nomor 7 Tahun 2008 tentang Organisasi dan Tata Kerja Badan Pusat Statistik;</td></tr>
                            <tr><td style="vertical-align: top;">5.</td><td>{{ $mengingat5 }};</td></tr>
                        </table>
                    </td>
                </tr>
            </table>

            <div style="text-align: center; font-size: 11pt; margin: 14px 0 10px 0;">
                Memberi Perintah
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 11pt; line-height: 1.45;">
                <tr>
                    <td style="width: 115px; vertical-align: top; padding-bottom: 10px;">Kepada</td>
                    <td style="width: 15px; vertical-align: top; padding-bottom: 10px;">:</td>
                    <td style="vertical-align: top; padding-bottom: 10px;">{{ $daftarNamaPegawai }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Untuk</td>
                    <td style="vertical-align: top;">:</td>
                    <td style="vertical-align: top; text-align: justify;">{{ $untukText }}</td>
                </tr>
            </table>

            <div class="signature-block" style="margin-top: 28px;">
                <div class="signature-box">
                    <p style="margin: 0;">Ruteng, {{ $tanggalFormatted }}</p>
                    <p style="margin: 2px 0 0 0;">Kepala BPS Kabupaten Manggarai</p>
                    @if($isSrikandi)
                        <div style="height: 70px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: monospace; font-size: 11pt; color: #1e293b;">${ttd_pengirim}</span>
                        </div>
                    @else
                        <div style="height: 75px;"></div>
                    @endif
                    <p style="margin: 0; font-weight: bold;">{{ strtoupper($kepala?->name ?? 'YOSEF DANU') }}</p>
                </div>
            </div>

            <div style="margin-top: 34px; text-align: center; font-size: 8.5pt; color: #334155; line-height: 1.35;">
                <div>Jalan Bougenville Kel. Pau Kec. Langke Rembong - Ruteng 86516</div>
                <div>Telp./Fax. (0385) 2420098</div>
                <div>Homepage: http://www.manggaraikab.bps.go.id, E-mail: bps5313@bps.go.id</div>
                @if($isSrikandi)
                    <div style="margin-top: 4px;">Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</div>
                @endif
            </div>

            @if($isDenganSppd)
                <!-- HALAMAN 2: SURAT PERJALANAN DINAS (SPD) -->
                <div style="page-break-before: always; padding-top: 4px; font-size: 10pt;">
                    <table class="kop-table" style="margin-bottom: 6px;">
                        <tr>
                            <td class="kop-logo"><img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS"></td>
                            <td class="kop-text">
                                <h2>BADAN PUSAT STATISTIK</h2>
                                <h3>KABUPATEN MANGGARAI</h3>
                            </td>
                        </tr>
                    </table>

                    <table style="width: 100%; border-collapse: collapse; font-size: 9.5pt; margin-bottom: 8px;">
                        <tr>
                            <td style="width: 55%;"></td>
                            <td style="width: 90px;">Lembar ke</td>
                            <td style="width: 12px;">:</td>
                            <td>1 (satu)</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Kode No</td>
                            <td>:</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Nomor</td>
                            <td>:</td>
                            <td>{{ $nomorDisplay }}</td>
                        </tr>
                    </table>

                    <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 11pt; margin-bottom: 10px;">
                        SURAT PERJALANAN DINAS (SPD)
                    </div>

                    <table style="width: 100%; border-collapse: collapse; font-size: 9.5pt;">
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; width: 26px; text-align: center;">1.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; width: 44%;">Pejabat Pembuat Komitmen</td>
                            <td style="border: 1px solid #000; padding: 4px 6px;" colspan="2">{{ $ppkNama }}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center;">2.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px;">Nama/NIP Pegawai yang melaksanakan perjalanan dinas</td>
                            <td style="border: 1px solid #000; padding: 4px 6px;" colspan="2">{{ $pegawaiUtama?->name ?? $daftarNamaPegawai }} / {{ $pegawaiUtama?->nip ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">3.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">
                                a. Pangkat dan Golongan<br>
                                b. Jabatan/Instansi<br>
                                c. Tingkat Biaya Perjalanan Dinas
                            </td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">
                                {{ $pegawaiUtama?->golongan ?: '-' }}<br>
                                {{ $pegawaiUtama?->jabatan ?: '-' }} / BPS Kabupaten Manggarai<br>
                                {{ $tingkatBiaya }}
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">4.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">Maksud Perjalanan Dinas</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">{{ $surat->detail?->uraian_kegiatan ?: $surat->perihal }}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center;">5.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px;">Alat angkutan yang dipergunakan</td>
                            <td style="border: 1px solid #000; padding: 4px 6px;" colspan="2">{{ $alatAngkutan }}</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">6.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">
                                a. Tempat keberangkatan<br>
                                b. Tempat Tujuan
                            </td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">
                                a. {{ $tempatBerangkat }}<br>
                                b. {{ $surat->detail?->tempat_kegiatan ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">7.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">
                                a. Lama perjalanan dinas<br>
                                b. Tanggal keberangkatan<br>
                                c. Tanggal harus kembali/tiba ditempat baru *)
                            </td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">
                                a. {{ $lamaHari }} hari<br>
                                b. {{ $tglMulai }}<br>
                                c. {{ $tglSelesai }}
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">8.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">
                                Pengikut: &nbsp; Nama<br>1.<br>2.<br>3.
                            </td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top; width: 22%;">Tanggal Lahir</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">Keterangan</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">9.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">
                                Pembebanan Anggaran<br><br>
                                a. Instansi<br><br>
                                b. Akun
                            </td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">
                                <br><br>
                                a. Badan Pusat Statistik Kabupaten Manggarai<br><br>
                                b. {{ $akunAnggaran }}
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px 6px; text-align: center; vertical-align: top;">10.</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;">Keterangan lain-lain</td>
                            <td style="border: 1px solid #000; padding: 4px 6px; vertical-align: top;" colspan="2">
                                Surat Tugas No: {{ $nomorDisplay }}, Tanggal {{ $tanggalFormatted }}
                            </td>
                        </tr>
                    </table>

                    <table style="width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 9.5pt;">
                        <tr>
                            <td style="width: 52%; vertical-align: top;">*) coret yang tidak perlu</td>
                            <td style="width: 48%; vertical-align: top;">
                                <div>Dikeluarkan di : {{ $tempatBerangkat }}</div>
                                <div>Tanggal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : {{ $tanggalFormatted }}</div>
                                <div style="margin-top: 4px;">Pejabat Pembuat Komitmen,</div>
                                @if($isSrikandi)
                                    <div style="height: 55px; display: flex; align-items: center;">
                                        <span style="font-family: monospace; font-size: 10pt; color: #1e293b;">${ttd_ppk}</span>
                                    </div>
                                @else
                                    <div style="height: 55px;"></div>
                                @endif
                                <div style="font-weight: bold;">{{ $ppkNama }}</div>
                                <div>NIP. {{ $ppkNip }}</div>
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top: 16px; text-align: center; font-size: 8.5pt; color: #334155; line-height: 1.35;">
                        <div>Jalan Bougenville Kel. Pau Kec. Langke Rembong - Ruteng 86516</div>
                        <div>Telp./Fax. (0385) 2420098</div>
                        <div>Homepage: http://www.manggaraikab.bps.go.id, E-mail: bps5313@bps.go.id</div>
                        @if($isSrikandi)
                            <div style="margin-top: 4px;">Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</div>
                        @endif
                    </div>
                </div>

                <!-- HALAMAN 3: LEMBAR BELAKANG SPD -->
                <div style="page-break-before: always; padding-top: 6px; font-size: 9.5pt;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="border: 1px solid #000; width: 50%; padding: 8px; vertical-align: top;"></td>
                            <td style="border: 1px solid #000; width: 50%; padding: 8px; vertical-align: top;">
                                <div>I. Berangkat dari &nbsp;&nbsp; :</div>
                                <div>&nbsp;&nbsp;&nbsp;(Tempat Kedudukan)</div>
                                <div>&nbsp;&nbsp;&nbsp;Ke &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div>&nbsp;&nbsp;&nbsp;Pada Tanggal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div style="text-align: center; margin-top: 14px;">Kepala Badan Pusat Statistik<br>Kabupaten Manggarai</div>
                                <div style="height: 55px;"></div>
                                <div style="text-align: center; font-weight: bold;">{{ $kepala?->name ?? 'Yosef Danu' }}</div>
                                <div style="text-align: center;">NIP. {{ $kepala?->nip ?? '197009181993121001' }}</div>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; height: 120px;">
                                <div>II. &nbsp; Tiba di &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pada Tanggal &nbsp; :</div>
                            </td>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; height: 120px;">
                                <div>Berangkat dari &nbsp; :</div>
                                <div style="margin-top: 6px;">Ke &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div style="margin-top: 6px;">Pada Tanggal &nbsp;&nbsp;&nbsp; :</div>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; height: 120px;">
                                <div>III. &nbsp;Tiba di &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pada Tanggal &nbsp; :</div>
                            </td>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; height: 120px;">
                                <div>Berangkat dari &nbsp; :</div>
                                <div style="margin-top: 6px;">Ke &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div style="margin-top: 6px;">Pada Tanggal &nbsp;&nbsp;&nbsp; :</div>
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                                <div>IV. &nbsp;Tiba di &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</div>
                                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Tempat Kedudukan)</div>
                                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pada Tanggal &nbsp; :</div>
                                <div style="text-align: center; margin-top: 10px;">Pejabat Pembuat Komitmen</div>
                                <div style="height: 55px;"></div>
                                <div style="text-align: center; font-weight: bold;">{{ $ppkNama }}</div>
                                <div style="text-align: center;">NIP. {{ $ppkNip }}</div>
                            </td>
                            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; text-align: justify;">
                                <div>Telah diperiksa dengan keterangan bahwa perjalanan tersebut atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.</div>
                                <div style="text-align: center; margin-top: 10px;">Pejabat Pembuat Komitmen</div>
                                <div style="height: 55px;"></div>
                                <div style="text-align: center; font-weight: bold;">{{ $ppkNama }}</div>
                                <div style="text-align: center;">NIP. {{ $ppkNip }}</div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid #000; padding: 6px 8px;">V. &nbsp;&nbsp;&nbsp; Catatan lain-lain</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid #000; padding: 6px 8px; text-align: justify;">
                                <div>VI. &nbsp;&nbsp; PERHATIAN :</div>
                                <div style="padding-left: 26px; margin-top: 2px;">
                                    PPK yang menerbitkan SPD, pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila negara menderita rugi akibat kesalahan, kelalaian, dan kealpaannya.
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top: 18px; text-align: center; font-size: 8.5pt; color: #334155; line-height: 1.35;">
                        <div>Jalan Bougenville Kel. Pau Kec. Langke Rembong - Ruteng 86516</div>
                        <div>Telp./Fax. (0385) 2420098</div>
                        <div>Homepage: http://www.manggaraikab.bps.go.id, E-mail: bps5313@bps.go.id</div>
                        @if($isSrikandi)
                            <div style="margin-top: 4px;">Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- HALAMAN TERAKHIR: DAFTAR KUNJUNGAN -->
            <div style="page-break-before: always; padding-top: 6px;">
                <table class="kop-table" style="margin-bottom: 12px;">
                    <tr>
                        <td class="kop-logo"><img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS"></td>
                        <td class="kop-text">
                            <h2>BADAN PUSAT STATISTIK</h2>
                            <h3>KABUPATEN MANGGARAI</h3>
                        </td>
                    </tr>
                </table>

                <div style="text-align: center; font-weight: bold; font-size: 11.5pt; margin-bottom: 10px;">
                    DAFTAR KUNJUNGAN
                </div>

                <table style="width: 100%; border-collapse: collapse; font-size: 10.5pt; margin-bottom: 10px;">
                    <tr><td style="width: 165px;">Kabupaten</td><td style="width: 12px;">:</td><td>Manggarai</td></tr>
                    <tr><td>Nomor Surat Tugas</td><td>:</td><td>{{ $nomorDisplay }}</td></tr>
                    <tr><td>Nama</td><td>:</td><td>{{ $daftarNamaPegawai }}</td></tr>
                    <tr><td>Jabatan</td><td>:</td><td>{{ $pegawaiUtama?->jabatan ?: ($surat->pemohon?->jabatan ?: '-') }}</td></tr>
                </table>

                <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #000; padding: 6px; width: 36px; text-align: center;">No</th>
                            <th style="border: 1px solid #000; padding: 6px; text-align: center;">Nama Instansi/Responden</th>
                            <th style="border: 1px solid #000; padding: 6px; width: 130px; text-align: center;">Tanggal/Bulan/<br>Tahun Kunjungan</th>
                            <th style="border: 1px solid #000; padding: 6px; width: 120px; text-align: center;">Tanda Tangan/Cap</th>
                            <th style="border: 1px solid #000; padding: 6px; width: 110px; text-align: center;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($rowNum = 1; $rowNum <= 15; $rowNum++)
                            <tr>
                                <td style="border: 1px solid #000; height: 28px; text-align: center;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                                <td style="border: 1px solid #000;"></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>

                <div class="signature-block" style="margin-top: 22px;">
                    <div class="signature-box">
                        <p style="margin: 0;">Kepala BPS Kabupaten Manggarai</p>
                        @if($isSrikandi)
                            <div style="height: 68px; display: flex; align-items: center; justify-content: center;">
                                <span style="font-family: monospace; font-size: 11pt; color: #1e293b;">${ttd_pengirim}</span>
                            </div>
                        @else
                            <div style="height: 70px;"></div>
                        @endif
                        <p style="margin: 0; font-weight: bold;">{{ strtoupper($kepala?->name ?? 'YOSEF DANU') }}</p>
                    </div>
                </div>

                <div style="margin-top: 24px; text-align: center; font-size: 8.5pt; color: #334155; line-height: 1.35;">
                    <div>Jalan Bougenville Kel. Pau Kec. Langke Rembong - Ruteng 86516</div>
                    <div>Telp./Fax. (0385) 2420098</div>
                    <div>Homepage: http://www.manggaraikab.bps.go.id, E-mail: bps5313@bps.go.id</div>
                    @if($isSrikandi)
                        <div style="margin-top: 4px;">Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</div>
                    @endif
                </div>
            </div>
        @else
            <!-- Kop Surat Resmi BPS -->
            <table class="kop-table">
                <tr>
                    <td class="kop-logo">
                        <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS">
                    </td>
                    <td class="kop-text">
                        <h2>BADAN PUSAT STATISTIK</h2>
                        <h3>KABUPATEN MANGGARAI</h3>
                        <p>Jalan Bougenville Kel. Pau-Ruteng 86516, Telp. (0385) 2920098</p>
                        <p>Homepage: manggaraikab.bps.go.id &nbsp; E-mail: bps5313@bps.go.id</p>
                    </td>
                </tr>
            </table>

            @if($isSuratKeluar)
                <!-- Header Resmi Surat Keluar -->
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 11pt;">
                    <tr>
                        <td style="width: 65%; vertical-align: top;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 85px; vertical-align: top; padding: 1px 0;">Nomor</td>
                                    <td style="width: 14px; vertical-align: top; padding: 1px 0;">:</td>
                                    <td style="vertical-align: top; padding: 1px 0;">{{ $nomorDisplay }}</td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: top; padding: 1px 0;">Sifat</td>
                                    <td style="vertical-align: top; padding: 1px 0;">:</td>
                                    <td style="vertical-align: top; padding: 1px 0;">Biasa</td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: top; padding: 1px 0;">Lampiran</td>
                                    <td style="vertical-align: top; padding: 1px 0;">:</td>
                                    <td style="vertical-align: top; padding: 1px 0;">{{ $surat->lampirans->count() > 0 ? $surat->lampirans->count() . ' (satu) set' : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: top; padding: 1px 0;">Hal</td>
                                    <td style="vertical-align: top; padding: 1px 0;">:</td>
                                    <td style="vertical-align: top; padding: 1px 0; font-weight: bold;">{{ $surat->perihal }}</td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 35%; vertical-align: top; text-align: right;">
                            Ruteng, {{ $tanggalFormatted }}
                        </td>
                    </tr>
                </table>

                <div style="margin-bottom: 18px; font-size: 11pt;">
                    <p style="margin: 0;">Yth.</p>
                    @if($surat->penerimas->isNotEmpty())
                        @foreach($surat->penerimas as $penerima)
                            <p style="margin: 2px 0 0 18px; font-weight: bold;">{{ $penerima->nama_penerima }}</p>
                            @if($penerima->instansi)<p style="margin: 0 0 0 18px;">{{ $penerima->instansi }}</p>@endif
                            @if($penerima->alamat)<p style="margin: 0 0 0 18px;">{{ $penerima->alamat }}</p>@endif
                        @endforeach
                    @else
                        <p style="margin: 2px 0 0 18px; font-weight: bold;">{{ $surat->detail?->tujuan_kegiatan ?: 'Penerima Surat' }}</p>
                    @endif
                    <p style="margin: 4px 0 0 18px;">di Ruteng</p>
                </div>
            @else
                <!-- Judul Dokumen (ST / SK) -->
                <div class="doc-title">
                    <h1>
                        {{ $surat->jenisSurat->nama }}
                        @if($jenisKode === 'ST' && $surat->detail?->jenis_st)
                            ({{ $surat->detail->jenis_st === 'dengan_sppd' ? 'Dengan SPPD' : 'Tanpa SPPD' }})
                        @endif
                    </h1>
                    <p>NOMOR: {{ $nomorDisplay }}</p>
                </div>
            @endif

            <!-- Body / Content -->
            <div class="content">
                {!! nl2br(e($renderedContent)) !!}
            </div>

            <!-- Tabel Pegawai yang Ditugaskan (PRD 9: Multiple Pegawai) -->
            @if($surat->pegawais->isNotEmpty())
            <div style="margin-top: 15px;">
                <p style="margin-bottom: 6px; font-weight: bold;">Daftar Pegawai yang Ditugaskan:</p>
                <table class="pegawai-table">
                    <thead>
                        <tr>
                            <th style="width: 30px;">No</th>
                            <th>Nama / NIP</th>
                            <th>Jabatan / Golongan</th>
                            <th>Peran dalam Tim</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($surat->pegawais as $idx => $sp)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td>
                                <strong>{{ $sp->pegawai->name ?? '-' }}</strong><br>
                                <span style="font-size: 9.5pt; color: #444;">NIP: {{ $sp->pegawai->nip ?? '-' }}</span>
                            </td>
                            <td>
                                {{ $sp->pegawai->jabatan ?? '-' }}
                                @if($sp->pegawai->golongan) ({{ $sp->pegawai->golongan }}) @endif
                            </td>
                            <td style="font-weight: bold;">{{ $sp->peran }}</td>
                            <td>{{ $sp->keterangan ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Keterangan Tambahan -->
            @if($surat->detail?->keterangan)
            <p style="margin-top: 15px; font-size: 11pt;">
                Catatan: {{ $surat->detail->keterangan }}
            </p>
            @endif

            <!-- Penandatangan Resmi BPS -->
            <div class="signature-block">
                <div class="signature-box">
                    @if(!$isSuratKeluar)
                        <p style="margin: 0;">Ruteng, {{ $tanggalFormatted }}</p>
                    @endif
                    <p style="margin: 2px 0 0 0; font-weight: bold;">
                        Kepala BPS Kabupaten Manggarai
                    </p>

                    @if($isSrikandi)
                        <div style="height: 70px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: monospace; font-size: 11pt; color: #1e293b;">${ttd_pengirim}</span>
                        </div>
                    @else
                        <div style="height: 75px;"></div>
                    @endif

                    <p style="margin: 0; font-weight: bold;">
                        {{ strtoupper($kepala?->name ?? 'YOSEF DANU') }}
                    </p>
                </div>
            </div>

            @if($isSrikandi)
                <div style="margin-top: 40px; padding-top: 10px; border-top: 1px solid #cbd5e1; text-align: center; font-size: 8.5pt; color: #475569;">
                    Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).
                </div>
            @endif
        @endif
    </div>

    <script>
        function exportSuratWord() {
            var paper = document.getElementById('surat-paper');
            if (!paper) return;
            var html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">' +
                '<head><meta charset="utf-8"><title>Surat Resmi BPS</title></head><body>' +
                paper.innerHTML +
                '</body></html>';
            var blob = new Blob(['\ufeff', html], { type: 'application/msword' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = @json(\Illuminate\Support\Str::slug($surat->perihal ?: 'surat-bps', '-') . ($isSrikandi ? '-srikandi' : '-ttd-langsung') . '.doc');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    </script>

</body>
</html>
