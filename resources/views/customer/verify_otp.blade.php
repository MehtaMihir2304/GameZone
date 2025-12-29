@extends('layouts.app')

@section('content')

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<!-- Style -->
<style>
    body {
        background: linear-gradient(135deg, #f0f9ff, #d9e8f5);
        font-family: 'Rajdhani', sans-serif;
    }

    .card {
        transition: 0.3s ease-in-out;
    }

    .card:hover {
        transform: scale(1.01);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .btn-success {
        background-color: #198754;
        border: none;
    }

    .btn-success:hover {
        background-color: #157347;
    }

    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
    }

    .input-group-text {
        background-color: #e9ecef;
        border-right: none;
    }

    .input-group .form-control {
        border-left: none;
    }

    .btn-link:hover {
        color: #0d6efd;
        text-decoration: underline;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow rounded-4 border-0 overflow-hidden">

                <!-- Header -->
                <div class="card-header bg-success text-white text-center py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-lock-fill me-2"></i> Verify OTP
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body px-4 py-4">

                    @if(session('error'))
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="bi bi-x-circle-fill me-2"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('customer.verify.otp') }}">
                        @csrf
                        <input type="hidden" name="customer_id" value="{{ $customer->id }}">

                        <!-- OTP Input -->
                        <div class="mb-3">
                            <label for="otp" class="form-label fw-semibold">Enter OTP sent to your email & mobile</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                <input type="text" name="otp" id="otp"
                                       class="form-control @error('otp') is-invalid @enderror"
                                       maxlength="6" placeholder="6-digit OTP" required autofocus>
                            </div>
                            @error('otp')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Verify & Login
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="card-footer bg-light text-center py-3">
                    <small class="text-muted">Didn't receive the OTP?</small>
                    <br>
                    <form action="{{ route('customer.resend.otp', ['id' => $customer->id]) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-decoration-none p-0 m-0">
                            <i class="bi bi-arrow-repeat me-1"></i> Resend OTP
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
