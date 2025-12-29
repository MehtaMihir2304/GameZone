@extends('customer.layout')

@section('content')

<!-- Orbitron Font for gaming style -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">


<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        font-family: 'Rajdhani', sans-serif;
        color: #fff;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    h2 {
        color: #00eaff;
        text-shadow: 0 0 10px #00eaff;
    }

    .card {
        background: rgba(0, 0, 0, 0.6);
        border: 1px solid #00eaff33;
        backdrop-filter: blur(10px);
        border-radius: 1rem;
        box-shadow: 0 0 15px rgba(0, 234, 255, 0.2);
        color: #ffffffcc;
    }

    .card-header {
        font-weight: bold;
        background: #1e1e2f;
        color: #00eaff;
        border-bottom: 1px solid #00eaff33;
    }

    .btn-success, .btn-primary {
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 1px;
        transition: 0.3s all ease-in-out;
    }

    .btn-success:hover {
        background-color: #00eaff;
        color: #000;
        box-shadow: 0 0 12px #00eaff;
    }

    .btn-primary:hover {
        background-color: #00ffc3;
        color: #000;
        box-shadow: 0 0 12px #00ffc3;
    }

    label {
        font-weight: 500;
        color: #ffffffcc;
    }

    .form-control {
        background-color: #1c1c2e;
        color: #fff;
        border: 1px solid #00eaff44;
        border-radius: 0.5rem;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 234, 255, 0.25);
        border-color: #00eaff;
        background-color: #1c1c2e;
        color: #fff;
    }

    .alert-success {
        background-color: #0f5132;
        color: #d1e7dd;
        border: 1px solid #198754;
    }
</style>

<div class="container mt-4">
    <h2 class="text-center mb-4">
        <i class="bi bi-geo-alt-fill text-danger"></i> Select Delivery Address
    </h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Existing Addresses -->
    <div class="row">
        @forelse($addresses as $address)
            <div class="col-md-6">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-info">{{ $address->name }}</h5>
                        <p class="card-text mb-1"><strong>Mobile:</strong> {{ $address->mobile }}</p>
                        <p class="card-text mb-1"><strong>Address:</strong> {{ $address->address }}, {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}</p>

                        <form action="{{ route('checkout.payment') }}" method="GET">
                            @csrf
                            <input type="hidden" name="address_id" value="{{ $address->id }}">
                            <button type="submit" class="btn btn-success mt-2 w-100">
                                <i class="bi bi-check-circle"></i> Deliver to this address
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No saved addresses found.</p>
        @endforelse
    </div>

    <!-- Add New Address -->
    <div class="card mt-5">
        <div class="card-header">
            <i class="bi bi-plus-circle-fill"></i> Add New Address
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('checkout.address.store') }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Full Address</label>
                    <textarea name="address" class="form-control" rows="2" required></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>State</label>
                        <input type="text" name="state" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control" required>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
