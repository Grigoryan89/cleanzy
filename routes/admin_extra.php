<?php
use App\Http\Controllers\AdminCrmController;
use App\Http\Controllers\AdminDaysController;
use App\Http\Controllers\AdminExtraController;
use App\Http\Controllers\AdminManageController;
use App\Http\Controllers\AdminNotifyController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

// Customer actions
Route::get('/t', [TrackController::class, 'beacon']);
Route::post('/order/{token}/cancel', [CustomerController::class, 'cancel']);
Route::post('/order/{token}/rate', [CustomerController::class, 'rate']);
Route::post('/account/chat', [CustomerController::class, 'chat'])->middleware('throttle:20,1');
Route::post('/account/profile', [ProfileController::class, 'update']);
Route::get('/unsubscribe/{user}', [CronController::class, 'unsubscribe'])->name('unsubscribe')->middleware('signed');
Route::get('/cron/remind/{key}', [CronController::class, 'remind'])->middleware('throttle:10,1');

// Admin
Route::middleware(AdminAuth::class)->prefix('admin')->group(function () {
  Route::get('/notify-test', [AdminNotifyController::class, 'test']);
  Route::controller(AdminExtraController::class)->group(function () {
    Route::get('/images', 'images');
    Route::post('/images', 'saveImage');
    Route::post('/images/{key}/reset', 'resetImage');
    Route::get('/gallery', 'gallery');
    Route::post('/gallery', 'addGallery');
    Route::post('/gallery/{item}/delete', 'deleteGallery');
    Route::get('/reviews', 'reviews');
    Route::post('/reviews', 'addReview');
    Route::post('/reviews/{review}/delete', 'deleteReview');
    Route::get('/team', 'team');
    Route::post('/team', 'addMember');
    Route::post('/team/{worker}/public', 'togglePublic');
    Route::post('/team/{worker}/photo', 'setPhoto');
    Route::get('/visitors', 'visitors');
  });
  Route::controller(AdminDaysController::class)->group(function () {
    Route::get('/days', 'index');
    Route::post('/days', 'save');
    Route::post('/days/{rule}/delete', 'delete');
  });
  Route::controller(AdminManageController::class)->group(function () {
    Route::post('/o/{order}', 'update');
    Route::post('/o/{order}/delete', 'delete');
    Route::get('/customers', 'customers');
    Route::get('/customers/{user}', 'customer');
    Route::post('/customers/{user}/block', 'block');
    Route::post('/customers/{user}/reply', 'reply');
    Route::get('/ratings', 'ratings');
    Route::post('/ratings/{rating}/publish', 'publishRating');
  });
  Route::post('/customers/{user}/delete', [AdminUserController::class, 'delete']);
  Route::controller(AdminCrmController::class)->group(function () {
    Route::get('/new-order', 'newOrder');
    Route::post('/new-order', 'storeOrder');
    Route::get('/table', 'table');
    Route::get('/export.csv', 'export');
    Route::get('/crm', 'crm');
    Route::post('/crm/delete-imported', 'deleteImported');   // must stay above /crm/{contact}
    Route::post('/crm/{contact}', 'updateContact');
    Route::post('/crm/{contact}/delete', 'deleteContact');
    Route::get('/crm-import', 'importForm');
    Route::post('/crm-import', 'importUpload');
    Route::post('/crm-import/run', 'importRun');
    Route::get('/reminders', 'reminders');
    Route::post('/reminders/mark', 'markReminded');
    Route::post('/reminders/email-now', 'emailNow');
  });
});
