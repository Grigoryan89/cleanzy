<?php
use App\Http\Controllers\AdminDaysController;
use App\Http\Controllers\AdminExtraController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/t', [TrackController::class, 'beacon']);
Route::middleware(AdminAuth::class)->prefix('admin')->controller(AdminExtraController::class)->group(function () {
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
Route::middleware(AdminAuth::class)->prefix('admin')->controller(AdminDaysController::class)->group(function () {
  Route::get('/days', 'index');
  Route::post('/days', 'save');
  Route::post('/days/{rule}/delete', 'delete');
});
