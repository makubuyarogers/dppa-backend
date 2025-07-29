<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConsentFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

 Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('users.index');
    Route::post('/', [UserController::class, 'store'])->name('users.store');
    Route::get('{id}', [UserController::class, 'show'])->name('users.show');
    Route::put('{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});
});

Route::post('/chat', [ChatController::class, 'chat']);
Route::get('/display', [ChatController::class, 'create'])->name('chat.create');
Route::resource('consent-forms', ConsentFormController::class);
Route::get('consent-forms/{consentFormId}/download', [ConsentFormController::class, 'download'])->name('consent-forms.download');