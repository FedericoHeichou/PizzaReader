<?php

use App\Http\Controllers\Reader\ReaderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::name('reader.')->group(function () {
    Route::middleware('reader.guest-cache')->group(function () {
        Route::get('/comics/', [ReaderController::class, 'comics'])->name('comics');
        Route::get('/recommended/', [ReaderController::class, 'recommended'])->name('recommended');
        Route::get('/comics/{comic}', [ReaderController::class, 'comic'])->name('comic');
        Route::get('/info/', [ReaderController::class, 'info'])->name('info');
        // if you cache this you will increment the views using the "vote" route, but it won't work with the current Tachiyomi extension
        Route::get('/read/{comic}/{language}/{ch?}', [ReaderController::class, 'chapter'])->name('read')->where('ch', '.*');
    });

    Route::get('/download/{comic}/{language}/{ch?}', [ReaderController::class, 'download'])->name('download')->where('ch', '.*');
    Route::get('/pdf/{comic}/{language}/{ch?}', [ReaderController::class, 'pdf'])->name('pdf')->where('ch', '.*');
    Route::get('/vote/{chapter_id}', [ReaderController::class, 'get_vote'])->name('get_vote')->where('ch', '.*');
    Route::post('/vote/{comic}/{language}/{ch?}', [ReaderController::class, 'vote'])->name('vote')->where('ch', '.*');
    // TODO how to purge these?
    Route::get('/search/{search}', [ReaderController::class, 'search'])->name('search');
    Route::get('/targets/{target}', [ReaderController::class, 'targets'])->name('targets');
    Route::get('/genres/{genre}', [ReaderController::class, 'genres'])->name('genres');
});
