@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4 text-center text-primary">
            <i class="bi bi-card-list me-2"></i> Customer Orders
        </h2>

        @if($orders->isEmpty())
            <div class="alert alert-info text-center fs-5">
                <i class="bi bi-info-circle-fill me-2"></i> No orders found.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Products</th>
                            <th>Total Price</th>
                            <th>Payment</th>
                            <th>Address</th>
                            <th>Placed At</th>
                            <th>Action</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $key => $order)
                            <tr>
                                <td class="text-center fw-bold">{{ $key + 1 }}</td>
                                <td>{{ $order->customer->name }}</td>
                                <td>
                                    <ul class="list-unstyled small">
                                        @foreach($order->orderItems as $item)
                                            <li>
                                                <strong>{{ $item->product->name }}</strong>
                                                (₹{{ $item->price }} × {{ $item->quantity }}) =
                                                ₹{{ $item->price * $item->quantity }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="text-success fw-bold">
                                    ₹{{ number_format($order->orderItems->sum(fn($item) => $item->price * $item->quantity)) }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($order->payment_method) }}</span>
                                </td>
                                <td class="small">
                                    @php $addr = optional($order->address); @endphp
                                    @if($addr && $addr->name)
                                        <div>{{ $addr->address }}</div>
                                        @if($addr->landmark)
                                            <div><em>Landmark:</em> {{ $addr->landmark }}</div>
                                        @endif
                                        <div>{{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}</div>
                                    @else
                                        <span class="text-danger">No Address</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm status-select" data-id="{{ $order->id }}">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ $order->status == 'in_progress' ? 'selected' : '' }}>Work in
                                            Progress</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed
                                        </option>
                                    </select>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <script>
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function () {
                const orderId = this.dataset.id;
                const status = this.value;

                fetch(`/admin/orders/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ Order status updated successfully!');
                        } else {
                            alert('❌ Failed to update status');
                        }
                    })
                    .catch(err => {
                        console.error('Request failed', err);
                        alert('❌ Something went wrong.');
                    });
            });
        });
    </script>


@endsection