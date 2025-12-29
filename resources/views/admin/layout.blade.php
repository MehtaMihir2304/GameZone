<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    {{-- <title>Admin GAMEZONE </title> --}}
    <title>@yield('title', 'GameZone | Admin')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap Select CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css"
        rel="stylesheet">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Google Font Orbitron -->
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Share Tech Mono', monospace;
            background: radial-gradient(circle at center, #0f0c29, #302b63, #000000);
            background-size: cover;
            animation: bgMove 25s ease infinite;
            color: #00ffea;
        }

        @keyframes bgMove {
            0% {
                background-position: 0% 0%;
            }

            50% {
                background-position: 100% 100%;
            }

            100% {
                background-position: 0% 0%;
            }
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(to right, #000428, #004e92);
            border-right: 3px solid #00ffee;
            box-shadow: 0 0 15px #00ffe0;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: #00ffee;
            transition: all 0.3s ease;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(0, 255, 255, 0.1);
            box-shadow: 0 0 10px #00ffe0;
            transform: translateX(5px);
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            background-color: #121212;
        }

        .btn-danger {
            background-color: #ff003c;
            border: none;
            transition: 0.3s;
        }

        .btn-danger:hover {
            background-color: #ff1f5e;
            box-shadow: 0 0 10px #ff1f5e;
        }

        .sidebar video {
            border-radius: 50%;
            border: 2px solid #00ffee;
            box-shadow: 0 0 10px #00ffee;
        }

        .sidebar h6 {
            text-shadow: 0 0 5px #00ffee;
            font-size: 0.95rem;
        }

        .glow-card {
            background-color: #1a1a2e;
            border: 1px solid #00ffee;
            box-shadow: 0 0 15px #00ffee33;
            border-radius: 10px;
            padding: 20px;
            color: #00ffee;
            transition: transform 0.2s;
        }

        .glow-card:hover {
            transform: scale(1.02);
            box-shadow: 0 0 20px #00ffee88;
        }

        .sidebar .nav .nav-item .collapse .nav-link {
            font-size: 0.9rem;
            padding-left: 2rem;
            color: #66ffff;
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3 align-items-center">

        <!-- Video Logo -->
        <div class="mb-3 text-center">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-inline-block">
                <video autoplay loop muted playsinline
                    style="width: 110px; height: 110px; object-fit: cover; border-radius: 10%;">
                    <source src="{{ asset('videos/1.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <h6 class="text-white mt-2 fw-bold">ADMIN GAMEZONE</h6>
            </a>
        </div>

        <!-- Sidebar Links -->
        <ul class="nav nav-pills flex-column w-100">
            {{-- <li><a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard</a></li> --}}

            @include('admin.partials.sidebar-links') <!-- You can keep the sidebar content separately -->
        </ul>

        <!-- Logout -->
        <hr class="w-100">
        <form method="POST" action="{{ route('admin.logout') }}" class="w-100">
            @csrf
            <button class="btn btn-danger w-100" type="submit">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>



    @yield('scripts')
</body>


</html>