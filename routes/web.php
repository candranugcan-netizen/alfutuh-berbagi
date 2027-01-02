<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriKeuanganController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\QuranController;
use App\Http\Controllers\HadithController;
use App\Http\Controllers\ZakatController;
use App\Http\Controllers\KhutbahController;
use App\Http\Controllers\KultumController;
use App\Http\Controllers\KajianController;
use App\Http\Controllers\BuletinController;
use App\Http\Controllers\TanyaUstadzController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminEventQuizController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\AdminPenyaluranController;
use App\Http\Controllers\Admin\AdminProgramController;
use App\Http\Controllers\Admin\AdminKabarController;
use App\Http\Controllers\Admin\AdminBankController;
use App\Http\Controllers\Admin\AdminKajianController;
use App\Http\Controllers\Admin\AdminBuletinController;
use App\Http\Controllers\Admin\AdminTanyaUstadzController;
use App\Http\Controllers\Admin\LaporanInternalController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Models\Keuangan;
use App\Models\Kegiatan;
use App\Models\Donation;
use App\Models\Program;
use App\Models\Penyaluran;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Donatur & Tamu / Guest)
|--------------------------------------------------------------------------
*/
// Sitemap XML Dinamis (https://alfutuh.my.id/sitemap.xml)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Welcome Screen (Halaman Awalan Masuk Website -> Redirect ke /beranda)
Route::view('/', 'welcome-screen')->name('welcome');

// Beranda Utama Model KitaBisa
Route::get('/beranda', [LandingController::class, 'index'])->name('landing');

// Eksplorasi Program Donasi
Route::get('/programs', [LandingController::class, 'programs'])->name('programs.index');
Route::get('/program/{slug}', [LandingController::class, 'programDetail'])->name('programs.show');

// Alur Donasi
Route::get('/program/{slug}/donasi', [DonationController::class, 'create'])->name('donations.create');
Route::post('/program/{slug}/donasi', [DonationController::class, 'store'])->name('donations.store');

// Instruksi Pembayaran Transfer Bank & QRIS
Route::get('/donasi/{kode_donasi}', [DonationController::class, 'payment'])->name('donations.payment');
Route::post('/donasi/{kode_donasi}/bukti', [DonationController::class, 'uploadProof'])->name('donations.upload-proof');

// Riwayat Donasi (Pengguna Terdaftar & Lacak Tamu)
Route::get('/donasi-saya', [DonationController::class, 'myDonations'])->name('donations.my-donations');
Route::post('/donasi-saya/lacak', [DonationController::class, 'trackGuest'])->name('donations.track-guest');

// Kabar Terbaru & Cerita Penyaluran
Route::get('/kabar', [LandingController::class, 'kabars'])->name('kabars.index');
Route::get('/kabar/{slug}', [LandingController::class, 'kabarDetail'])->name('kabars.show');

// Halaman Doa & Dukungan Donatur Publik
Route::get('/doa-donatur', [LandingController::class, 'doaDonatur'])->name('donations.doa');

// Laporan Transparansi Donasi & Kas
Route::get('/transparansi', [LandingController::class, 'transparansi'])->name('transparansi');

// Halaman Fitur-Fitur Islami (Halaman index /islami dialihkan ke Beranda)
Route::redirect('/islami', '/beranda');
Route::get('/islami/quran', [QuranController::class, 'index'])->name('islami.quran.index');
Route::get('/islami/quran/{nomor}', [QuranController::class, 'show'])->whereNumber('nomor')->name('islami.quran.show');
Route::get('/islami/hadits', [HadithController::class, 'index'])->name('islami.hadits.index');
Route::get('/islami/hadits/{book}', [HadithController::class, 'show'])->name('islami.hadits.show');
Route::get('/islami/zakat', [ZakatController::class, 'index'])->name('islami.zakat.index');
Route::get('/islami/khutbah', [KhutbahController::class, 'index'])->name('islami.khutbah.index');
Route::post('/islami/khutbah/generate', [KhutbahController::class, 'generate'])->middleware('throttle:10,1')->name('islami.khutbah.generate');
Route::get('/islami/kultum', [KultumController::class, 'index'])->name('islami.kultum.index');
Route::post('/islami/kultum/generate', [KultumController::class, 'generate'])->middleware('throttle:10,1')->name('islami.kultum.generate');
Route::get('/islami/kajian', [KajianController::class, 'index'])->name('islami.kajian.index');
Route::get('/islami/kajian/jadwal', [KajianController::class, 'jadwal'])->name('islami.kajian.jadwal');
Route::get('/islami/kajian/galeri', [KajianController::class, 'galleryFeed'])->name('islami.kajian.gallery');
Route::post('/islami/kajian/galeri/{id}/view', [KajianController::class, 'incrementGalleryView'])->whereNumber('id')->middleware('throttle:60,1')->name('islami.kajian.gallery.view');
Route::post('/islami/kajian/galeri/{id}/like', [KajianController::class, 'toggleGalleryLike'])->whereNumber('id')->middleware('throttle:60,1')->name('islami.kajian.gallery.like');

