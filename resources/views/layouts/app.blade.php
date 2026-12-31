<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطعم الزيتونة')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-md navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">مطعم الزيتونة</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" @class(['nav-link', 'active fw-bold' => request()->routeIs('home')])>الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('meals.index') }}" @class(['nav-link', 'active fw-bold' => request()->routeIs('meals.*')])>الوجبات</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('hours') }}" @class(['nav-link', 'active fw-bold' => request()->routeIs('hours')])>أوقات الدوام</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" @class(['nav-link', 'active fw-bold' => request()->routeIs('about')])>من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" @class(['nav-link', 'active fw-bold' => request()->routeIs('contact')])>تواصل معنا</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        مطعم الزيتونة &copy; {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
