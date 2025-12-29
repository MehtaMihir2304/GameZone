@extends('customer.layout')

@section('content')

<!-- Orbitron Font for Gaming UI -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        animation: gradientShift 20s ease infinite;
        background-size: 400% 400%;
        font-family: 'Orbitron', sans-serif;
        color: #ffffff;
        perspective: 1000px;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .greeting-card {
        background: rgba(0, 0, 0, 0.7);
        border: 3px solid #00ffe0;
        border-radius: 20px;
        padding: 40px;
        box-shadow:
            0 8px 16px rgba(0, 255, 224, 0.3),
            0 0 30px #00ffe0,
            inset 0 0 10px rgba(0, 255, 224, 0.2);
        text-align: center;
        transform: rotateX(5deg) rotateY(-5deg);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        will-change: transform;
    }

    .greeting-card:hover {
        transform: rotateX(0deg) rotateY(0deg) scale(1.02);
        box-shadow:
            0 12px 24px rgba(0, 255, 224, 0.4),
            0 0 40px #00ffe0,
            inset 0 0 15px rgba(0, 255, 224, 0.3);
    }

    .greeting-card h4 {
        font-size: 28px;
        color: #00ffe0;
        text-shadow: 0 0 10px #00ffe0;
    }

    .greeting-card i {
        font-size: 40px;
        color: #ff00ff;
        text-shadow: 0 0 10px #ff00ff;
    }

    .game-button {
        display: inline-block;
        margin-top: 30px;
        padding: 16px 34px;
        font-size: 18px;
        font-weight: bold;
        color: #fff;
        background: linear-gradient(to right, #ff00cc, #3333ff);
        border: none;
        border-radius: 60px;
        text-decoration: none;
        transition: 0.4s ease-in-out;
        box-shadow:
            0 6px 10px rgba(255, 0, 204, 0.5),
            0 0 25px #3333ff;
        transform: translateZ(20px);
    }

    .game-button:hover {
        transform: scale(1.1) translateZ(40px);
        box-shadow:
            0 10px 20px rgba(255, 0, 204, 0.7),
            0 0 40px #3333ff;
    }

    .alert-warning {
        background: rgba(255, 165, 0, 0.15);
        border: 2px dashed #ffcc00;
        color: #fff;
        font-weight: bold;
        box-shadow: 0 0 10px #ffcc00;
        border-radius: 12px;
    }

    .alert-link {
        color: #00ffe0;
        text-decoration: underline;
    }

    .alert-link:hover {
        color: #fff;
    }

</style>

<div class="container mt-5">
    @if(session()->has('customer'))
        @php $customer = session('customer'); @endphp

        <div class="greeting-card">
            <h4>
                <i class="bi bi-controller"></i><br>
                Welcome, {{ $customer['name'] ?? 'Gamer' }}!
            </h4>

            <a href="{{ route('customer.products') }}" class="game-button">
                <i class="bi bi-box-seam"></i> Enter GameZone Store
            </a>
        </div>

    @else
        <div class="alert alert-warning mt-4 text-center">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Your session has expired. Please
            <a href="{{ route('customer.login') }}" class="alert-link">login again</a>.
        </div>
    @endif
</div>

@endsection