// Tanya Ustadz (Publik: lihat & cari; Terdaftar: ajukan pertanyaan & pantau status)
Route::get('/islami/tanya-ustadz', [TanyaUstadzController::class, 'index'])->name('islami.tanya-ustadz.index');
Route::get('/islami/tanya-ustadz/ajukan', [TanyaUstadzController::class, 'create'])->name('islami.tanya-ustadz.create');
Route::get('/islami/tanya-ustadz/serupa', [TanyaUstadzController::class, 'similar'])->middleware('throttle:60,1')->name('islami.tanya-ustadz.similar');
Route::middleware('auth')->group(function () {
    Route::post('/islami/tanya-ustadz', [TanyaUstadzController::class, 'store'])->middleware('throttle:10,1')->name('islami.tanya-ustadz.store');
    Route::get('/islami/tanya-ustadz/pertanyaan-saya', [TanyaUstadzController::class, 'myQuestions'])->name('islami.tanya-ustadz.my-questions');
    Route::post('/islami/tanya-ustadz/notifikasi/baca', [TanyaUstadzController::class, 'markNotificationsRead'])->name('islami.tanya-ustadz.notifications.read');
});
Route::get('/islami/tanya-ustadz/{slug}', [TanyaUstadzController::class, 'show'])->name('islami.tanya-ustadz.show');

// Buletin Al Futuh (Rak Biblio Pekanan/Bulanan, Mode Baca & Download PDF Langsung)
Route::get('/islami/buletin', [BuletinController::class, 'index'])->name('islami.buletin.index');
Route::get('/islami/buletin/{slug}/download', [BuletinController::class, 'download'])->name('islami.buletin.download');
Route::get('/islami/buletin/{slug}', [BuletinController::class, 'show'])->name('islami.buletin.show');

// Halaman Event Publik & Pendaftaran
Route::get('/event', [EventController::class, 'index'])->name('events.index');
Route::get('/event/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/event/{slug}/daftar', [EventController::class, 'register'])->name('events.register');
Route::post('/event/{slug}/daftar', [EventController::class, 'storeRegistration'])->name('events.register.store');
Route::get('/event/{slug}/quiz', [EventController::class, 'quiz'])->name('events.quiz');
Route::post('/event/{slug}/quiz/verify-token', [EventController::class, 'verifyQuizToken'])->name('events.quiz.verify-token');
Route::post('/event/{slug}/quiz', [EventController::class, 'submitQuiz'])->name('events.quiz.submit');


