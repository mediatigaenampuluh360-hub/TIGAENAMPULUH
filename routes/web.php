<?php

use App\Http\Controllers\AdminEditorUploadController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\VideoController;
use App\Http\Middleware\TrackPublicVisit;
use Illuminate\Support\Facades\Route;

Route::middleware([TrackPublicVisit::class])->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/video', [VideoController::class, 'index'])->name('video.index');
    Route::get('/keredaksian', [EditorialController::class, 'index'])->name('editorial.index');
    Route::get('/post/{slug}', [PostController::class, 'show'])->where('slug', '.*');
    Route::get('/category/{slug}', [PostController::class, 'category']);
});

Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe.store');
Route::post('/track-click', [TrackingController::class, 'trackClick'])->name('track.click');
Route::post('/admin/editor-upload', [AdminEditorUploadController::class, 'upload'])
    ->middleware('auth')
    ->name('admin.editor.upload');
