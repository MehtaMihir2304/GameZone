@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-size: 400% 400%;
        animation: gradientMove 15s ease infinite;
        font-family: 'Orbitron', sans-serif;
        color: #fff;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        background-color: rgba(0, 0, 0, 0.85);
        border: 1px solid #00ffe0;
        box-shadow: 0 0 20px #00ffe0;
        color: #fff;
        transition: transform 0.3s;
    }

    .card:hover {
        transform: scale(1.02);
        box-shadow: 0 0 30px #00ffe0;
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

    .btn-success {
        background-color: #00ffe0;
        border: none;
        color: #000;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background-color: #00c9a7;
        color: #000;
    }

    h3 {
        color: #00ffe0;
        font-weight: bold;
        font-size: 1.8rem;
    }

    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card shadow-lg p-4 rounded" style="width: 100%; max-width: 500px;">
        <h3 class="text-center mb-4">📝 Admin Register</h3>
        <form method="POST" action="{{ route('admin.register.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">👤 Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Mihir Mehta" required>
            </div>

            <div class="mb-3">
                <label for="mobile" class="form-label">📱 Mobile</label>
                <input type="text" name="mobile" id="mobile" class="form-control" placeholder="1234567890" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">📧 Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="admin@example.com" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">🔒 Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">🔁 Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Register</button>
        </form>
    </div>
</div>
@endsection
