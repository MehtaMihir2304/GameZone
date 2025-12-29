<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f2f2f2; padding: 30px; margin: 0;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; padding: 20px 30px; box-shadow: 0 0 10px rgba(0,0,0,0.08);">

        <h2 style="color: #333333; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
            📦 Hello {{ $order->customer->name }},
        </h2>

        <p style="font-size: 16px; color: #444444;">
            We wanted to let you know that your order <strong>#{{ $order->id }}</strong> has been updated.
        </p>

        <p style="font-size: 16px; color: #444444;">
            <strong>New Status:</strong>
            <span style="color: #2b6cb0; font-weight: bold;">{{ $statusText }}</span>
        </p>

        <p style="font-size: 16px; color: #444444;">
            You can check your order history anytime in your account dashboard.
        </p>

        <p style="font-size: 14px; color: #777777; margin-top: 30px;">
            Thank you for shopping with us!
        </p>

        <p style="font-size: 14px; color: #999999; border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">
            — GameZone Shop Team
        </p>
    </div>
</body>

</html>
