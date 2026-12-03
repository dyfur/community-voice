<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IssueController;

Route::get('/', function () {
    return view('home');
});

Route::get('/issues/create', [IssueController::class, 'create']);
Route::post('/issues', [IssueController::class, 'store']);
Route::get('/issues', [IssueController::class, 'index']);