/*
|--------------------------------------------------------------------------
| Admin & Authenticated Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    // Cek apakah user admin, jika bukan arahkan ke riwayat donasi donatur
    $user = auth()->user();
    if (!$user->isAdmin()) {
        return redirect()->route('donations.my-donations');
    }
    
    // Metrik Donasi
    $pendingVerificationCount = Donation::where('status', 'pending_verification')->count();
    $totalDonasiVerif = Donation::where('status', 'verified')->sum('nominal');
    $totalPenyaluran = Penyaluran::sum('nominal');
    $totalProgram = Program::where('is_active', true)->count();

    // Saldo amanah mengikuti laporan donatur untuk seluruh program.
    $saldo = max(0, $totalDonasiVerif - $totalPenyaluran);
    $totalKegiatan = Kegiatan::count();
    $recentKeuangan = Keuangan::with('kategori')->latest()->take(3)->get();
    
    // Donasi Terbaru yang Perlu Diverifikasi
    $pendingDonations = Donation::with('program')
        ->where('status', 'pending_verification')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'saldo',
        'totalKegiatan',
        'recentKeuangan',
        'pendingVerificationCount',
        'totalDonasiVerif',
        'totalPenyaluran',
        'totalProgram',
        'pendingDonations'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    // 1. Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. Modul Admin Donasi
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Verifikasi Donasi
        Route::get('/donasi', [AdminDonationController::class, 'index'])->name('donasi.index');
        Route::get('/donasi/notifications/poll', [AdminDonationController::class, 'pollNotifications'])->name('donasi.notifications.poll');
        Route::get('/donasi/notifications/vapid-key', [AdminDonationController::class, 'vapidPublicKey'])->name('donasi.notifications.vapid-key');
        Route::post('/donasi/notifications/subscribe', [AdminDonationController::class, 'subscribePush'])->name('donasi.notifications.subscribe');
        Route::post('/donasi/notifications/unsubscribe', [AdminDonationController::class, 'unsubscribePush'])->name('donasi.notifications.unsubscribe');
        Route::post('/donasi/notifications/test-push', [AdminDonationController::class, 'testPush'])->name('donasi.notifications.test-push');
        Route::post('/donasi/{id}/verify', [AdminDonationController::class, 'verify'])->name('donasi.verify');
        Route::post('/donasi/{id}/reject', [AdminDonationController::class, 'reject'])->name('donasi.reject');

        // Input Manual Donasi (Donasi Offline / Kotak Infaq)
        Route::get('/donasi/manual', [AdminDonationController::class, 'createManual'])->name('donasi.manual.create');
        Route::post('/donasi/manual', [AdminDonationController::class, 'storeManual'])->name('donasi.manual.store');

        // Ambil Donasi / Penyaluran Dana (Laporan Transparan)
        Route::get('/penyaluran', [AdminPenyaluranController::class, 'index'])->name('penyaluran.index');
        Route::post('/penyaluran', [AdminPenyaluranController::class, 'store'])->name('penyaluran.store');
        Route::delete('/penyaluran/{id}', [AdminPenyaluranController::class, 'destroy'])->name('penyaluran.destroy');

        // Kelola Program Donasi
        Route::resource('programs', AdminProgramController::class);

        // Kelola Kabar Terbaru
        Route::resource('kabar', AdminKabarController::class);

        // Kelola Rekening Bank
        Route::get('/banks', [AdminBankController::class, 'index'])->name('banks.index');
        Route::post('/banks', [AdminBankController::class, 'store'])->name('banks.store');
        Route::delete('/banks/{id}', [AdminBankController::class, 'destroy'])->name('banks.destroy');

        // Kelola Pengguna, Klasemen Donatur, Riwayat Donasi & Edit/Hapus
        Route::resource('users', AdminUserController::class)->except(['create', 'store']);

        // Kelola Kajian (Jadwal & Galeri Kajian)
        Route::get('/kajian', [AdminKajianController::class, 'index'])->name('kajian.index');
        Route::post('/kajian', [AdminKajianController::class, 'store'])->name('kajian.store');
        Route::put('/kajian/{id}', [AdminKajianController::class, 'update'])->name('kajian.update');
        Route::delete('/kajian/{id}', [AdminKajianController::class, 'destroy'])->name('kajian.destroy');
        Route::post('/kajian/galeri', [AdminKajianController::class, 'storeGallery'])->name('kajian.gallery.store');
        Route::put('/kajian/galeri/{id}', [AdminKajianController::class, 'updateGallery'])->name('kajian.gallery.update');
        Route::delete('/kajian/galeri/{id}', [AdminKajianController::class, 'destroyGallery'])->name('kajian.gallery.destroy');

        // Kelola Tanya Ustadz (Kurasi, Jawaban Ustadz & Kategori)
        Route::get('/tanya-ustadz', [AdminTanyaUstadzController::class, 'index'])->name('tanya-ustadz.index');
        Route::put('/tanya-ustadz/{id}', [AdminTanyaUstadzController::class, 'update'])->name('tanya-ustadz.update');
        Route::delete('/tanya-ustadz/{id}', [AdminTanyaUstadzController::class, 'destroy'])->name('tanya-ustadz.destroy');
        Route::post('/tanya-ustadz/kategori', [AdminTanyaUstadzController::class, 'storeCategory'])->name('tanya-ustadz.categories.store');
        Route::delete('/tanya-ustadz/kategori/{id}', [AdminTanyaUstadzController::class, 'destroyCategory'])->name('tanya-ustadz.categories.destroy');

        // Kelola Buletin (Upload PDF Manual & Generate Template PDF)
        Route::get('/buletin', [AdminBuletinController::class, 'index'])->name('buletin.index');
        Route::get('/buletin/preview-edisi', [AdminBuletinController::class, 'previewEdition'])->name('buletin.preview-edition');
        Route::post('/buletin/upload', [AdminBuletinController::class, 'storeUpload'])->name('buletin.upload.store');
        Route::post('/buletin/template', [AdminBuletinController::class, 'storeTemplate'])->name('buletin.template.store');
        Route::post('/buletin/template/download', [AdminBuletinController::class, 'downloadTemplatePreview'])->name('buletin.template.download');
        Route::get('/buletin/{id}/download', [AdminBuletinController::class, 'download'])->name('buletin.download');
        Route::put('/buletin/{id}', [AdminBuletinController::class, 'update'])->name('buletin.update');
        Route::delete('/buletin/{id}', [AdminBuletinController::class, 'destroy'])->name('buletin.destroy');

        // Kelola Event & Pendaftaran
        Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
        Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
        Route::put('/events/{id}', [AdminEventController::class, 'update'])->name('events.update');
        Route::post('/events/{id}/toggle-registration', [AdminEventController::class, 'toggleRegistration'])->name('events.toggle-registration');
        Route::get('/events/{id}/peserta', [AdminEventController::class, 'registrations'])->name('events.registrations');
        Route::delete('/events/peserta/{id}', [AdminEventController::class, 'destroyRegistration'])->name('events.registrations.destroy');
        Route::get('/events/{id}/quiz', [AdminEventQuizController::class, 'index'])->name('events.quiz');
        Route::post('/events/{id}/quiz/token', [AdminEventQuizController::class, 'updateToken'])->name('events.quiz.token');
        Route::post('/events/{id}/quiz', [AdminEventQuizController::class, 'store'])->name('events.quiz.store');
        Route::put('/events/quiz/{questionId}', [AdminEventQuizController::class, 'update'])->name('events.quiz.update');
        Route::delete('/events/quiz/{questionId}', [AdminEventQuizController::class, 'destroy'])->name('events.quiz.destroy');
        Route::get('/events/{id}/quiz/template', [AdminEventQuizController::class, 'downloadTemplate'])->name('events.quiz.template');
        Route::post('/events/{id}/quiz/import', [AdminEventQuizController::class, 'import'])->name('events.quiz.import');
        Route::delete('/events/{id}', [AdminEventController::class, 'destroy'])->name('events.destroy');

        // Laporan Keuangan Internal Yayasan (BBHQ, TPA, Kajian, dsb. dari Donasi Operasional)
        Route::get('/laporan-internal', [LaporanInternalController::class, 'index'])->name('laporan-internal.index');
        Route::post('/laporan-internal', [LaporanInternalController::class, 'store'])->name('laporan-internal.store');
        Route::delete('/laporan-internal/{id}', [LaporanInternalController::class, 'destroy'])->name('laporan-internal.destroy');
        Route::get('/laporan-internal/export/pdf', [LaporanInternalController::class, 'exportPdf'])->name('laporan-internal.export.pdf');
        Route::get('/laporan-internal/export/excel', [LaporanInternalController::class, 'exportExcel'])->name('laporan-internal.export.excel');
        Route::post('/laporan-internal/kategori', [LaporanInternalController::class, 'storeKategori'])->name('laporan-internal.kategori.store');
        Route::put('/laporan-internal/kategori/{id}', [LaporanInternalController::class, 'updateKategori'])->name('laporan-internal.kategori.update');
        Route::delete('/laporan-internal/kategori/{id}', [LaporanInternalController::class, 'destroyKategori'])->name('laporan-internal.kategori.destroy');
    });

    // 3. Modul Kas Keuangan & Ekspor (Legacy & Sinkronisasi)
    Route::get('/keuangan/export/excel', [KeuanganController::class, 'exportExcel'])->name('keuangan.export.excel');
    Route::get('/keuangan/export/pdf', [KeuanganController::class, 'exportPdf'])->name('keuangan.export.pdf');
    Route::resource('kategori', KategoriKeuanganController::class)->only(['index', 'store', 'destroy']);
    Route::resource('keuangan', KeuanganController::class)->only(['index', 'store', 'destroy']);
    Route::resource('kegiatan', KegiatanController::class)->only(['index', 'store', 'destroy']);
});


/*
|--------------------------------------------------------------------------
| Setup & Migration Helper
|--------------------------------------------------------------------------
*/
// Rute Refresh Token CSRF Otomatis (Mencegah Sesi Habis saat Form Ditinggal Lama)
Route::get('/refresh-csrf', function () {
    return response()->json(['csrf_token' => csrf_token()]);
})->name('refresh-csrf');

