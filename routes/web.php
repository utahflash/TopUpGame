
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPackageController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\MidtransNotificationController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/topup/{game:slug}', [TopUpController::class, 'show'])
    ->name('topup.show');

Route::post('/topup/{game:slug}', [TopUpController::class, 'store'])
    ->name('topup.store');

Route::get('/pesanan/{order}', [TopUpController::class, 'success'])
    ->name('topup.success');

Route::get('/pesanan/{order}/status', [TopUpController::class, 'status'])
    ->middleware('throttle:60,1')
    ->name('topup.status');

Route::post('/pesanan/{order}/pembayaran', [TopUpController::class, 'pay'])
    ->middleware('throttle:10,1')
    ->name('topup.payment.start');

Route::post('/pesanan/{order}/pembayaran/konfirmasi', [TopUpController::class, 'confirmPayment'])
    ->middleware('throttle:10,1')
    ->name('topup.payment.confirm');

Route::post('/midtrans/notifications', [MidtransNotificationController::class, 'store'])
    ->name('midtrans.notifications');

Route::get('/admin/login', [AdminAuthController::class, 'create'])
    ->name('login');

Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->name('admin.login.store');

Route::get('/akun/daftar', [CustomerAuthController::class, 'registerForm'])
    ->name('customer.register');

Route::post('/akun/daftar', [CustomerAuthController::class, 'register'])
    ->name('customer.register.store');

Route::get('/akun/login', [CustomerAuthController::class, 'loginForm'])
    ->name('customer.login');

Route::post('/akun/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.store');

Route::get('/akun/profil', function (Request $request) {
    $customer = $request->user();

    if (!$customer) {
        return redirect()->route('customer.login');
    }

    abort_if((bool) $customer->is_admin, 403);

    return view('customer.profile', compact('customer'));
})->name('customer.profile');

Route::get('/akun/riwayat', [CustomerAuthController::class, 'history'])
    ->name('customer.history');

Route::post('/akun/logout', [CustomerAuthController::class, 'logout'])
    ->name('customer.logout');


Route::middleware('auth')->group(function () {

    Route::get('/admin/pesanan', [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/admin/pesanan/status', [AdminOrderController::class, 'status'])
        ->middleware('throttle:60,1')
        ->name('admin.orders.status');

    Route::get('/admin/paket', [AdminPackageController::class, 'index'])
        ->name('admin.packages.index');

    Route::get('/admin/paket/tambah', [AdminPackageController::class, 'create'])
        ->name('admin.packages.create');

    Route::post('/admin/paket', [AdminPackageController::class, 'store'])
        ->name('admin.packages.store');

    Route::get('/admin/paket/{topupPackage}/edit', [AdminPackageController::class, 'edit'])
        ->name('admin.packages.edit');

    Route::put('/admin/paket/{topupPackage}', [AdminPackageController::class, 'update'])
        ->name('admin.packages.update');

    Route::patch('/admin/paket/{topupPackage}/toggle', [AdminPackageController::class, 'toggle'])
        ->name('admin.packages.toggle');

    Route::get('/admin/game', [AdminGameController::class, 'index'])
        ->name('admin.games.index');

    Route::get('/admin/game/tambah', [AdminGameController::class, 'create'])
        ->name('admin.games.create');

    Route::post('/admin/game', [AdminGameController::class, 'store'])
        ->name('admin.games.store');

    Route::get('/admin/game/{game}/edit', [AdminGameController::class, 'edit'])
        ->name('admin.games.edit');

    Route::put('/admin/game/{game}', [AdminGameController::class, 'update'])
        ->name('admin.games.update');

    Route::patch('/admin/game/{game}/toggle', [AdminGameController::class, 'toggle'])
        ->name('admin.games.toggle');

    Route::delete('/admin/game/{game}', [AdminGameController::class, 'destroy'])
        ->name('admin.games.destroy');

    Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])
        ->name('admin.logout');
});
