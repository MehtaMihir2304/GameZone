@extends('customer.layout')

@section('content')
<!-- Google Font: Rajdhani -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(145deg, #1a1a2e, #16213e, #0f3460);
        font-family: 'Rajdhani', sans-serif;
        color: #fff;
        min-height: 100vh;
    }

    .confirmation-box {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        box-shadow: 0 0 25px rgba(0, 234, 255, 0.2);
        border-radius: 1.25rem;
        padding: 3rem 2rem;
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    .confirmation-box i {
        font-size: 3.5rem;
        color: #00ff88;
        text-shadow: 0 0 10px #00ff88;
    }

    .confirmation-box h2 {
        font-weight: 700;
        color: #00ff88;
        text-shadow: 0 0 8px #00ff88;
    }

    .confirmation-box p {
        font-size: 1.1rem;
        color: #ccc;
        line-height: 1.6;
    }

    .btn-glow {
        background-color: #00eaff;
        color: #000;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 0.75rem 2.2rem;
        border-radius: 50px;
        box-shadow: 0 0 15px #00eaff;
        transition: all 0.3s ease-in-out;
    }

    .btn-glow:hover {
        background-color: #00ffc3;
        box-shadow: 0 0 25px #00ffc3, 0 0 35px #00ffc3;
        transform: scale(1.05);
        color: #000;
    }

    hr {
        border-color: #00eaff44;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 576px) {
        .confirmation-box {
            padding: 2rem 1.25rem;
        }

        .btn-glow {
            font-size: 1rem;
            padding: 0.6rem 1.8rem;
        }
    }
</style>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="confirmation-box shadow-lg w-100" style="max-width: 600px;">
        <!-- Icon -->
        <div class="mb-4">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <!-- Heading -->
        <h2 class="mb-3">Order Confirmed</h2>

        <!-- Message -->
        <p>Your payment was successful and your order has been placed.<br>Thank you for shopping with us!</p>

        <hr class="my-4">

        <!-- Back to Dashboard Button -->
        <a href="{{ route('dashboard') }}" class="btn btn-glow">
            <i class="bi bi-house-door-fill me-1"></i> Go to Dashboard
        </a>
    </div>
</div>

<!-- 🎉 Desktop Popup Notification -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if ("Notification" in window) {
            // Request permission and notify if granted
            if (Notification.permission === "default") {
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        showNotification();
                    }
                });
            } else if (Notification.permission === "granted") {
                showNotification();
            }
        }

        function showNotification() {
            try {
                new Notification("🎉 Order Confirmed!", {
                    body: "Thanks for shopping at GameZone. Your order was placed successfully!",
                    icon: "{{ asset('images/logo.png') }}", // Replace with your icon
                    vibrate: [200, 100, 200]
                });
            } catch (error) {
                console.warn("❌ Notification error:", error);
            }
        }
    });
</script>
@endsection
