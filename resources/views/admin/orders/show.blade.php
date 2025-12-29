@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
        <h2 class="mb-4 text-center text-primary">
            <i class="bi bi-receipt-cutoff me-2"></i> Order Details
        </h2>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Customer: {{ $order->customer->name }}</h5>
                <p><strong>Order ID:</strong> {{ $order->id }}</p>
                <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p><strong>Status:</strong> <span class="badge bg-info text-dark">{{ $order->status }}</span></p>
                <p><strong>Placed On:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>

                <hr>
                <h6>Shipping Address</h6>
                @php $addr = optional($order->address); @endphp
                @if($addr && $addr->name)
                    <p>
                        {{ $addr->name }} <br>
                        📞 {{ $addr->mobile }} <br>
                        {{ $addr->address }}<br>
                        @if($addr->landmark)
                            Landmark: {{ $addr->landmark }}<br>
                        @endif
                        {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}
                    </p>
                @else
                    <p class="text-muted">No Address</p>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">
                Products in Order
            </div>
            <div class="card-body p-0">
                <table class="table mb-0 table-bordered table-striped">
                    <thead class="table-secondary">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->product->name ?? 'N/A' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="4" class="text-end fw-bold">Total</td>
                            <td class="fw-bold">
                                ₹{{ number_format($order->orderItems->sum(fn($item) => $item->price * $item->quantity), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection