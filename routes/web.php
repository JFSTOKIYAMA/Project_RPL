<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\HpController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaAuthController;
use App\Http\Controllers\PenggunaDashboardController;
use App\Http\Controllers\RentalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =======================
// DEBUG ROUTES
// =======================
if (app()->environment('local')) {
    Route::get('/debug/routes', function () {
        $routes = [];
        foreach (Route::getRoutes() as $route) {
            if (strpos($route->uri(), 'pengguna') !== false || strpos($route->uri(), 'rentals') !== false) {
                $routes[] = [
                    'method' => implode('|', $route->methods()),
                    'uri' => $route->uri(),
                    'name' => $route->getName(),
                    'action' => $route->getActionName(),
                ];
            }
        }
        return response()->json($routes);
    });
    
    Route::get('/debug/test-history', function () {
        try {
            $rentals = \App\Models\Rental::with(['pengguna', 'hp'])->orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => 'ok',
                'rentals_count' => $rentals->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    });
}

// =======================
// HALAMAN AWAL
// =======================
Route::get('/', function () {
    $rentals = null;
    if (\Illuminate\Support\Facades\Auth::guard('pengguna')->check()) {
        $rentals = \App\Models\Rental::where('pengguna_id', \Illuminate\Support\Facades\Auth::guard('pengguna')->id())
            ->with(['pengguna', 'hp'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    return view('pengguna.pilihhp', compact('rentals'));
})->name('index');


// =======================
// PILIH HP
// =======================
Route::get('/pengguna/pilih-hp', function () {
    return view('pengguna.pilihhp');
})->name('pengguna.pilih.hp');


// =======================
// DATA HP
// =======================
Route::middleware('auth:pengguna')->group(function () {
    Route::get('/hp/android', [HpController::class, 'indexAndroid'])
        ->name('hp.index.android');

    Route::get('/hp/iphone', [HpController::class, 'indexIphone'])
        ->name('hp.index.iphone');
});


// =======================
// AUTH ADMIN
// =======================
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =======================
// AUTH PENGGUNA
// =======================
Route::get('/pengguna/login', [PenggunaAuthController::class, 'showLoginForm'])
    ->name('pengguna.login');

Route::post('/pengguna/login', [PenggunaAuthController::class, 'login']);

Route::get('/pengguna/register', [PenggunaAuthController::class, 'showRegisterForm'])
    ->name('pengguna.register');

Route::post('/pengguna/register', [PenggunaAuthController::class, 'register']);

Route::post('/pengguna/logout', [PenggunaAuthController::class, 'logout'])
    ->name('pengguna.logout');


// =======================
// ADMIN (LOGIN WAJIB)
// =======================
Route::middleware('auth')->group(function () {

    Route::resource('pengguna', PenggunaController::class);

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::post('/rentals/{rental_id}/approve', [AdminController::class, 'approveRental'])
        ->name('rentals.approve');

    Route::post('/rentals/{rental_id}/reject', [AdminController::class, 'rejectRental'])
        ->name('rentals.reject');

    Route::get('/hp/android/create', [HpController::class, 'createAndroid'])
        ->name('hp.create.android');

    Route::get('/hp/iphone/create', [HpController::class, 'createIphone'])
        ->name('hp.create.iphone');

    Route::post('/hp', [HpController::class, 'store'])
        ->name('hp.store');

    Route::get('/hp/manage', [HpController::class, 'manageIndex'])
        ->name('hp.manage');

    Route::get('/hp/{id}/edit', [HpController::class, 'edit'])
        ->name('hp.edit');

    Route::put('/hp/{id}', [HpController::class, 'update'])
        ->name('hp.update');

    Route::delete('/hp/{id}', [HpController::class, 'destroy'])
        ->name('hp.destroy');
});


// =======================
// PENGGUNA (LOGIN WAJIB)
// =======================
Route::middleware('auth:pengguna')->group(function () {

    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'dashboard'])
        ->name('pengguna.dashboard');

    Route::get('/rentals/create/{hp_id}', [RentalController::class, 'create'])
        ->name('rentals.create');

    Route::post('/rentals', [RentalController::class, 'store'])
        ->name('rentals.store');

    Route::get('/rentals/{rental_id}/processing', [RentalController::class, 'processing'])
        ->name('rentals.processing');

    Route::post('/rentals/{rental_id}/upload-bukti', [RentalController::class, 'uploadBuktiTransfer'])
        ->name('rentals.upload-bukti');
});