// Rute Khusus Storage Link
Route::get('/storage-link-12345', function () {
    try {
        $storagePath = public_path('storage');
        $target = storage_path('app/public');
        $output = '';

        // Opsi ?recreate=1 jika link lama broken atau ingin dibuat ulang
        if (request()->has('recreate') && (file_exists($storagePath) || is_link($storagePath))) {
            if (is_link($storagePath)) {
                @unlink($storagePath);
                $output .= "Symlink lama berhasil dilepas/dihapus.\n";
            } elseif (is_dir($storagePath)) {
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    @rmdir($storagePath);
                } else {
                    @unlink($storagePath);
                }
                $output .= "Direktori link storage lama berhasil dibersihkan.\n";
            }
        }

        // Jalankan Artisan storage:link
        Artisan::call('storage:link');
        $output .= Artisan::output();

        // Fallback manual symlink jika artisan belum membuat link
        if (!file_exists($storagePath) && !is_link($storagePath) && function_exists('symlink')) {
            @symlink($target, $storagePath);
            $output .= "Symlink manual dibuat: [{$target}] -> [{$storagePath}]\n";
        }

        $isLinked = file_exists($storagePath) || is_link($storagePath);
        $status = $isLinked
            ? "STATUS: Storage link AKTIF & TERHUBUNG!\nTarget : {$target}\nPublic : {$storagePath}"
            : "STATUS: Storage link belum terhubung. Silakan coba klik tautan [Buat Ulang Link (Recreate)].";

        $color = $isLinked ? '#10b981' : '#f59e0b';

        return '<pre style="background:#0f172a; color:' . $color . '; padding:24px; font-family:monospace; border-radius:12px; line-height:1.6; font-size:13px;">'
            . "=== AL FUTUH STORAGE:LINK HELPER ===\n\n"
            . trim($output) . "\n\n"
            . $status . "\n\n"
            . '--------------------------------------------------\n'
            . '<a href="/storage-link-12345?recreate=1" style="color:#38bdf8; font-weight:bold; text-decoration:underline;">[Buat Ulang Link (Recreate)]</a> | '
            . '<a href="/storage-link" style="color:#94a3b8; text-decoration:underline;">/storage-link</a> | '
            . '<a href="/" style="color:#f59e0b; font-weight:bold; text-decoration:underline;">← Kembali ke Beranda</a></pre>';
    } catch (\Exception $e) {
        return '<pre style="background:#0f172a; color:#ef4444; padding:20px; font-family:monospace; border-radius:12px;">ERROR STORAGE LINK: ' . $e->getMessage() . '</pre>';
    }
})->name('storage.link.helper');

