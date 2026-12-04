<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IssueController;
use App\Models\Issue;

Route::get('/', function () {

    $reportedIssues = Issue::count();

    $resolvedIssues = Issue::where(
        'status',
        'Completed'
    )->count();

    $supporters = Issue::sum('votes');

    return view('home', compact(
        'reportedIssues',
        'resolvedIssues',
        'supporters'
    ));
});

Route::get('/issues/create', [IssueController::class, 'create']);
Route::post('/issues', [IssueController::class, 'store']);
Route::get('/issues', [IssueController::class, 'index']);
Route::post('/issues/{issue}/support', [IssueController::class, 'support']);
Route::get('/issues/{issue}/edit', [IssueController::class, 'edit']);
Route::put('/issues/{issue}', [IssueController::class, 'update']);
Route::delete('/issues/{issue}', [IssueController::class, 'destroy']);