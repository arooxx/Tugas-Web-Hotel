<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roxxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark py-3 fixed-top">
        <div class="container">
            
            <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">
                ROXXURY<span class="text-maroon">.</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('rooms') }}">Kamar</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">History</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-outline-light btn-sm" href="{{ route('admin.login') }}">Admin</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <div class="container my-5 main-wrapper">
        @yield('content')
    </div>

    <footer class="text-center py-4 text-secondary mt-5 border-top border-secondary glass" style="border-radius: 0;">
        <small>&copy; 2026 Roxxury Hotel. Luxury Redefined.</small>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>