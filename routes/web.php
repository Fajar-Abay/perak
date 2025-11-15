<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\HargaController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\OrderanController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PembayaranController;

Route::get('/login', [AuthController::class, 'loginForm'])->name('loginForm');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class)->except(['create', 'edit', 'show']);
    Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
    Route::get("/harga", [HargaController::class, 'index'])->name('harga.index');
    Route::post("/harga", [HargaController::class, 'store'])->name('harga.store');
    Route::put("/harga/{id}", [HargaController::class, 'update'])->name('harga.update');
    Route::delete("/harga/{id}", [HargaController::class, 'destroy'])->name('harga.destroy');
    Route::get('riwayat/{harga}', [HargaController::class, 'riwayat'])->name('harga.riwayat');

    Route::get("/users", [UsersController::class, 'index'])->name('users.index');
    Route::post("/users", [UsersController::class, 'store'])->name('users.store');
    Route::put("/users/{id}", [UsersController::class, 'update'])->name('users.update');
    Route::delete("/users/{id}", [UsersController::class, 'destroy'])->name('users.destroy');
     Route::put('/users/{user}/password', [UsersController::class, 'updatePassword'])->name('users.password');

    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile/{id}', [AdminController::class, 'update'])->name('profile.update');

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{id}/verify', [PembayaranController::class, 'verifyPayment'])->name('pembayaran.verify');
    Route::get('/pembayaran/{id}/detail', [PembayaranController::class, 'detail'])->name('pembayaran.detail');
});

Route::prefix('admin')->group(function () {
    Route::get('/orders', [OrderanController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderanController::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{id}/status', [OrderanController::class, 'updateStatus'])->name('admin.orders.updateStatus');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/chart-data/{kategoriId}', [HomeController::class, 'getChartData'])->name('api.chart.data');


Route::post('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
Route::get("/products", [OrderController::class, 'index'])->name('order.index');
Route::post("/payment", [PaymentController::class, 'payment'])->name('payment.submit');



// Tambahkan route ini
Route::get('/check-order', [OrderController::class, 'checkOrderPage'])->name('order.check.page');
Route::post('/check-order', [OrderController::class, 'checkOrder'])->name('order.check');
Route::get('/orders/{id}', [OrderController::class, 'orderDetail'])->name('order.detail');
Route::get('/orders/item-check/{id}', [OrderController::class, 'itemCheck'])->name('orders.itemCheck');
// // routes/web.php
// // routes/web.php
// Route::get('/add-monthly-data', function() {
//     // Cari harga yang ada
//     $harga = \App\Models\Harga::first();

//     if (!$harga) {
//         return "Tidak ada data harga. Buat dulu data harga.";
//     }

//     // Data untuk beberapa bulan sebelumnya
//     $monthlyData = [
//         ['month' => 1, 'year' => 2025, 'beli' => 95000, 'jual' => 290000],  // Agustus
//         ['month' => 2, 'year' => 2025, 'beli' => 97000, 'jual' => 295000],  // September
//         ['month' => 3, 'year' => 2025, 'beli' => 99000, 'jual' => 298000], // Oktober
//         ['month' => 4, 'year' => 2025, 'beli' => 105000, 'jual' => 312000], // November
//     ];

//     $added = 0;
//     foreach ($monthlyData as $data) {
//         // Cek apakah sudah ada data untuk bulan ini
//         $existing = \App\Models\Riwayat::where('harga_id', $harga->id)
//             ->where('bulan', $data['month'])
//             ->where('tahun', $data['year'])
//             ->first();

//         if (!$existing) {
//             \App\Models\Riwayat::create([
//                 'harga_id' => $harga->id,
//                 'harga_beli' => $data['beli'],
//                 'harga_jual' => $data['jual'],
//                 'tanggal' => Carbon::createFromDate($data['year'], $data['month'], 15), // Tanggal tengah bulan
//                 'bulan' => $data['month'],
//                 'tahun' => $data['year']
//             ]);
//             $added++;
//         }
//     }

//     return "Berhasil menambahkan $added data bulanan untuk harga ID: " . $harga->id;
// });


// Tambahkan di routes/web.php
Route::get('/test-storage', function() {
    // Test dengan path yang lebih simple
    $testPath = 'test_simple.png';
    $testContent = QrCode::format('png')->size(100)->generate('Simple Test');

    try {
        $result = Storage::disk('public')->put($testPath, $testContent);

        return response()->json([
            'success' => $result,
            'file_exists' => Storage::disk('public')->exists($testPath),
            'files_in_root' => Storage::disk('public')->files('/'),
            'directories' => Storage::disk('public')->directories('/')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'storage_path' => Storage::disk('public')->path(''),
            'is_writable' => is_writable(Storage::disk('public')->path(''))
        ], 500);
    }
});
