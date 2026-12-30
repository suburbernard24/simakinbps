<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPublikasiController;
use App\Http\Controllers\AlokasiController;
use App\Http\Controllers\AlokasiMitraController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CkpApprovalController;
use App\Http\Controllers\CkpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HonorMitraController;
use App\Http\Controllers\KinerjaController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PenilaianMitraController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublikasiTabelController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratMasterController;
use App\Http\Controllers\BpsApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Root route: always show public landing page
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/portal', function () {
    return view('welcome');
})->name('portal');

Route::get('/publikasi', function () {
    return view('frontend.publikasi');
})->name('publikasi');

Route::get('/publikasi/tabel/{kategori?}', [PublikasiTabelController::class, 'show'])->name('publikasi.tabel');
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Verifikasi QR Code CKP Digital Publik (Tanpa Login)
Route::get('/verifikasi-ckp/{token}', [CkpApprovalController::class, 'verify'])->name('ckp.verify');

Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

Route::get('/skm', function () {
    return view('frontend.skm');
})->name('skm');

Route::get('/antrian', [AntrianController::class, 'index'])->name('antrian');
Route::prefix('antrian')->name('antrian.')->group(function () {
    Route::get('/status', [AntrianController::class, 'status'])->name('status');
    Route::post('/ambil', [AntrianController::class, 'ambil'])->name('ambil');
});

