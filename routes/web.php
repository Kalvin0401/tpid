<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\HargaKomoditasController;
use App\Http\Controllers\KomoditasController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\LaporanHargaController;
use App\Http\Controllers\PasarController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'index'])
    ->name('home');


Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');
/*
|--------------------------------------------------------------------------
| REDIRECT DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED (SEMUA ROLE)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Master Data
    Route::resource('komoditas', KomoditasController::class)
    ->parameters(['komoditas' => 'komoditas']);
   // Route::resource('kecamatan', KecamatanController::class);
    Route::resource('pasar', PasarController::class);
    
    // =========================
    // DATA HARGA (ADMIN)
    // =========================
    Route::get('/harga',
            [HargaKomoditasController::class, 'index'])
            ->name('harga.index');

    // =========================
    // PDF EXPORT
    // =========================
    Route::get('/harga-pdf', 
        [LaporanHargaController::class, 'form'])
        ->name('harga.pdf.form');

    Route::post('/harga-pdf/download', 
        [LaporanHargaController::class, 'download'])
        ->name('harga.pdf.download');

    // =========================
    // EXCEL EXPORT
    // =========================
    Route::get('/harga-export', 
        [HargaKomoditasController::class, 'formExport'])
        ->name('harga.export.form');

    Route::post('/harga-export/download', 
        [HargaKomoditasController::class, 'exportBulanan'])
        ->name('harga.export.download');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
   // Rute CRUD User
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // =========================
    // API INFLASI
    // =========================
    Route::get('/inflasi-kecamatan/{id}', function ($id) {

        $query = \App\Models\HargaKomoditas::query();

        if ($id !== 'all') {
            $query->where('kecamatan_id', $id);
        }

        $data = $query->select(
                DB::raw("DATE_FORMAT(tanggal,'%Y-%m') as bulan"),
                DB::raw("AVG(harga) as rata_harga")
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $bulan = [];
        $inflasi = [];

        for ($i = 1; $i < count($data); $i++) {
            $bulan[] = $data[$i]->bulan;
            $inflasi[] = round(
                (($data[$i]->rata_harga - $data[$i-1]->rata_harga)
                / $data[$i-1]->rata_harga) * 100,
                2
            );
        }

        return response()->json([
            'bulan' => $bulan,
            'inflasi' => $inflasi
        ]);
    });

});

/*
|--------------------------------------------------------------------------
| USER AREA (PETUGAS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/harga/download', 
        [HargaKomoditasController::class, 'downloadPdf'])
        ->name('harga.download');

    
    Route::get('/harga/create', [HargaKomoditasController::class,'create'])
        ->name('harga.create');

    Route::post('/harga/store', [HargaKomoditasController::class,'store'])
        ->name('harga.store');

    Route::resource('harga', HargaKomoditasController::class)
        ->except(['destroy']);
});

require __DIR__.'/auth.php';