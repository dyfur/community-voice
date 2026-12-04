
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">Admin Dashboard</h1>

    <p class="text-muted">
        Welcome to the Community Voice administration panel.
    </p>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h6>Reported Issues</h6>
                <h2>{{ $reportedIssues }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h6>Resolved Issues</h6>
                <h2>{{ $resolvedIssues }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h6>Pending Issues</h6>
                <h2>{{ $pendingIssues }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h6>Community Votes</h6>
                <h2>{{ $totalVotes }}</h2>
            </div>
        </div>

    </div>

    <h3 class="mt-5 mb-3">Manage Issues</h3>

    <div class="table-responsive">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Votes</th>
                </tr>
            </thead>

            <tbody>
                @forelse($issues as $issue)
                    <tr>
                        <td>{{ $issue->title }}</td>
                        <td>{{ $issue->category }}</td>
                        <td>{{ $issue->status }}</td>
                        <td>{{ $issue->votes }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No issues found.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection
