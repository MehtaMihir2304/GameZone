@extends('layouts.app')

@section('content')

    <!-- Orbitron Font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            font-family: 'Orbitron', sans-serif;
            color: #fff;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .card {
            background-color: rgba(0, 0, 0, 0.75);
            border: 1px solid #00ffe0;
            box-shadow: 0 0 20px #00ffe0;
        }

        .form-label {
            color: #00ffe0;
        }

        .form-control {
            background-color: #111;
            border: 1px solid #00ffe0;
            color: #fff;
        }

        .form-control::placeholder {
            color: #888;
        }

        .btn-primary {
            background-color: #00ffe0;
            border: none;
            color: #000;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #00c9a7;
            color: #000;
        }

        h3 {
            color: #00ffe0;
            font-weight: bold;
            font-size: 1.8rem;
        }
    </style>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg p-4 rounded-4" style="width: 100%; max-width: 400px;">

            <!-- GameZone Video Logo Header -->
            <div class="card-header text-center bg-transparent border-0 py-2">
                <video src="{{ asset('videos/1.mp4') }}" autoplay muted loop playsinline
                    style="max-width: 150px; border-radius: 10px; box-shadow: 0 0 15px #00ffe0;">
                </video>
            </div>

            <!-- Admin Login Title -->
            <h3 class="text-center my-3" style="color: #00ffe0; text-shadow: 0 0 8px #00ffe0;">
                🎮 Admin Login
            </h3>

            @if(session('success'))
                <div class="alert alert-success text-dark">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">📧 Email Address</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="admin@example.com"
                        required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">🔑 Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="••••••••"
                        required>
                </div>
                <button type="submit" class="btn btn-primary w-100">LOGIN</button>
            </form>
        </div>
    </div>

    <!-- 🎥 Admin Login Video Modal -->
    <div class="modal fade" id="adminVideoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-white border-0">
                <div class="modal-body p-0">
                    <video class="w-100" autoplay muted controls playsinline>
                        <source src="{{ asset('videos/admin-login.mp4') }}" type="video/mp4">
                        Your browser does not support video.
                    </video>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // 🎉 Desktop Notification
            if ("Notification" in window) {
                if (Notification.permission === "default") {
                    Notification.requestPermission().then(permission => {
                        if (permission === "granted") {
                            triggerDesktopNotification();
                        }
                    });
                } else if (Notification.permission === "granted") {
                    triggerDesktopNotification();
                }
            }

            function triggerDesktopNotification() {
                try {
                    new Notification("🕹️ Admin Login Page", {
                        body: "Welcome back, Admin! Ready to manage GameZone?",
                        icon: "{{ asset('images/logo.png') }}",
                        vibrate: [200, 100, 200]
                    });
                } catch (error) {
                    console.warn("Notification error:", error);
                }
            }

            // 🎥 Show admin login video
            const videoModal = new bootstrap.Modal(document.getElementById('adminVideoModal'));
            videoModal.show();
        });
    </script>

@endsection