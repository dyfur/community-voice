
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Community Voice</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">

    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="/">
            Community Voice
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center gap-3">

                <a href="/" class="nav-link text-dark">
                    Home
                </a>

                <a href="/issues" class="nav-link text-dark">
                    Issues
                </a>

                <a href="/issues/create" class="btn btn-primary">
                    Report Issue
                </a>

                @guest

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-primary">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-dark">
                        Register
                    </a>

                @endguest

                @auth

                    <span class="text-muted">
                        Hello, {{ auth()->user()->name }}
                    </span>

                    @if(auth()->user()->isAdmin())

                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-warning">
                            Admin Dashboard
                        </a>

                    @endif

                    <form action="/logout" method="POST" class="m-0">
                        @csrf

                        <button type="submit"
                                class="btn btn-outline-danger">
                            Logout
                        </button>
                    </form>

                @endauth

            </div>

        </div>

    </div>

</nav>

<main>
    @yield('content')
</main>

<footer class="site-footer">

    <div class="container">

        <div class="row gy-4">

            <div class="col-md-5">

                <h4 class="fw-bold">Community Voice</h4>

                <p>
                    Giving communities a voice.
                    Together, we can make our neighbourhoods better.
                </p>

            </div>

            <div class="col-md-3">

                <h5>Quick Links</h5>

                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/issues">Reported Issues</a></li>
                    <li><a href="/issues/create">Report an Issue</a></li>
                </ul>

            </div>

            <div class="col-md-4">

                <h5>Community Voice</h5>

                <p>Report problems. Share ideas. Create change.</p>

                <p>Email: support@communityvoice.nl</p>

            </div>

        </div>

        <hr>

        <div class="text-center">

            <p class="mb-0">
                &copy; {{ date('Y') }} Community Voice.
                All rights reserved.
            </p>

        </div>

    </div>

</footer>

<script src="/js/translate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
