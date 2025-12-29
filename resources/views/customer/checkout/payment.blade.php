@extends('customer.layout')

@section('content')

<!-- Google Font: Orbitron -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-size: 300% 300%;
        animation: gradientMove 15s ease infinite;
        font-family: 'Rajdhani', sans-serif;
        color: #fff;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(6px);
        border-radius: 1rem;
        color: #fff;
    }

    .card-header {
        font-weight: 600;
        letter-spacing: 0.5px;
        font-size: 1.1rem;
    }

    .form-select,
    .form-control {
        background-color: #1e1e2f;
        color: #fff;
        border: 1px solid #555;
        border-radius: 0.5rem;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #0ff;
        box-shadow: 0 0 0 0.2rem rgba(0, 255, 255, 0.25);
        background-color: #222;
        color: #fff;
    }

    .btn-glow {
        background: #00ffc8;
        color: #000;
        font-weight: 700;
        border-radius: 2rem;
        font-size: 1.2rem;
        padding: 0.7rem;
        transition: 0.3s ease;
        box-shadow: 0 0 10px #00ffc8, 0 0 20px #00ffc8;
    }

    .btn-glow:hover {
        background: #0ff;
        transform: scale(1.05);
    }

    .text-white-muted {
        color: #cccccc;
    }
</style>

<div class="container my-5">
    <h2 class="text-center mb-5 text-glow">
        <i class="bi bi-credit-card-2-front-fill text-info me-2"></i>
        <span class="fw-bold">Secure GameZone Payment</span>
    </h2>

    <div class="row g-4">
        <!-- Delivery Address -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-geo-alt-fill me-1"></i> Delivery Address
                </div>
                <div class="card-body">
                    <h5 class="fw-bold text-white">{{ $address->name }}</h5>
                    <p class="mb-1 text-white-muted"><i class="bi bi-telephone-fill me-1"></i> <strong>Mobile:</strong> {{ $address->mobile }}</p>
                    <p class="mb-0 text-white-muted">{{ $address->address }}, {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}</p>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <i class="bi bi-cart-check me-1"></i> Order Summary
                </div>
                <div class="card-body">
                    <h5 class="mb-0"><i class="bi bi-currency-rupee"></i> <strong>Total:</strong> ₹{{ number_format($cartTotal, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method -->
    <div class="card shadow mt-4">
        <div class="card-header bg-success text-white">
            <i class="bi bi-wallet-fill me-1"></i> Choose Payment Method
        </div>
        <div class="card-body">
            <form id="payment-form" method="POST" action="{{ route('checkout.placeOrder') }}">
                @csrf
                <input type="hidden" name="address_id" value="{{ $address->id }}">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">

                <div class="mb-4">
                    <label for="payment_method" class="form-label fw-semibold text-info">Select Payment Method</label>
                    <select class="form-select" name="payment_method" id="payment_method" required>
                        <option value="" disabled selected>-- Choose Method --</option>
                        <option value="Razorpay">Razorpay (Online)</option>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                    </select>
                </div>

                <div class="d-grid">
                    <button type="button" id="pay-btn" class="btn btn-glow">
                        <i class="bi bi-lock-fill me-1"></i> Confirm & Pay ₹{{ number_format($cartTotal, 2) }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('pay-btn').addEventListener('click', function () {
        const method = document.getElementById('payment_method').value;
        const totalAmount = {{ $cartTotal * 100 }}; // In paise

        if (!method) {
            alert('Please select a payment method.');
            return;
        }

        if (method === 'Razorpay') {
            const options = {
                key: "{{ config('services.razorpay.key') }}",
                amount: totalAmount,
                currency: "INR",
                name: "GameZone",
                description: "Order Payment",
                handler: function (response) {
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('payment-form').submit();
                },
                theme: {
                    color: "#00ffc8"
                }
            };
            const rzp = new Razorpay(options);
            rzp.open();
        } else {
            document.getElementById('payment-form').submit();
        }
    });
</script>
@endsection