Route::prefix('konsultasi')->name('konsultasi.')->group(function () {
    Route::get('/', [KonsultasiController::class, 'index'])->name('index');
    Route::post('/', [KonsultasiController::class, 'storeQuestion'])->name('store');
    Route::get('/{id}', [KonsultasiController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/{id}/jawab', [KonsultasiController::class, 'storeAnswer'])
        ->middleware('auth')
        ->whereNumber('id')
        ->name('answer');
    Route::post('/{id}/vote', [KonsultasiController::class, 'voteQuestion'])->whereNumber('id')->name('vote');
    Route::post('/jawaban/{id}/vote', [KonsultasiController::class, 'voteAnswer'])->whereNumber('id')->name('answer.vote');
    Route::post('/jawaban/{id}/terima', [KonsultasiController::class, 'acceptAnswer'])
        ->middleware('auth')
        ->whereNumber('id')
        ->name('answer.accept');
});

// Public API BPS Routes (WebAPI Integration)
Route::prefix('api/bps')->name('api.bps.')->group(function () {
    Route::get('/publikasi', [BpsApiController::class, 'getPublikasi'])->name('publikasi');
    Route::get('/indikator', [BpsApiController::class, 'getIndikator'])->name('indikator');
    Route::post('/test-connection', [BpsApiController::class, 'testConnection'])->name('test_connection');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Central Dashboard Route (Multi-role router)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================================
    // PROFILE & SETTINGS (Semua Role: Admin, Kepala BPS, Ketua Tim, Pegawai)
    // =========================================================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::match(['post', 'put'], '/update', [ProfileController::class, 'update'])->name('update');
        Route::match(['post', 'put'], '/password', [ProfileController::class, 'updatePassword'])->name('password');
        Route::post('/foto', [ProfileController::class, 'uploadFoto'])->name('foto');
        Route::delete('/foto', [ProfileController::class, 'hapusFoto'])->name('foto.destroy');
        Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    });

    // =========================================================================
    // DATA PEGAWAI & TIM KERJA (Read-Only untuk semua role, Aksi hanya Admin)
    // =========================================================================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/pegawai', [AdminController::class, 'pegawaiIndex'])->name('pegawai.index');
        Route::get('/tim', [AdminController::class, 'timIndex'])->name('tim.index');
        Route::get('/tim/{id}/anggota', [AdminController::class, 'timAnggotaIndex'])->name('tim.anggota');
    });

    // =========================================================================
    // B. ADMINISTRATOR ROUTES (RBAC: Strictly role:admin)
    // =========================================================================
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Manage Pegawai (Hanya Admin: Tambah, Edit, Hapus, Toggle, Import, Unduh Excel)
        Route::get('/pegawai/tambah', [AdminController::class, 'pegawaiCreate'])->name('pegawai.create');
        Route::post('/pegawai', [AdminController::class, 'pegawaiStore'])->name('pegawai.store');
        Route::get('/pegawai/template-excel', [AdminController::class, 'pegawaiDownloadTemplate'])->name('pegawai.template');
        Route::get('/pegawai/export-excel', [AdminController::class, 'pegawaiExportExcel'])->name('pegawai.export');
        Route::post('/pegawai/import-excel', [AdminController::class, 'pegawaiImportExcel'])->name('pegawai.import');
        Route::get('/pegawai/{id}/edit', [AdminController::class, 'pegawaiEdit'])->name('pegawai.edit');
        Route::post('/pegawai/{id}/update', [AdminController::class, 'pegawaiUpdate'])->name('pegawai.update');
        Route::post('/pegawai/{id}/toggle-status', [AdminController::class, 'pegawaiToggleStatus'])->name('pegawai.toggle');
        Route::delete('/pegawai/{id}', [AdminController::class, 'pegawaiDestroy'])->name('pegawai.destroy');

        // Manage Tim (Year-Based — Hanya Admin: Tambah, Edit, Hapus, Salin, Kelola Anggota, Unduh Excel)
        Route::get('/tim/export-excel', [AdminController::class, 'timExportExcel'])->name('tim.export');
        Route::post('/tim', [AdminController::class, 'timStore'])->name('tim.store');
        Route::post('/tim/{id}/update', [AdminController::class, 'timUpdate'])->name('tim.update');
        Route::delete('/tim/{id}', [AdminController::class, 'timDestroy'])->name('tim.destroy');
        Route::post('/tim/salin-tahun', [AdminController::class, 'timSalinTahun'])->name('tim.salin_tahun');
        Route::post('/tim/{id}/anggota', [AdminController::class, 'timAnggotaUpdate'])->name('tim.anggota.update');
        Route::get('/api/teams-by-year', [AdminController::class, 'timByYear'])->name('api.teams.by_year');

        // Manage Tampilan Frontend
        Route::get('/frontend', [AdminController::class, 'frontendIndex'])->name('frontend.index');
        Route::post('/frontend', [AdminController::class, 'frontendUpdate'])->name('frontend.update');
        Route::post('/frontend/reset-image', [AdminController::class, 'frontendResetImage'])->name('frontend.reset_image');

        // Antrian & Pemanggilan PST
        Route::get('/antrian', [AntrianController::class, 'adminIndex'])->name('antrian.index');
        Route::post('/antrian/{id}/panggil', [AntrianController::class, 'panggil'])->name('antrian.panggil');
        Route::post('/antrian/{id}/selesai', [AntrianController::class, 'selesai'])->name('antrian.selesai');

        // Konsultasi Q&A Admin
        Route::get('/konsultasi', [KonsultasiController::class, 'adminIndex'])->name('konsultasi.index');
        Route::post('/konsultasi/{id}/jawab', [KonsultasiController::class, 'adminAnswer'])->whereNumber('id')->name('konsultasi.answer');
        Route::post('/konsultasi/{id}/toggle-publish', [KonsultasiController::class, 'adminTogglePublish'])->whereNumber('id')->name('konsultasi.toggle_publish');
        Route::delete('/konsultasi/{id}', [KonsultasiController::class, 'adminDestroy'])->whereNumber('id')->name('konsultasi.destroy');

        // Katalog Publikasi & Tabel Dinamis Admin
        Route::get('/publikasi', [AdminPublikasiController::class, 'index'])->name('publikasi.index');
        Route::post('/publikasi', [AdminPublikasiController::class, 'storePublikasi'])->name('publikasi.store');
        Route::post('/publikasi/{id}/update', [AdminPublikasiController::class, 'updatePublikasi'])->whereNumber('id')->name('publikasi.update');
        Route::delete('/publikasi/{id}', [AdminPublikasiController::class, 'destroyPublikasi'])->whereNumber('id')->name('publikasi.destroy');
        Route::post('/publikasi/tabel', [AdminPublikasiController::class, 'storeTabel'])->name('publikasi.tabel.store');
        Route::get('/publikasi/tabel/bulk-edit', [AdminPublikasiController::class, 'bulkEditTabel'])->name('publikasi.tabel.bulk_edit');
        Route::post('/publikasi/tabel/bulk-save', [AdminPublikasiController::class, 'bulkSaveTabel'])->name('publikasi.tabel.bulk_save');
        Route::get('/publikasi/tabel/{id}/edit', [AdminPublikasiController::class, 'editTabelMatrix'])->whereNumber('id')->name('publikasi.tabel.edit');
        Route::post('/publikasi/tabel/{id}/matrix', [AdminPublikasiController::class, 'saveTabelMatrix'])->whereNumber('id')->name('publikasi.tabel.matrix.save');
        Route::delete('/publikasi/tabel/{id}/matrix', [AdminPublikasiController::class, 'clearTabelMatrix'])->whereNumber('id')->name('publikasi.tabel.matrix.clear');
        Route::post('/publikasi/tabel/{id}/update', [AdminPublikasiController::class, 'updateTabel'])->whereNumber('id')->name('publikasi.tabel.update');
        Route::delete('/publikasi/tabel/{id}', [AdminPublikasiController::class, 'destroyTabel'])->whereNumber('id')->name('publikasi.tabel.destroy');

        // Galeri Foto Frontend
        Route::post('/frontend/galeri', [AdminController::class, 'galeriStore'])->name('frontend.galeri.store');
        Route::post('/frontend/galeri/{id}/update', [AdminController::class, 'galeriUpdate'])->name('frontend.galeri.update');
        Route::delete('/frontend/galeri/{id}', [AdminController::class, 'galeriDestroy'])->name('frontend.galeri.destroy');
        Route::post('/frontend/galeri/{id}/toggle', [AdminController::class, 'galeriToggle'])->name('frontend.galeri.toggle');

        // Infografis Frontend CRUD
        Route::post('/frontend/infografis', [AdminController::class, 'infografisStore'])->name('frontend.infografis.store');
        Route::post('/frontend/infografis/{id}/update', [AdminController::class, 'infografisUpdate'])->name('frontend.infografis.update');
        Route::delete('/frontend/infografis/{id}', [AdminController::class, 'infografisDestroy'])->name('frontend.infografis.destroy');

        // Quotes Frontend CRUD
        Route::post('/frontend/quotes', [AdminController::class, 'quoteStore'])->name('frontend.quotes.store');
        Route::post('/frontend/quotes/{id}/update', [AdminController::class, 'quoteUpdate'])->name('frontend.quotes.update');
        Route::delete('/frontend/quotes/{id}', [AdminController::class, 'quoteDestroy'])->name('frontend.quotes.destroy');

        // Kegiatan Frontend CRUD
        Route::post('/frontend/kegiatan', [AdminController::class, 'kegiatanStore'])->name('frontend.kegiatan.store');
        Route::post('/frontend/kegiatan/{id}/update', [AdminController::class, 'kegiatanUpdate'])->name('frontend.kegiatan.update');
        Route::delete('/frontend/kegiatan/{id}', [AdminController::class, 'kegiatanDestroy'])->name('frontend.kegiatan.destroy');

        // Indikator Frontend CRUD
        Route::post('/frontend/indikator', [AdminController::class, 'indikatorStore'])->name('frontend.indikator.store');
        Route::post('/frontend/indikator/{id}/update', [AdminController::class, 'indikatorUpdate'])->name('frontend.indikator.update');
        Route::delete('/frontend/indikator/{id}', [AdminController::class, 'indikatorDestroy'])->name('frontend.indikator.destroy');

        // Input Hari Kerja Aktif Bulanan & Kalender
        Route::get('/hari-kerja', [AdminController::class, 'hariKerjaIndex'])->name('hari_kerja.index');
        Route::post('/hari-kerja', [AdminController::class, 'hariKerjaStore'])->name('hari_kerja.store');
        Route::post('/hari-kerja/tanggal', [AdminController::class, 'hariKerjaTanggalStore'])->name('hari_kerja.tanggal.store');
        Route::post('/hari-kerja/bulk', [AdminController::class, 'hariKerjaBulkStore'])->name('hari_kerja.bulk.store');
        Route::delete('/hari-kerja/tanggal/{id}', [AdminController::class, 'hariKerjaTanggalDestroy'])->name('hari_kerja.tanggal.destroy');
        Route::post('/hari-kerja/reset', [AdminController::class, 'hariKerjaResetBulan'])->name('hari_kerja.reset');
        Route::get('/hari-kerja/template-excel', [AdminController::class, 'hariKerjaDownloadTemplate'])->name('hari_kerja.template');
        Route::post('/hari-kerja/import-excel', [AdminController::class, 'hariKerjaImportExcel'])->name('hari_kerja.import');

        // Manage Frontend User Publik
        Route::get('/user-publik', [AdminController::class, 'userPublikIndex'])->name('user_publik.index');
        Route::post('/user-publik', [AdminController::class, 'userPublikStore'])->name('user_publik.store');
        Route::delete('/user-publik/{id}', [AdminController::class, 'userPublikDestroy'])->name('user_publik.destroy');

        // Pengaturan Honor Mitra
        Route::get('/honor-mitra', [HonorMitraController::class, 'index'])->name('honor_mitra.index');
        Route::post('/honor-mitra', [HonorMitraController::class, 'store'])->name('honor_mitra.store');
        Route::delete('/honor-mitra/{id}', [HonorMitraController::class, 'destroy'])->name('honor_mitra.destroy');
        Route::get('/honor-mitra/download-riwayat', [HonorMitraController::class, 'downloadRiwayatPengaturan'])->name('honor_mitra.download_riwayat');
        Route::get('/honor-mitra/download-alokasi', [HonorMitraController::class, 'downloadRiwayatAlokasi'])->name('honor_mitra.download_alokasi');

        // Pengaturan Tampilan Backend
        Route::get('/tampilan', [AdminController::class, 'tampilanIndex'])->name('tampilan.index');
        Route::post('/tampilan', [AdminController::class, 'tampilanUpdate'])->name('tampilan.update');
        Route::post('/tampilan/reset', [AdminController::class, 'tampilanReset'])->name('tampilan.reset');

        // Pengumuman Backend
        Route::get('/pengumuman', [AdminController::class, 'pengumumanIndex'])->name('pengumuman.index');
        Route::post('/pengumuman', [AdminController::class, 'pengumumanStore'])->name('pengumuman.store');
        Route::post('/pengumuman/{id}/update', [AdminController::class, 'pengumumanUpdate'])->name('pengumuman.update');
        Route::delete('/pengumuman/{id}', [AdminController::class, 'pengumumanDestroy'])->name('pengumuman.destroy');
        Route::post('/pengumuman/{id}/toggle', [AdminController::class, 'pengumumanToggle'])->name('pengumuman.toggle');
    });

    // =========================================================================
    // H & I & J & P. ALOKASI PEKERJAAN (RBAC: Non-admin only)
    // =========================================================================
    Route::prefix('alokasi')->name('alokasi.')->middleware('role:non-admin')->group(function () {
        
        // Kelola Alokasi Kinerja: KETUA TIM & KEPALA BPS (Tambah, Edit, Hapus, Import Excel)
        Route::middleware('role:penilai')->group(function () {
            Route::post('/input', [AlokasiController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AlokasiController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [AlokasiController::class, 'update'])->name('update');
            Route::delete('/{id}', [AlokasiController::class, 'destroy'])->name('hapus');
            // Import Excel (banyak anggota)
            Route::get('/template-excel', [AlokasiController::class, 'downloadTemplate'])->name('template');
            Route::post('/import-excel', [AlokasiController::class, 'importExcel'])->name('import');
        });

        // Alokasi Kinerja & Rekap Kinerja (Ketua Tim, Kepala BPS, Pegawai)
        Route::get('/tim', [AlokasiController::class, 'tim'])->name('tim');
        Route::get('/pegawai', [AlokasiController::class, 'pegawai'])->name('pegawai');
        Route::get('/kalender', [AlokasiController::class, 'kalender'])->name('kalender');
    });

    // =========================================================================
    // M. GRAFIK PERBANDINGAN SKOR KINERJA
    // =========================================================================
    Route::prefix('kinerja')->name('kinerja.')->middleware('role:non-admin')->group(function () {
        Route::get('/grafik', [KinerjaController::class, 'grafik'])->name('grafik');
    });

    // =========================================================================
    // N & Q. CKP (CKP Saya, Realisasi, Penilaian, Laporan & Cetak)
    // =========================================================================
    Route::prefix('ckp')->name('ckp.')->middleware('role:non-admin')->group(function () {
        // CKP Saya
        Route::get('/', [CkpController::class, 'index'])->name('index');
        Route::post('/edit-realisasi/{id}', [CkpController::class, 'ckp_edit'])->name('edit_realisasi');
        Route::get('/export-excel-gabungan', [CkpController::class, 'exportGabunganExcel'])->name('export_gabungan');

        // Pekerjaan Tambahan
        Route::get('/tambah-tambahan', [CkpController::class, 'ckp_tambah'])->name('tambah');
        Route::post('/aksi-tambahan', [CkpController::class, 'ckp_aksi_tambahan'])->name('aksi_tambahan');
        Route::get('/tambahan/{id}/edit', [CkpController::class, 'ckp_edit_tambahan'])->name('edit_tambahan');
        Route::post('/tambahan/{id}/update', [CkpController::class, 'ckp_update'])->name('update_tambahan');
        Route::delete('/tambahan/{id}', [CkpController::class, 'ckp_hapus_tambahan'])->name('hapus_tambahan');

        // Penilaian CKP (Khusus Penilai: Ketua Tim & Kepala BPS)
        Route::middleware('role:penilai')->group(function () {
            Route::get('/penilaian', [CkpController::class, 'ckp_nilai'])->name('nilai');
            Route::post('/penilaian/{id}/simpan', [CkpController::class, 'ckp_nilai_edit'])->name('nilai_edit');
        });

        // Laporan CKP Bulanan & Export
        Route::get('/laporan', [CkpController::class, 'laporan'])->name('laporan');
        Route::get('/export-excel', [CkpController::class, 'exportExcel'])->name('export_excel');
        Route::get('/export-pdf', [CkpController::class, 'exportPdf'])->name('export_pdf');

        // Dokumen Cetak Resmi BPS
        Route::get('/cetak/realisasi/{tahun}/{bulan}', [CkpController::class, 'ckp_cetak'])->name('cetak');
        Route::get('/cetak/target/{tahun}/{bulan}', [CkpController::class, 'ckp_t_cetak'])->name('t_cetak');

        // Approval CKP Digital (Pengajuan oleh Pegawai/Ketua Tim & Persetujuan Kepala BPS)
        Route::post('/ajukan-persetujuan', [CkpApprovalController::class, 'submit'])->name('approval.submit');
        Route::middleware('role:kepala_bps')->group(function () {
            Route::get('/persetujuan', [CkpApprovalController::class, 'index'])->name('approval.index');
            Route::post('/persetujuan/{id}/approve', [CkpApprovalController::class, 'approve'])->whereNumber('id')->name('approval.approve');
            Route::post('/persetujuan/{id}/kembalikan', [CkpApprovalController::class, 'returnForRevision'])->whereNumber('id')->name('approval.return');
            Route::get('/rekap-disetujui', [CkpApprovalController::class, 'rekap'])->name('approval.rekap');
            Route::delete('/rekap-disetujui/{id}', [CkpApprovalController::class, 'destroy'])->whereNumber('id')->name('approval.destroy');
        });

        // Monitoring Pegawai
        Route::get('/monitoring', [CkpController::class, 'ckp_user'])->name('monitoring');
        Route::get('/monitoring/{id_user}', [CkpController::class, 'ckp_user_detail'])->name('user_detail');
        Route::get('/{id}', [CkpController::class, 'show'])->name('show');
    });

    // =========================================================================
    // E-SURAT BPS (Daftar Surat, Buat Surat, Cetak, Import Excel, Master Data)
    // Admin & Kepala BPS: melihat/memantau & menyetujui | Ketua Tim & Pegawai: membuat surat
    // =========================================================================
    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route('surat.index');
        })->name('dashboard');

        Route::get('/daftar', [SuratController::class, 'index'])->name('index');
        Route::get('/buat', [SuratController::class, 'create'])->name('create');
        Route::post('/simpan', [SuratController::class, 'store'])->name('store');
        Route::get('/detail/{id}', [SuratController::class, 'show'])->name('show');
        Route::get('/edit/{id}', [SuratController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [SuratController::class, 'update'])->name('update');
        Route::delete('/hapus/{id}', [SuratController::class, 'destroy'])->name('destroy');
        Route::post('/ajukan/{id}', [SuratController::class, 'submit'])->name('submit');
        Route::get('/cetak/{id}', [SuratController::class, 'cetak'])->name('cetak');
        Route::get('/lampiran/download/{id}', [SuratController::class, 'downloadLampiran'])->name('lampiran.download');
        Route::get('/dokumen/download/{id}', [SuratController::class, 'downloadDokumenSurat'])->name('dokumen.download');
        Route::post('/import-excel', [SuratController::class, 'importExcel'])->name('import_excel');
        Route::get('/template-excel', [SuratController::class, 'downloadTemplateExcel'])->name('template_excel');

        // Master Data Surat (Admin Only)
        Route::prefix('master')->name('master.')->middleware('role:admin')->group(function () {
            Route::get('/unit-kerja', [SuratMasterController::class, 'unitKerjaIndex'])->name('unit_kerja.index');
            Route::post('/unit-kerja', [SuratMasterController::class, 'unitKerjaStore'])->name('unit_kerja.store');
            Route::put('/unit-kerja/{id}', [SuratMasterController::class, 'unitKerjaUpdate'])->name('unit_kerja.update');
            Route::delete('/unit-kerja/{id}', [SuratMasterController::class, 'unitKerjaDestroy'])->name('unit_kerja.destroy');

            Route::get('/jenis-surat', [SuratMasterController::class, 'jenisSuratIndex'])->name('jenis_surat.index');
            Route::post('/jenis-surat', [SuratMasterController::class, 'jenisSuratStore'])->name('jenis_surat.store');
            Route::put('/jenis-surat/{id}', [SuratMasterController::class, 'jenisSuratUpdate'])->name('jenis_surat.update');

            Route::get('/template', [SuratMasterController::class, 'templateIndex'])->name('template.index');
            Route::post('/template', [SuratMasterController::class, 'templateStore'])->name('template.store');
            Route::put('/template/{id}', [SuratMasterController::class, 'templateUpdate'])->name('template.update');

            Route::get('/penomoran', [SuratMasterController::class, 'penomoranIndex'])->name('penomoran.index');
        });
    });

    // =========================================================================
    // KINERJA MITRA (Sobat BPS: Detail Informasi Mitra, Alokasi & Penilaian)
    // =========================================================================
    Route::prefix('kinerja-mitra')->name('kinerja-mitra.')->middleware('role:non-admin')->group(function () {
        // Katalog & Detail Informasi Mitra (Ketua Tim, Anggota Tim, Kepala BPS)
        Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.index');
        Route::get('/mitra/{id}', [MitraController::class, 'show'])->name('mitra.show');

        // Master Data Mitra: HANYA KETUA TIM (Input, Edit, Hapus, Import)
        Route::prefix('master-mitra')->name('master_mitra.')->middleware('role:ketua_tim')->group(function () {
            Route::get('/', [MitraController::class, 'masterIndex'])->name('index');
            Route::post('/', [MitraController::class, 'masterStore'])->name('store');
            Route::get('/template-excel', [MitraController::class, 'downloadTemplate'])->name('template');
            Route::post('/import-excel', [MitraController::class, 'importExcel'])->name('import');
            Route::post('/{id}/update', [MitraController::class, 'masterUpdate'])->name('update');
            Route::post('/{id}/toggle-status', [MitraController::class, 'masterToggleStatus'])->name('toggle');
            Route::delete('/{id}', [MitraController::class, 'masterDestroy'])->name('destroy');
        });

        // Alokasi Pekerjaan Mitra: HANYA KETUA TIM
        Route::prefix('alokasi')->name('alokasi.')->middleware('role:ketua_tim')->group(function () {
            Route::get('/', [AlokasiMitraController::class, 'index'])->name('index');
            Route::post('/', [AlokasiMitraController::class, 'store'])->name('store');
            Route::get('/cek-kuota', [AlokasiMitraController::class, 'cekKuota'])->name('cek-kuota');
            Route::get('/template-excel', [AlokasiMitraController::class, 'downloadTemplate'])->name('template');
            Route::post('/import-excel', [AlokasiMitraController::class, 'importExcel'])->name('import');
            Route::get('/{id}/edit', [AlokasiMitraController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [AlokasiMitraController::class, 'update'])->name('update');
            Route::delete('/{id}', [AlokasiMitraController::class, 'destroy'])->name('destroy');
        });

        // Penilaian Kinerja Mitra
        Route::prefix('penilaian')->name('penilaian.')->group(function () {
            // Read & Monitoring (Seluruh Non-Admin, termasuk Kepala BPS sebagai viewer)
            Route::get('/', [PenilaianMitraController::class, 'index'])->name('index');
            // Simpan Penilaian: HANYA PENILAI MITRA (Ketua Tim & Anggota Tim)
            Route::post('/', [PenilaianMitraController::class, 'store'])->middleware('role:penilai_mitra')->name('store');
        });
    });

});
