<!DOCTYPE html>
<html>

<head>
    <title>Order Confirmation</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; padding: 25px 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">

        <h2 style="color: #333333; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
            ✅ Hello {{ $order->customer->name ?? 'Customer' }},
        </h2>

        <p style="font-size: 16px; color: #444444;">
            Thank you for your order! Here are your order details:
        </p>

        <ul style="list-style: none; padding: 0; font-size: 16px; color: #555555;">
            <li><strong>Order Amount:</strong> ₹{{ number_format($order->amount, 2) }}</li>
            <li><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</li>
            <li><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</li>
        </ul>

        <h3 style="margin-top: 30px; color: #2b6cb0;">🛍️ Order Items:</h3>
        <ul style="font-size: 16px; color: #555555; padding-left: 20px;">
            @foreach ($order->items as $item)
                <li style="margin-bottom: 8px;">
                    {{ $item->product->name ?? 'N/A' }} – Quantity: {{ $item->quantity }} – ₹{{ number_format($item->price, 2) }}
                </li>
            @endforeach
        </ul>

        <p style="font-size: 16px; color: #444444; margin-top: 20px;">
            We'll notify you when your order is on its way.
        </p>

        <p style="font-size: 16px; color: #444444;">
            Thank you for shopping with us!
        </p>

        <p style="font-size: 14px; color: #999999; border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">
            — GameZone Shop Team
        </p>
    </div>
</body>

</html>
