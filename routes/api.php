<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConcentFormController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DppaceQuestionnaireController;
use App\Http\Controllers\PatientDataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConsentFormController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth:sanctum']], function() {
    
Route::prefix('patient-data')->group(function () {
    Route::post('/', [PatientDataController::class, 'store']);
    Route::get('/', [PatientDataController::class, 'index']);
    Route::get('{id}', [PatientDataController::class, 'show']);
});

Route::resource('consent-forms', ConsentFormController::class);

Route::post('/dppace-questionnaire', [DppaceQuestionnaireController::class, 'store']);
Route::get('/dppace-questionnaires', [DppaceQuestionnaireController::class, 'index']);

Route::post('/chat', [ChatController::class, 'chat']);

Route::get('/download-consent', [HomeController::class, 'downloadConsentForm'])->name('download.consent');
Route::get('/download-app/{platform}', [HomeController::class, 'downloadApp'])->name('download.app');

Route::prefix('roles')->group(function () {
    Route::get('/', [RoleController::class, 'index']);
    Route::post('/', [RoleController::class, 'store']);
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('{id}', [UserController::class, 'show']);
    Route::put('{id}', [UserController::class, 'update']);
    Route::delete('{id}', [UserController::class, 'destroy']);
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

Route::prefix('consent-forms')->group(function () {
    Route::post('/', [ConcentFormController::class, 'store']);
    Route::get('/', [ConcentFormController::class, 'index']);
    Route::get('{id}', [ConcentFormController::class, 'show']);
});

Route::get('/questionnaire', [QuizController::class, 'questionnaire']);
Route::post('/questionnaire/submit', [QuizController::class, 'submit']);

});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
