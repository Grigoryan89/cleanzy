<?php
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\TrackVisit;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/slots', [OrderController::class, 'slots']);
Route::post('/order', [OrderController::class, 'store'])->middleware('throttle:6,1');
Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:10,1');
Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:5,1');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');
Route::post('/logout', [AccountController::class, 'logout']);
Route::get('/account/repeat/{order}', [AccountController::class, 'repeat']);
Route::get('/status/{token}', [OrderController::class, 'status']);

// Login route-ներ (առանց auth middleware-ի)
Route::get('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'loginForm']);
Route::post('/admin/login', [\App\Http\Controllers\AdminLoginController::class, 'login'])->middleware('throttle:6,1');
Route::post('/admin/logout', [\App\Http\Controllers\AdminLoginController::class, 'logout']);

Route::middleware(AdminAuth::class)->prefix('admin')->controller(AdminController::class)->group(function () {
  Route::get('/', 'index');
  Route::post('/orders/{order}', 'update');
  Route::get('/prices', 'prices');
  Route::post('/prices', 'savePrices');
  Route::get('/stats', 'stats');
  Route::get('/messages', 'messages');
  Route::get('/workers', 'workers');
  Route::post('/workers', 'addWorker');
  Route::post('/workers/{worker}/toggle', 'toggleWorker');
});

// Armenian lives at "/", Russian at "/ru", English at "/en" (separate URLs so Google indexes each language).
foreach (config('site.locales') as $loc => $prefix) {
  Route::prefix($prefix)->middleware(TrackVisit::class)->group(function () use ($loc) {
    Route::get('/', [PageController::class, 'home'])->defaults('loc', $loc);
    Route::get('/services/{slug}', [PageController::class, 'service'])->defaults('loc', $loc);
    Route::get('/order', [PageController::class, 'order'])->defaults('loc', $loc);
    Route::get('/about', [PageController::class, 'about'])->defaults('loc', $loc);
    Route::get('/contact', [PageController::class, 'contact'])->defaults('loc', $loc);
    Route::get('/login', [AccountController::class, 'loginForm'])->defaults('loc', $loc);
    Route::get('/register', [AccountController::class, 'registerForm'])->defaults('loc', $loc);
    Route::get('/account', [AccountController::class, 'index'])->defaults('loc', $loc);
  });
}
require __DIR__ . '/admin_extra.php';
