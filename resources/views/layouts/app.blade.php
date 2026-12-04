<!DOCTYPE html>
<html>
<head>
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

        <div class="d-flex gap-3 align-items-center">

            <a href="/" class="text-decoration-none text-dark">
                Home
            </a>

            <a href="/issues" class="text-decoration-none text-dark">
                Issues
            </a>

            <a href="/issues/create" class="btn btn-primary">
                Report Issue
            </a>

        </div>

    </div>
</nav>

@yield('content')

<script src="/js/preview.js"></script>

</body>
</html>