<?php

namespace App\Http\Controllers;

use App\Models\AlokasiMitra;
use App\Models\PengaturanHonorMitra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class HonorMitraController extends Controller
{
    /**
     * Halaman Pengaturan Batas Maksimal Honor Mitra oleh Administrator.
     * Menampilkan dua panel: Mitra Pendataan Lapangan & Mitra Pengolahan.
     */
    public function index(Request $request)
    {
        $currentYear  = (int) $request->input('tahun', Carbon::now()->year);
        $currentMonth = (int) $request->input('bulan', Carbon::now()->month);

        // ── Pendataan Lapangan ──────────────────────────────────────────────
        $honorPendataan = PengaturanHonorMitra::getMaksimalHonor(
            PengaturanHonorMitra::JENIS_PENDATAAN, $currentYear
        );
        $settingPendataanKhusus = PengaturanHonorMitra::where('jenis_mitra', PengaturanHonorMitra::JENIS_PENDATAAN)
            ->where('tahun', $currentYear)->first();
        $settingPendataanGlobal = PengaturanHonorMitra::where('jenis_mitra', PengaturanHonorMitra::JENIS_PENDATAAN)
            ->whereNull('tahun')->latest('id')->first();

        // ── Pengolahan ──────────────────────────────────────────────────────
        $honorPengolahan = PengaturanHonorMitra::getMaksimalHonor(
            PengaturanHonorMitra::JENIS_PENGOLAHAN, $currentYear
        );
        $settingPengolahanKhusus = PengaturanHonorMitra::where('jenis_mitra', PengaturanHonorMitra::JENIS_PENGOLAHAN)
            ->where('tahun', $currentYear)->first();
        $settingPengolahanGlobal = PengaturanHonorMitra::where('jenis_mitra', PengaturanHonorMitra::JENIS_PENGOLAHAN)
            ->whereNull('tahun')->latest('id')->first();

        // ── Riwayat (semua jenis, terbaru) ────────────────────────────────
        $riwayatPengaturan = PengaturanHonorMitra::with('updater')->latest()->paginate(15);

        return view('admin.honor_mitra.index', compact(
            'currentYear',
            'currentMonth',
            // Pendataan
            'honorPendataan',
            'settingPendataanKhusus',
            'settingPendataanGlobal',
            // Pengolahan
            'honorPengolahan',
            'settingPengolahanKhusus',
            'settingPengolahanGlobal',
            // Riwayat
            'riwayatPengaturan'
        ));
    }

    /**
     * Simpan pengaturan batas maksimal honor mitra.
     * Menerima data untuk satu jenis mitra sekaligus per submit.
     */
    public function store(Request $request)
    {
        // Backward compatibility: jika dikirim via single field 'maksimal_honor'
        if ($request->filled('maksimal_honor') && !$request->filled('maksimal_honor_pendataan')) {
            $rawSingle = preg_replace('/[^\d]/', '', (string) $request->input('maksimal_honor'));
            $request->merge([
                'maksimal_honor_pendataan'  => $rawSingle,
                'maksimal_honor_pengolahan' => $rawSingle,
                'keterangan_pendataan'      => $request->input('keterangan', 'SBM Honor Mitra Pendataan Lapangan BPS'),
                'keterangan_pengolahan'     => $request->input('keterangan', 'SBM Honor Mitra Pengolahan BPS'),
            ]);
        }

        // Bersihkan pemisah ribuan jika dikirim dalam format angka berpemisah
        foreach (['maksimal_honor_pendataan', 'maksimal_honor_pengolahan'] as $field) {
            $raw = $request->input($field);
            if (is_string($raw)) {
                $request->merge([$field => preg_replace('/[^\d]/', '', $raw)]);
            }
        }

        $validated = $request->validate([
            'maksimal_honor_pendataan'  => 'required|numeric|min:0',
            'maksimal_honor_pengolahan' => 'required|numeric|min:0',
            'tahun'                     => 'nullable|integer|min:2020|max:2050',
            'bulan'                     => 'nullable|integer|min:1|max:12',
            'keterangan_pendataan'      => 'nullable|string|max:255',
            'keterangan_pengolahan'     => 'nullable|string|max:255',
        ], [
            'maksimal_honor_pendataan.required'  => 'Nominal maksimal honor Mitra Pendataan Lapangan wajib diisi.',
            'maksimal_honor_pendataan.numeric'   => 'Nominal harus berupa angka.',
            'maksimal_honor_pengolahan.required' => 'Nominal maksimal honor Mitra Pengolahan wajib diisi.',
            'maksimal_honor_pengolahan.numeric'  => 'Nominal harus berupa angka.',
        ]);

        $tahun = $request->filled('tahun') ? (int) $request->tahun : null;
        $bulan = $request->filled('bulan') ? (int) $request->bulan : null;

        // Simpan Mitra Pendataan Lapangan
        PengaturanHonorMitra::updateOrCreate(
            [
                'jenis_mitra' => PengaturanHonorMitra::JENIS_PENDATAAN,
                'tahun'       => $tahun,
                'bulan'       => $bulan,
            ],
            [
                'maksimal_honor' => (int) $validated['maksimal_honor_pendataan'],
                'updated_by'     => auth()->id(),
                'keterangan'     => $validated['keterangan_pendataan'] ?? 'SBM Honor Mitra Pendataan Lapangan BPS',
            ]
        );

        // Simpan Mitra Pengolahan
        PengaturanHonorMitra::updateOrCreate(
            [
                'jenis_mitra' => PengaturanHonorMitra::JENIS_PENGOLAHAN,
                'tahun'       => $tahun,
                'bulan'       => $bulan,
            ],
            [
                'maksimal_honor' => (int) $validated['maksimal_honor_pengolahan'],
                'updated_by'     => auth()->id(),
                'keterangan'     => $validated['keterangan_pengolahan'] ?? 'SBM Honor Mitra Pengolahan BPS',
            ]
        );

        $fmtPendataan  = 'Rp ' . number_format((int) $validated['maksimal_honor_pendataan'], 0, ',', '.');
        $fmtPengolahan = 'Rp ' . number_format((int) $validated['maksimal_honor_pengolahan'], 0, ',', '.');
        $periodeKet    = $tahun ? ($bulan ? "untuk periode {$bulan}/{$tahun}" : "untuk Tahun {$tahun}") : 'secara global';

        $redirectParams = [];
        if ($tahun) {
            $redirectParams['tahun'] = $tahun;
        }
        if ($bulan) {
            $redirectParams['bulan'] = $bulan;
        }

        return redirect()->route('admin.honor_mitra.index', $redirectParams)
            ->with('success', "Batas honor mitra berhasil disimpan {$periodeKet}. Pendataan Lapangan: {$fmtPendataan} | Pengolahan: {$fmtPengolahan}.");
    }

    /**
     * Hapus satu entri riwayat pengaturan honor mitra.
     */
    public function destroy($id)
    {
        $setting = PengaturanHonorMitra::findOrFail($id);
        $setting->delete();

        return redirect()->route('admin.honor_mitra.index')
            ->with('success', 'Riwayat pengaturan honor mitra berhasil dihapus.');
    }

    /**
     * Download riwayat pengaturan batas honor mitra (Excel .xlsx).
     */
    public function downloadRiwayatPengaturan(Request $request)
    {
        $riwayat = PengaturanHonorMitra::with('updater')
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Riwayat Batas Honor');

        // Header Dokumen
        $sheet->setCellValue('A1', 'RIWAYAT PEMBARUAN PENGATURAN BATAS HONOR MITRA STATISTIK');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF003087']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(36);

        $sheet->setCellValue('A2', 'Badan Pusat Statistik - Diekspor pada: ' . Carbon::now()->translatedFormat('d F Y, H:i:s'));
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['argb' => 'FF475569']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFEEF3FB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // Header Tabel Kolom
        $headers = [
            'No',
            'Jenis Mitra',
            'Batas Maksimal Honor (Rp)',
            'Lingkup Periode',
            'Keterangan / Regulasi Acuan',
            'Diperbarui Oleh',
            'Waktu Pembaruan',
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '4', $h);
            $col++;
        }

        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1565C0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(26);

        // Baris Data
        $row = 5;
        foreach ($riwayat as $idx => $r) {
            $jenisLabel = ($r->jenis_mitra === PengaturanHonorMitra::JENIS_PENGOLAHAN)
                ? 'Mitra Pengolahan'
                : 'Mitra Pendataan Lapangan';

            if ($r->tahun && $r->bulan) {
                $periode = Carbon::createFromDate($r->tahun, $r->bulan, 1)->translatedFormat('F Y');
            } elseif ($r->tahun) {
                $periode = 'Tahun ' . $r->tahun;
            } else {
                $periode = 'Global (Semua Periode)';
            }

            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValue('B' . $row, $jenisLabel);
            $sheet->setCellValue('C' . $row, (int) $r->maksimal_honor);
            $sheet->setCellValue('D' . $row, $periode);
            $sheet->setCellValue('E' . $row, $r->keterangan ?? '-');
            $sheet->setCellValue('F' . $row, $r->updater?->name ?? 'Administrator');
            $sheet->setCellValue('G' . $row, $r->created_at ? $r->created_at->translatedFormat('d/m/Y H:i') : '-');

            // Format cell C as Rupiah number
            $sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode('#,##0');

            // Alternate row background
            $bgColor = ($row % 2 === 0) ? 'FFF8FAFC' : 'FFFFFFFF';
            $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
        }

        if ($riwayat->isEmpty()) {
            $sheet->setCellValue('A5', 'Belum ada data riwayat pengaturan batas honor.');
            $sheet->mergeCells('A5:G5');
            $sheet->getStyle('A5')->applyFromArray([
                'font' => ['italic' => true, 'color' => ['argb' => 'FF94A3B8']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension(5)->setRowHeight(30);
        }

        foreach (range('A', 'G') as $colId) {
            $sheet->getColumnDimension($colId)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Riwayat_Pengaturan_Honor_Mitra_BPS_' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Download rekap riwayat alokasi honor seluruh mitra statistik (Excel .xlsx).
     */
    public function downloadRiwayatAlokasi(Request $request)
    {
        $tahun = $request->filled('tahun') ? (int) $request->tahun : null;
        $bulan = $request->filled('bulan') ? (int) $request->bulan : null;

        $query = AlokasiMitra::with(['mitra', 'tim', 'pembuat']);

        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        if ($bulan) {
            $query->where('bulan', $bulan);
        }

        $alokasiList = $query->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Honor Mitra');

        // Header Dokumen
        $sheet->setCellValue('A1', 'REKAPITULASI RIWAYAT ALOKASI & PEMBAYARAN HONOR MITRA STATISTIK');
        $sheet->mergeCells('A1:N1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF003087']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(36);

        $filterInfo = 'Semua Periode';
        if ($tahun && $bulan) {
            $filterInfo = 'Periode ' . Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');
        } elseif ($tahun) {
            $filterInfo = 'Tahun ' . $tahun;
        }

        $sheet->setCellValue('A2', 'Badan Pusat Statistik | Filter: ' . $filterInfo . ' | Diekspor pada: ' . Carbon::now()->translatedFormat('d F Y, H:i:s'));
        $sheet->mergeCells('A2:N2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['argb' => 'FF475569']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFEEF3FB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // Header Tabel Kolom
        $headers = [
            'No',
            'Nama Mitra',
            'Sobat ID / NIK',
            'Tim Kerja',
            'Nama Kegiatan / Survei',
            'Posisi / Tugas',
            'Jenis Mitra',
            'Volume / Target',
            'Satuan',
            'Harga Satuan (Rp)',
            'Total Honor (Rp)',
            'Honor Dibayar (Rp)',
            'Periode (Bln/Thn)',
            'Status',
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '4', $h);
            $col++;
        }

        $sheet->getStyle('A4:N4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1565C0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(28);

        // Baris Data
        $row = 5;
        $totalSemuaHonor = 0;
        $totalDibayar = 0;

        foreach ($alokasiList as $idx => $item) {
            $namaMitra = $item->mitra?->nama ?? '-';
            $sobatId = $item->mitra?->sobat_id ?? ($item->mitra?->nik ?? '-');
            $timKerja = $item->tim?->nama_tim ?? '-';
            $kegiatan = $item->nama_kegiatan ?? ($item->kegiatan ?? '-');
            $posisi = $item->posisi ?? '-';
            $jenisMitra = ($item->jenis_mitra === 'pengolahan') ? 'Pengolahan' : 'Pendataan';
            $target = $item->target_kuantitas ?? 0;
            $satuan = $item->satuan ?? 'Dokumen';
            $hargaSatuan = (int) ($item->harga_satuan ?? 0);
            $honorTotal = (int) ($item->honor ?? ($target * $hargaSatuan));
            $honorDibayar = (int) ($item->honor_dibayar ?? $honorTotal);
            $periodeStr = ($item->bulan ? str_pad($item->bulan, 2, '0', STR_PAD_LEFT) . '/' : '') . ($item->tahun ?? '-');
            $statusStr = ucfirst($item->status ?? 'selesai');

            $totalSemuaHonor += $honorTotal;
            $totalDibayar += $honorDibayar;

            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValue('B' . $row, $namaMitra);
            $sheet->setCellValueExplicit('C' . $row, $sobatId, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D' . $row, $timKerja);
            $sheet->setCellValue('E' . $row, $kegiatan);
            $sheet->setCellValue('F' . $row, $posisi);
            $sheet->setCellValue('G' . $row, $jenisMitra);
            $sheet->setCellValue('H' . $row, $target);
            $sheet->setCellValue('I' . $row, $satuan);
            $sheet->setCellValue('J' . $row, $hargaSatuan);
            $sheet->setCellValue('K' . $row, $honorTotal);
            $sheet->setCellValue('L' . $row, $honorDibayar);
            $sheet->setCellValue('M' . $row, $periodeStr);
            $sheet->setCellValue('N' . $row, $statusStr);

            $sheet->getStyle('J' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('K' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('L' . $row)->getNumberFormat()->setFormatCode('#,##0');

            $bgColor = ($row % 2 === 0) ? 'FFF8FAFC' : 'FFFFFFFF';
            $sheet->getStyle('A' . $row . ':N' . $row)->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('K' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('M' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('N' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
        }

        if ($alokasiList->isNotEmpty()) {
            // Total Row
            $sheet->setCellValue('A' . $row, 'TOTAL KESELURUHAN');
            $sheet->mergeCells('A' . $row . ':J' . $row);
            $sheet->setCellValue('K' . $row, $totalSemuaHonor);
            $sheet->setCellValue('L' . $row, $totalDibayar);
            $sheet->setCellValue('M' . $row, '');
            $sheet->setCellValue('N' . $row, '');

            $sheet->getStyle('K' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('L' . $row)->getNumberFormat()->setFormatCode('#,##0');

            $sheet->getStyle('A' . $row . ':N' . $row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF003087']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getRowDimension($row)->setRowHeight(24);
        } else {
            $sheet->setCellValue('A5', 'Belum ada data alokasi honor mitra untuk kriteria ini.');
            $sheet->mergeCells('A5:N5');
            $sheet->getStyle('A5')->applyFromArray([
                'font' => ['italic' => true, 'color' => ['argb' => 'FF94A3B8']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension(5)->setRowHeight(30);
        }

        foreach (range('A', 'N') as $colId) {
            $sheet->getColumnDimension($colId)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Rekap_Alokasi_Honor_Mitra_BPS_' . ($tahun ? $tahun . '_' : '') . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
