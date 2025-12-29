@extends('layouts.app')

@section('title', 'GameZone Register')

<!-- Orbitron Font -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Orbitron', sans-serif;
        background: #f5f6fa;
        min-height: 120vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .register-container {
        display: flex;
        max-width: 1150px;
        width: 100%;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .video-section {
        width: 70%;
        height: 70%;
        background: #000;
        position: relative;
    }

    .video-section video {
        width: 100%;
        height: %;
        object-fit: cover;
        filter: brightness(0.9) contrast(1.1);
    }

    .form-section {
        width: 50%;
        padding: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
    }

    .register-card {
        width: 100%;
        max-width: 360px;
    }

    .register-card h4 {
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

    .btn-success {
        background: #302b63;
        border: none;
        border-radius: 25px;
        font-weight: bold;
    }

    .btn-success:hover {
        background: #1e1a3d;
    }

    .alert-danger {
        background-color: rgba(255, 0, 0, 0.1);
        border: 1px solid #ff0044;
        color: #ff0044;
        font-size: 0.875rem;
    }

    .captcha span {
        border: 1px solid #302b63;
        padding: 4px 12px;
        border-radius: 5px;
        background-color: #f1f1f1;
    }

    .card-footer {
        text-align: center;
        margin-top: 20px;
    }

    .card-footer a {
        color: #302b63;
        font-weight: bold;
        text-decoration: none;
    }

    .card-footer a:hover {
        color: #ff00cc;
    }

    @media (max-width: 768px) {
        .register-container {
            flex-direction: column;
        }

        .video-section,
        .form-section {
            width: 100%;
        }

        .video-section {
            height: 200px;
        }

        .video-section video {
            width: 100%;
            height: 100%;
        }
    }
</style>

@section('content')
<div class="register-container">
    <!-- Video Section -->
    <div class="video-section">
        <video src="{{ asset('videos/1.mp4') }}" autoplay muted loop playsinline></video>
    </div>

    <!-- Form Section -->
    <div class="form-section">
        <div class="register-card">
            <h4><i class="bi bi-person-plus-fill me-2"></i>Register to GameZone</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li><i class="bi bi-x-circle-fill text-danger me-1"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('customer.register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" required placeholder="Enter your name">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                        <input type="text" class="form-control" name="mobile" value="{{ old('mobile') }}" required placeholder="Enter mobile number">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required placeholder="Enter email address">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" name="password" required placeholder="Create password">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" name="password_confirmation" required placeholder="Confirm password">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Captcha Code</label>
                    <div class="d-flex align-items-center gap-3 captcha">
                        <span>{!! captcha_img('flat') !!}</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="reloadCaptcha">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                    <input type="text" class="form-control mt-2" name="captcha" placeholder="Enter the code above" required>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-person-plus-fill me-1"></i> Register Now
                    </button>
                </div>
            </form>

            <div class="card-footer mt-4">
                <small>Already have an account?</small><br>
                <a href="{{ route('customer.login') }}">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login here
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('reloadCaptcha').addEventListener('click', function () {
        fetch("{{ route('reload.captcha') }}")
            .then(response => response.json())
            .then(data => {
                document.querySelector('.captcha span').innerHTML = data.captcha;
            });
    });
</script>
@endsection
