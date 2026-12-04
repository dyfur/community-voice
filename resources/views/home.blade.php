@extends('layouts.app')

@section('content')
<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="badge bg-light text-primary px-3 py-2 mb-3">
                    Citizen Engagement Platform
                </span>

                <h1 class="hero-title">
                    Your Voice
                    <br>
                    Shapes Your City
                </h1>

                <p class="hero-text">
                    Report local issues, support community ideas, and help your municipality prioritize what matters most.
                </p>

                <div class="mt-4">

                    <a href="/issues/create" class="btn btn-light btn-lg me-3">
                        Report Issue
                    </a>

                    <a href="/issues" class="btn btn-outline-light btn-lg">
                        Explore Issues
                    </a>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="hero-card">

                    <h3 class="mb-4">
                        Community Dashboard
                    </h3>

                    <div class="dashboard-item">
                        🚦 Traffic Safety
                    </div>

                    <div class="dashboard-item">
                        💡 Broken Streetlights
                    </div>

                    <div class="dashboard-item">
                        🌳 Public Parks
                    </div>

                    <div class="dashboard-item">
                        🏘️ Neighborhood Improvements
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="stats-section">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="stat-card">

                    <h2>{{ $resolvedIssues }}</h2>

                    <p>Reported Issues</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="stat-card">

                    <h2>{{ $resolvedIssues }}</h2>

                    <p>Resolved Issues</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="stat-card">

                    <h2>{{ $supporters }}</h2>

                    <p>Citizen Support Votes</p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container text-center">

        <h2 class="fw-bold mb-5">
            How It Works
        </h2>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="step-card">

                    <h3>1</h3>

                    <h5>Report</h5>

                    <p>
                        Citizens upload local issues with photos and descriptions.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="step-card">

                    <h3>2</h3>

                    <h5>Vote</h5>

                    <p>
                        Community members support the issues they find important.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="step-card">

                    <h3>3</h3>

                    <h5>Improve</h5>

                    <p>
                        Municipalities review and act on the highest priority issues.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<script src="{{ asset('js/translate.js') }}"></script>

@endsection