<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\Order;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'stats' => [
            [
                'label' => 'Barang aktif',
                'value' => Item::query()->where('status', 'active')->count(),
                'hint' => 'siap dijual dari master data',
            ],
            [
                'label' => 'Kategori',
                'value' => Category::query()->count(),
                'hint' => 'struktur katalog barang',
            ],
            [
                'label' => 'PO submitted',
                'value' => Order::query()->where('status', 'submitted')->count(),
                'hint' => 'menunggu approval',
            ],
            [
                'label' => 'User aktif',
                'value' => User::query()->where('status', 'active')->count(),
                'hint' => 'administrator, pegawai, customer',
            ],
            [
                'label' => 'Penjualan',
                'value' => Sale::query()->count(),
                'hint' => 'transaksi penjualan tersimpan',
            ],
            [
                'label' => 'Pembelian',
                'value' => Purchase::query()->count(),
                'hint' => 'transaksi pembelian tersimpan',
            ],
        ],
        'recentItems' => Item::query()->with('category')->latest()->limit(5)->get(),
        'recentOrders' => Order::query()->with('user')->latest()->limit(5)->get(),
        'recentSales' => Sale::query()->latest()->limit(5)->get(),
        'recentPurchases' => Purchase::query()->latest()->limit(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:administrator,pegawai'])->group(function () {
    Route::view('/admin/dashboard', 'dashboard')->name('admin.dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
});

Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->middleware(['auth', 'verified', 'role:administrator,pegawai'])
    ->name('orders.status.update');

Route::middleware(['auth', 'verified', 'role:administrator'])->group(function () {
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});

Route::middleware(['auth', 'verified', 'role:administrator,pegawai'])->group(function () {
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('items', ItemController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store']);
    Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store']);
    Route::get('/reports/sales/pdf', [ReportController::class, 'salesPdf'])->name('reports.sales.pdf');
});

require __DIR__.'/auth.php';
