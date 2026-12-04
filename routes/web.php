
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Models\Issue;

// Homepage
Route::get('/', function () {

    $reportedIssues = Issue::count();

    $resolvedIssues = Issue::where('status', 'Completed')->count();

    $supporters = Issue::sum('votes');

    return view('home', compact(
        'reportedIssues',
        'resolvedIssues',
        'supporters'
    ));
});

// Guest authentication routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin routes
    Route::middleware('auth','admin')->group(function () {

        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.dashboard');

    });

});

// Public issue routes
Route::get('/issues', [IssueController::class, 'index']);

Route::get('/issues/create', [IssueController::class, 'create']);

Route::post('/issues', [IssueController::class, 'store']);

Route::post('/issues/{issue}/support', [IssueController::class, 'support']);

