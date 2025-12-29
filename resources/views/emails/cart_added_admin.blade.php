<!DOCTYPE html>
<html>

<head>
    <title>Customer Added Product to Cart</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px; margin: 0;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">

        <h2 style="color: #333333; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
            🛒 Cart Activity Notification
        </h2>

        <p style="font-size: 16px; color: #555555;">
            <strong style="color: #000000;">Customer:</strong> {{ $adminData['customer_name'] }} ({{ $adminData['customer_email'] }})
        </p>

        <p style="font-size: 16px; color: #555555;"><strong style="color: #000000;">Product Added:</strong></p>
        <ul style="font-size: 16px; color: #444444; padding-left: 20px;">
            <li><strong>Product:</strong> {{ $adminData['product_name'] }}</li>
            <li><strong>Price:</strong> ₹{{ number_format($adminData['product_price'], 2) }}</li>
            <li><strong>Size:</strong> {{ $adminData['size_name'] }}</li>
            <li><strong>Color:</strong> {{ $adminData['color_name'] }}</li>
        </ul>

        @if(!empty($adminData['product_image']))
            <p style="font-size: 16px; color: #555555;"><strong>Product Image:</strong></p>
            <img src="{{ $adminData['product_image'] }}" alt="Product Image" width="250"
                style="display: block; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px;">
        @endif

        <p style="font-size: 14px; color: #888888; margin-top: 30px;">
            <em>This is an automated notification from your store system.</em>
        </p>
    </div>
</body>

</html>