// Alias rute singkat untuk kemudahan akses
Route::redirect('/storage-link', '/storage-link-12345');

// Rute Diagnosa Sistem & Skema Tabel untuk Produksi
Route::get('/diagnosa-program-12345', function () {
    try {
        $output = "=== AL FUTUH PROGRAM DIAGNOSTICS ===\n\n";

        // 1. Cek Koneksi Database
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        $output .= "[OK] Database connected.\n";

        // 2. Cek Kolom Tabel programs
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('programs');
        $output .= "[INFO] Kolom tabel 'programs':\n" . implode(', ', $columns) . "\n\n";

        // 3. Cek Kolom Tabel kategori_keuangans
        $katColumns = \Illuminate\Support\Facades\Schema::getColumnListing('kategori_keuangans');
        $output .= "[INFO] Kolom tabel 'kategori_keuangans':\n" . implode(', ', $katColumns) . "\n\n";

        // 4. Cek Permission Direktori Storage
        $storageDisk = \Illuminate\Support\Facades\Storage::disk('public');
        $testFile = 'programs/.test_' . time() . '.txt';
        $written = $storageDisk->put($testFile, 'test');
        if ($written) {
            $output .= "[OK] Storage disk 'public' Writable (bisa tulis file).\n";
            $storageDisk->delete($testFile);
        } else {
            $output .= "[WARNING] Storage disk 'public' GAGAL menulis file!\n";
        }

        // 5. Cek Program Aktif & Max Urutan
        $maxUrutan = \App\Models\Program::max('urutan');
        $countProgram = \App\Models\Program::count();
        $output .= "[OK] Total program saat ini: {$countProgram}, Max urutan: {$maxUrutan}\n\n";

        // 6. Cek Log Terakhir
        $logPath = storage_path('logs/laravel.log');
        if (file_exists($logPath)) {
            $logLines = array_slice(file($logPath), -15);
            $output .= "=== 15 BARIS LOG TERAKHIR ===\n" . implode('', $logLines);
        }

        return '<pre style="background:#0f172a; color:#10b981; padding:20px; font-family:monospace; border-radius:12px; line-height:1.5;">' . e($output) . '<br><br><a href="/admin/programs" style="color:#f59e0b; font-weight:bold; text-decoration:underline;">← Kembali ke Kelola Program</a></pre>';
    } catch (\Throwable $e) {
        return '<pre style="background:#0f172a; color:#ef4444; padding:20px; font-family:monospace; border-radius:12px;">ERROR DIAGNOSA: ' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    }
});

