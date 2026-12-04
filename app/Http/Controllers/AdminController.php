<?php
namespace App\Http\Controllers;

use App\Models\Issue;

class AdminController extends Controller
{
    public function index()
    {
        $reportedIssues = Issue::count();

        $resolvedIssues = Issue::where(
            'status',
            'Completed'
        )->count();

        $pendingIssues = Issue::where(
            'status',
            'Submitted'
        )->count();

        $totalVotes = Issue::sum('votes');

        $issues = Issue::latest()->get();

        return view('admin.dashboard', compact(
            'reportedIssues',
            'resolvedIssues',
            'pendingIssues',
            'totalVotes',
            'issues'
        ));
    }
}
