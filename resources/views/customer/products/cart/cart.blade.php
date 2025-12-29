@extends('customer.layout')

@section('content')

<!-- Rajdhani Font -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        background-size: 400% 400%;
        animation: animatedBg 20s ease infinite;
        font-family: 'Rajdhani', sans-serif;
        color: #fff;
    }

    @keyframes animatedBg {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    h2 {
        color: #00eaff;
        font-weight: 700;
        text-shadow: 0 0 10px #00eaff;
    }

    .btn-outline-secondary,
    .btn-danger,
    .btn-success {
        font-weight: 600;
        border-radius: 50px;
        padding: 0.5rem 1.2rem;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background-color: #ffffff22;
        border-color: #00eaff;
        color: #00eaff;
    }

    .btn-danger {
        background: linear-gradient(to right, #ff416c, #ff4b2b);
        border: none;
        box-shadow: 0 0 10px #ff4b2b;
    }

    .btn-success {
        background: linear-gradient(to right, #00b09b, #96c93d);
        border: none;
        box-shadow: 0 0 10px #00ffcc;
    }

    .btn-danger:hover,
    .btn-success:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px #fff;
    }

    .card {
        background-color: rgba(0, 0, 0, 0.75);
        border: 2px solid #00eaff;
        border-radius: 1rem;
        box-shadow: 0 0 15px #00eaff55;
    }

    .table {
        color: #fff;
        background-color: #0c0c0c;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .table thead {
        background-color: #00eaff;
        color: #000;
        font-weight: bold;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #1a1a1a;
    }

    .badge {
        padding: 0.4rem 0.7rem;
        font-size: 0.9rem;
        border-radius: 1rem;
    }

    .alert-success {
        background-color: #28a7451a;
        color: #b8ffc8;
        border: 1px solid #28a745;
    }

    .alert-info {
        background-color: #17a2b81a;
        color: #bde8ff;
        border: 1px solid #17a2b8;
    }

    .btn-close {
        filter: invert(1);
    }

</style>

<div class="container mt-5">
    <h2 class="text-center mb-4">
        <i class="bi bi-cart-check-fill text-info me-2"></i> Your Gaming Cart
    </h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Back to Products --}}
    <div class="mb-3">
        <a href="{{ route('customer.products') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-circle"></i> Continue Shopping
        </a>
    </div>

    @if($cartItems && $cartItems->count())
        {{-- Cart Table --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="text-center">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Image</th>
                                <th>Size</th>
                                <th>Color</th>
                                <th>Price (₹)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cartItems as $index => $item)
                                @php 
                                    $product = $item->product ?? null;
                                    $size = $item->size ?? null;
                                    $color = $item->color ?? null;
                                    $total += $item->price;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-info">{{ $product->name ?? 'Unknown Product' }}</td>
                                    <td class="text-center">
                                        @if(!empty($product->image))
                                            <img src="{{ asset('images/' . $product->image) }}" width="60" height="60" class="img-thumbnail rounded">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $size->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $color->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-end">₹{{ number_format($item->price, 2) }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-x-circle"></i> Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="fw-bold">
                            <tr>
                                <td colspan="5" class="text-end">Total</td>
                                <td class="text-end text-info">₹{{ number_format($total, 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Cart Actions --}}
        <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center">
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear entire cart?');">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash3-fill"></i> Clear Cart
                </button>
            </form>

            <a href="{{ route('checkout.address') }}" class="btn btn-success">
                <i class="bi bi-bag-check-fill"></i> Proceed to Buy
            </a>
        </div>
    @else
        {{-- Empty Cart --}}
        <div class="alert alert-info text-center mt-4">
            <i class="bi bi-cart-x-fill fs-4"></i>
            <div class="mt-2">Your cart is empty.</div>
        </div>
    @endif
</div>
@endsection
