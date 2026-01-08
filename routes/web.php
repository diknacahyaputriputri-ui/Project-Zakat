<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MuzakiController;
use App\Http\Controllers\Admin\MustahiqController;
use App\Http\Controllers\Admin\PenyaluranController;
use App\Http\Controllers\Admin\PengeluaranController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\MuzakiKwitansiController;
use App\Http\Controllers\Admin\MuzakiScanController;
use App\Http\Controllers\Admin\NotificationController;

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'is_admin'])
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ======================
    // EXPORT ALL DATA (EXCEL)
    // ======================
    Route::get('/export-all', [ExportController::class, 'exportAll'])
        ->name('export.all');

    // ======================
    // MUZAKI
    // ======================
    Route::resource('muzaki', MuzakiController::class);

    Route::get('muzaki-export/pdf', [MuzakiController::class, 'exportPdf'])
        ->name('muzaki.export.pdf');

    Route::get('muzaki-export/xlsx', [MuzakiController::class, 'exportExcel'])
        ->name('muzaki.export.xlsx');

    // Kwitansi
    Route::get('kwitansi/create/{muzaki}', [MuzakiKwitansiController::class, 'create'])
        ->name('kwitansi.create');

    Route::post('kwitansi/store', [MuzakiKwitansiController::class, 'store'])
        ->name('kwitansi.store');

    // Scan Muzaki
    Route::post('muzaki/scan', [MuzakiScanController::class, 'store'])
        ->name('muzaki.scan.store');

    Route::post(
        'muzaki/scan-create',
        [MuzakiScanController::class, 'createMuzakiFromScan']
    )->name('muzaki.scan.createNew');

    // ======================
    // MUSTAHIQ, PENYALURAN, PENGELUARAN
    // ======================
    Route::resource('mustahiq', MustahiqController::class);
    Route::resource('penyaluran', PenyaluranController::class);
    Route::resource('pengeluaran', PengeluaranController::class);

    // ======================
    // NOTIFICATIONS
    // ======================
    Route::get('notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('notifications/mark-read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('user.home');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
})->name('login.post');