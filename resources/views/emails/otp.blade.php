<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your OTP Code</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f7f9fc; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <h2 style="color: #333;">Hello,</h2>

        <p style="font-size: 16px; color: #555;">
            Your One-Time Password (OTP) for login is:
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <span style="display: inline-block; padding: 15px 30px; font-size: 24px; font-weight: bold; background-color: #007bff; color: white; border-radius: 6px;">
                {{ $otp }}
            </span>
        </div>

        <p style="font-size: 14px; color: #888;">
            This OTP is valid for the next <strong>5 minutes</strong>. Please do not share this code with anyone.
        </p>

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">

        <p style="font-size: 13px; color: #aaa; text-align: center;">
            If you did not request this OTP, please ignore this message or contact support.
        </p>
    </div>
</body>
</html>
