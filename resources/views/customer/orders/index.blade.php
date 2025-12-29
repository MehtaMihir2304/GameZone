@extends('customer.layout')

@section('content')

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        background-color: #f8e8ec;
        font-family: 'Rajdhani', sans-serif;
    }

    h2 {
        font-weight: 700;
        color: #4b0082;
    }

    .accordion-item {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .accordion-button {
        background: linear-gradient(90deg, #fceabb 0%, #f8b500 100%);
        font-weight: 600;
        font-size: 1.1rem;
        color: #333;
    }

    .accordion-button:not(.collapsed) {
        color: #000;
        background: linear-gradient(90deg, #ffe259 0%, #ffa751 100%);
        box-shadow: inset 0 -2px 5px rgba(0, 0, 0, 0.2);
    }

    .accordion-body {
        background-color: #fff8f3;
        border-top: 1px solid #eee;
        padding: 20px;
    }

    .table th {
        background-color: #f1f1f1;
        color: #444;
        font-weight: bold;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    .badge {
        font-size: 0.95rem;
        padding: 0.5em 1em;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 0 5px rgba(0,0,0,0.15);
    }

    .bg-warning {
        background-color: #ffeb3b !important;
        color: #000;
    }

    .bg-info {
        background-color: #03a9f4 !important;
        color: #fff;
    }

    .bg-success {
        background-color: #4caf50 !important;
        color: #fff;
    }

    .bg-secondary {
        background-color: #6c757d !important;
    }

    .img-fluid {
        border-radius: 0.5rem;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

</style>

<div class="container mt-5">
    <h2 class="text-center mb-4"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>My Orders</h2>

    @if($orders->isEmpty())
        <div class="alert alert-info text-center shadow-sm rounded-3">You haven't placed any orders yet.</div>
    @else
        <div class="accordion" id="orderAccordion">
            @foreach($orders as $order)
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="heading{{ $loop->iteration }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $loop->iteration }}" aria-expanded="false"
                            aria-controls="collapse{{ $loop->iteration }}">
                            Order #{{ $loop->iteration }} – ₹{{ number_format($order->amount, 2) }} –
                            {{ ucfirst($order->payment_method) }} –
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </button>
                    </h2>
                    <div id="collapse{{ $loop->iteration }}" class="accordion-collapse collapse"
                        aria-labelledby="heading{{ $loop->iteration }}" data-bs-parent="#orderAccordion">
                        <div class="accordion-body">

                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td width="100">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('images/' . $item->product->image) }}"
                                                        class="img-fluid" alt="Product Image">
                                                @else
                                                    <span class="text-muted">No image</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>₹{{ number_format($item->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @php
                                $statusText = [
                                    'pending' => 'Pending',
                                    'in_progress' => 'Work in Progress',
                                    'completed' => 'Completed',
                                ][$order->status] ?? ucfirst($order->status);

                                $badgeClass = match($order->status) {
                                    'pending' => 'bg-warning text-dark',
                                    'in_progress' => 'bg-info text-white',
                                    'completed' => 'bg-success text-white',
                                    default => 'bg-secondary'
                                };
                            @endphp

                            <div class="text-end mt-3">
                                <span class="badge {{ $badgeClass }}">
                                    Status: {{ $statusText }}
                                </span>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
