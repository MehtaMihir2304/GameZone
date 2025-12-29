@extends('layouts.app')

@section('content')

<!-- Font (optional) -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #f9fafe, #e3f2fd);
        font-family: 'Rajdhani', sans-serif;
    }

    .card {
        transition: 0.3s ease-in-out;
    }

    .card:hover {
        transform: scale(1.01);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.25);
    }

    .text-center a {
        color: #0d6efd;
    }

    .text-center a:hover {
        text-decoration: underline;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow rounded-4 border-0">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4><i class="bi bi-shield-lock-fill me-2"></i> Login with OTP</h4>
                </div>

                <div class="card-body p-4">

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('customer.send.otp') }}">
                        @csrf

                        <!-- Email or Mobile -->
                        <div class="mb-3">
                            <label for="identifier" class="form-label fw-semibold">Email or Mobile Number</label>
                            <input type="text" id="identifier" name="identifier" class="form-control"
                                   placeholder="Enter registered email or mobile" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send-check-fill me-1"></i> Send OTP
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('customer.login') }}">
                            <i class="bi bi-arrow-left-circle me-1"></i> Back to Login
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