Route::get('/migrasi-aman-12345', function () {
    try {
        $migrationFiles = glob(database_path('migrations/*.php')) ?: [];
        sort($migrationFiles);
        $latestMigration = end($migrationFiles);

        if (!$latestMigration) {
            return '<pre style="background:#0f172a; color:#f59e0b; padding:20px; font-family:monospace; border-radius:12px;">Tidak ada file migrasi ditemukan di database/migrations.</pre>';
        }

        $relativePath = 'database/migrations/' . basename($latestMigration);

        Artisan::call('migrate', [
            '--path' => $relativePath,
        ]);

        $output = "=== MIGRASI TERAKHIR ({$relativePath}) ===\n" . Artisan::output();

        // Buat storage link jika belum ada (aman untuk shared hosting tanpa exec())
        if (!file_exists(public_path('storage'))) {
            try {
                if (function_exists('symlink')) {
                    @symlink(storage_path('app/public'), public_path('storage'));
                    if (file_exists(public_path('storage'))) {
                        $output .= "\n=== STORAGE LINK SUKSES ===\n";
                    }
                } elseif (function_exists('exec')) {
                    Artisan::call('storage:link');
                    $output .= "\n=== STORAGE LINK SUKSES ===\n" . Artisan::output();
                } else {
                    $output .= "\n[INFO] Storage link dilewati (fungsi exec/symlink dinonaktifkan di server).\n";
                }
            } catch (\Throwable $linkError) {
                $output .= "\n[INFO] Storage link dilewati: " . $linkError->getMessage() . "\n";
            }
        }

        return '<pre style="background:#0f172a; color:#10b981; padding:20px; font-family:monospace; border-radius:12px;">' . e($output) . '<br><a href="/" style="color:#f59e0b; font-weight:bold; text-decoration:underline;">← Kembali ke Beranda Donasi Al Futuh</a></pre>';
    } catch (\Throwable $e) {
        return '<pre style="background:#0f172a; color:#ef4444; padding:20px; font-family:monospace; border-radius:12px;">ERROR: ' . e($e->getMessage()) . '</pre>';
    }
});

// Rute Migrasi Khusus Tanya Ustadz & Buletin (tanpa mengubah /migrasi-aman-12345)
Route::get('/migrasi-tanya-buletin-12345', function () {
    try {
        $targets = [
            'database/migrations/2026_12_28_000001_create_tanya_ustadz_tables.php',
            'database/migrations/2026_12_28_000002_add_user_read_at_to_tanya_ustadz_questions_table.php',
            'database/migrations/2026_12_28_000003_create_buletins_table.php',
        ];

        $output = "=== MIGRASI TANYA USTADZ & BULETIN ===\n\n";

        foreach ($targets as $relativePath) {
            if (!file_exists(base_path($relativePath))) {
                $output .= "[SKIP] File tidak ditemukan: {$relativePath}\n\n";
                continue;
            }

            Artisan::call('migrate', [
                '--path' => $relativePath,
            ]);

            $output .= "--- {$relativePath} ---\n" . trim(Artisan::output()) . "\n\n";
        }

        $output .= "[SELESAI] Tidak ada tabel lama yang ditimpa/dihapus.";

        return '<pre style="background:#0f172a; color:#10b981; padding:20px; font-family:monospace; border-radius:12px; line-height:1.6;">' . e($output) . '<br><br><a href="/" style="color:#f59e0b; font-weight:bold; text-decoration:underline;">← Kembali ke Beranda Al Futuh</a></pre>';
    } catch (\Throwable $e) {
        return '<pre style="background:#0f172a; color:#ef4444; padding:20px; font-family:monospace; border-radius:12px;">ERROR: ' . e($e->getMessage()) . '</pre>';
    }
});

require __DIR__.'/auth.php';
