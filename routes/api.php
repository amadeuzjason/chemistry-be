<?php 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassListController;
use App\Http\Controllers\CashClassController;
use App\Http\Controllers\CashClassDetailController;
use App\Http\Controllers\CashClassReportController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware([CheckRole::class . ':admin'])->group(function () {

        // Users
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::post('/users/update/{user}', [UserController::class, 'update']);
        Route::post('/users/destroy/{user}', [UserController::class, 'destroy']);

        // Class List
        Route::get('/class-lists', [ClassListController::class, 'index']);
        Route::post('/class-lists', [ClassListController::class, 'store']);
        Route::get('/class-lists/{classList}', [ClassListController::class, 'show']);
        Route::post('/class-lists/update/{classList}', [ClassListController::class, 'update']);
        Route::post('/class-lists/destroy/{classList}', [ClassListController::class, 'destroy']);

        // Cash Classes
        Route::get('/cash-classes', [CashClassController::class, 'index']);
        Route::post('/cash-classes', [CashClassController::class, 'store']);
        Route::get('/cash-classes/{cashClass}', [CashClassController::class, 'show']);
        Route::post('/cash-classes/update/{cashClass}', [CashClassController::class, 'update']);
        Route::post('/cash-classes/destroy/{cashClass}', [CashClassController::class, 'destroy']);

        // Cash Class Details
        Route::get('/cash-class-details', [CashClassDetailController::class, 'index']);
        Route::post('/cash-class-details', [CashClassDetailController::class, 'store']);
        Route::get('/cash-class-details/{cashClassDetail}', [CashClassDetailController::class, 'show']);
        Route::post('/cash-class-details/update/{cashClassDetail}', [CashClassDetailController::class, 'update']);
        Route::post('/cash-class-details/destroy/{cashClassDetail}', [CashClassDetailController::class, 'destroy']);

        // Cash Class Reports
        Route::get('/cash-class-reports', [CashClassReportController::class, 'index']);
        Route::post('/cash-class-reports/generate', [CashClassReportController::class, 'generateReport']);
    });

    Route::middleware([CheckRole::class . ':treasurer'])->group(function () {

        // Cash Classes
        Route::get('/cash-classes', [CashClassController::class, 'index']);
        Route::post('/cash-classes', [CashClassController::class, 'store']);
        Route::get('/cash-classes/{cashClass}', [CashClassController::class, 'show']);
        Route::post('/cash-classes/update/{cashClass}', [CashClassController::class, 'update']);
        Route::post('/cash-classes/destroy/{cashClass}', [CashClassController::class, 'destroy']);

        // Cash Class Details
        Route::get('/cash-class-details', [CashClassDetailController::class, 'index']);
        Route::post('/cash-class-details', [CashClassDetailController::class, 'store']);
        Route::get('/cash-class-details/{cashClassDetail}', [CashClassDetailController::class, 'show']);
        Route::post('/cash-class-details/update/{cashClassDetail}', [CashClassDetailController::class, 'update']);
        Route::post('/cash-class-details/destroy/{cashClassDetail}', [CashClassDetailController::class, 'destroy']);

        // Cash Class Reports
        Route::get('/cash-class-reports', [CashClassReportController::class, 'index']);
        Route::post('/cash-class-reports/generate', [CashClassReportController::class, 'generateReport']);
    });

    Route::middleware([CheckRole::class . ':member'])->group(function () {

        // Cash Class Details
        Route::get('/cash-class-details', [CashClassDetailController::class, 'index']);
    });
});
