<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AIWebsiteController;
use App\Http\Controllers\PublishingController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/websites/create', [WebsiteController::class, 'create']);

Route::post('/websites', [WebsiteController::class, 'store'])
    ->name('websites.store');

Route::post('/businesses/{business}/generate', [AIWebsiteController::class, 'generate'])
    ->name('websites.generate');
Route::get('/businesses/{business}/builder', function (\App\Models\Business $business) {
    $business->load('files');
    return view('websites.builder', compact('business'));
})->name('websites.builder');

Route::get('/businesses/{business}/preview', [AIWebsiteController::class, 'preview'])->name('websites.preview');

use App\Http\Controllers\WebsiteEditorController;

Route::get('/businesses/{business}/edit', [WebsiteEditorController::class, 'edit'])
    ->name('websites.edit');

Route::put('/businesses/{business}/edit', [WebsiteEditorController::class, 'update'])
    ->name('websites.update');

Route::post('/businesses/{business}/regenerate/{section}', [WebsiteEditorController::class, 'regenerate'])
    ->name('websites.regenerate');

Route::post('/businesses/{business}/publish', [PublishingController::class, 'publish'])
    ->name('websites.publish');

Route::post('/businesses/{business}/unpublish', [PublishingController::class, 'unpublish'])
    ->name('websites.unpublish');

Route::get('/site/{slug}', [PublishingController::class, 'show'])
    ->name('websites.public');