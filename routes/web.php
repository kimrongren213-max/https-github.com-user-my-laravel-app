<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

// Controllers
use App\Http\Controllers\POSController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientAuthController;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [PostController::class, 'home'])->name('home');
Route::redirect('/home', '/');

Route::get('/shop', [PostController::class, 'index'])->name('user.products');
Route::get('/shop/promotions', [PostController::class, 'promotions'])->name('user.promotions');

// Route សម្រាប់តេស្ត Telegram Bot
Route::get('/test-bot', function () {
    $token = env('TELEGRAM_BOT_TOKEN');
    $chatId = env('TELEGRAM_CHAT_ID');

    $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
        'chat_id' => $chatId,
        'text' => "🌸 សួស្តី! នេះគឺជាការតេស្តចេញពី Khmer Beauty Store។ ✅",
        'parse_mode' => 'Markdown'
    ]);

    return $response->json();
});

/*
|--------------------------------------------------------------------------
| 2. GUEST ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [ClientAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [ClientAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [ClientAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [ClientAuthController::class, 'register'])->name('register.submit');

    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

/*
|--------------------------------------------------------------------------
| 3. USER ROUTES (Logged In Clients)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');

    // Cart System
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{id}', [CartController::class, 'addToCart'])->name('add');
        Route::patch('/update', [CartController::class, 'update'])->name('update');
        Route::delete('/remove', [CartController::class, 'remove'])->name('remove');
    });
    
    // ✅ ជួសជុល៖ ប្តូរ URL /checkout សម្រាប់ POST ទៅជា /place-order ឱ្យដាច់ដោយឡែក
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [CartController::class, 'placeOrder'])->name('cart.placeOrder');
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
// ⚠️ ចំណាំ៖ ប្រាកដថាអ្នកបានបង្កើត Middleware ឈ្មោះ 'admin' រួចហើយ
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/store', [POSController::class, 'store'])->name('pos.store');

    Route::resource('products', ProductController::class);
    Route::resource('promotions', PromotionController::class);
    Route::resource('members', MemberController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('orders', OrderController::class);
    
    Route::patch('/orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('admin.orders.confirmPayment');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('positions', PositionController::class);

    Route::get('/upload', [PostController::class, 'create'])->name('admin.upload');
    Route::post('/upload', [PostController::class, 'store'])->name('admin.store');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/members', [ReportController::class, 'membersReport'])->name('members'); 
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
        Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ReportController::class, 'exportPDF'])->name('export.pdf');
    });
});