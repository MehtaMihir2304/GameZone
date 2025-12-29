@extends('layouts.app')

@section('title', 'GameZone Login')

<!-- Orbitron font -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Orbitron', sans-serif;
        background: #f5f6fa;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-container {
        display: flex;
        max-width: 1100px;
        width: 500%;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        height: 600px;
    }

    .video-section {
        width: 50%;
        height: 100%;
        background: #000;
        position: relative;
    }

    .video-section video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.9) contrast(1.1);
    }

    .form-section {
        width: 50%;
        padding: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        width: 100%;
        max-width: 360px;
    }

    .login-card h4 {
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
        color: #302b63;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }

    .input-group-text {
        background-color: #f1f1f1;
        color: #302b63;
        border: none;
    }

    .form-control {
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .form-control:focus {
        border-color: #302b63;
        box-shadow: 0 0 5px #302b63;
    }

    .btn-primary {
        background: #302b63;
        border: none;
        border-radius: 25px;
        font-weight: bold;
    }

    .btn-primary:hover {
        background: #1e1a3d;
    }

    .btn-outline-primary {
        border-color: #302b63;
        color: #302b63;
        border-radius: 25px;
        font-weight: bold;
    }

    .btn-outline-primary:hover {
        background-color: #302b63;
        color: #fff;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .social-icons a {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        border-radius: 50%;
        background: #f1f1f1;
        color: #302b63;
        transition: 0.3s;
        text-decoration: none;
    }

    .social-icons a:hover {
        transform: scale(1.1);
    }

    .social-icons .google { color: #db4437; }
    .social-icons .facebook { color: #3b5998; }
    .social-icons .instagram { color: #e1306c; }

    .card-footer a {
        color: #302b63;
        font-weight: bold;
        text-decoration: none;
    }

    .card-footer a:hover {
        color: #ff00cc;
    }

    .text-muted {
        font-size: 14px;
        text-align: center;
        margin-bottom: 10px;
    }

    @media (max-width: 768px) {
        .login-container {
            flex-direction: column;
            height: auto;
        }

        .video-section, .form-section {
            width: 100%;
            height: auto;
        }

        .video-section {
            height: 200px;
        }
    }
</style>

@section('content')
<div class="login-container">
    <!-- Video Section -->
    <div class="video-section">
        <video src="{{ asset('videos/1.mp4') }}" autoplay muted loop playsinline></video>
    </div>

    <!-- Form Section -->
    <div class="form-section">
        <div class="login-card">
            <h4><i class="bi bi-controller me-2"></i>Welcome to GameZone</h4>

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('customer.login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="Enter your email" required>
                    </div>
                    @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Enter your password" required>
                    </div>
                    @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <input type="hidden" name="fcm_token" id="fcm_token">

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </div>
            </form>

            <div class="text-muted">or sign in with</div>

            <div class="social-icons">
                <a href="{{ route('google.login') }}" class="google"><i class="bi bi-google"></i></a>
                <a href="{{ url('/customer/login/facebook') }}" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="{{ url('/customer/login/instagram') }}" class="instagram"><i class="bi bi-instagram"></i></a>
            </div>

            <div class="d-grid mb-3">
                <a href="{{ route('customer.otp.login.form') }}" class="btn btn-outline-primary">
                    <i class="bi bi-shield-lock-fill me-1"></i> Login with OTP
                </a>
            </div>

            <div class="text-center mt-4 card-footer">
                <small>Don't have an account?</small><br>
                <a href="{{ route('customer.register') }}">
                    <i class="bi bi-person-plus-fill me-1"></i> Register here
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Firebase Scripts -->
<script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js"></script>
<script>
    const firebaseConfig = {
        apiKey: "AIzaSyBVYQoXy4Os4Nd0onItAjB2VS--hzrqT-U",
        authDomain: "test1-5b3a5.firebaseapp.com",
        projectId: "test1-5b3a5",
        storageBucket: "test1-5b3a5.appspot.com",
        messagingSenderId: "683329976475",
        appId: "1:683329976475:web:dfa64b970c96563e4fae3e"
    };

    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    function requestFCMToken() {
        messaging.getToken({
            vapidKey: "BBLUU0ck2carDbJdc_ZZcCzNDJe7hE_P5E_G54w4IbjTBNgw7rrWByt8Skc0CH6inJu-4H9d8mZLtrLb6uM5Esg"
        }).then((token) => {
            if (token) {
                document.getElementById('fcm_token').value = token;
            }
        }).catch((error) => {
            console.error("❌ FCM token error:", error);
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                requestFCMToken();
            }
        });
    });
</script>
@endsection
