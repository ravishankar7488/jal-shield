<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP | Jal Shield</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0f7ff, #f8fbff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .js-auth-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .js-auth-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .js-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border-radius: 16px;
            color: #fff;
            font-size: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-weight: bold;
        }

        .js-auth-header h2 {
            margin: 10px 0 5px;
        }

        .js-auth-header p {
            color: #64748b;
            font-size: 14px;
        }

        .js-form-group {
            margin-bottom: 18px;
        }

        .js-input {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 16px;
        }

        .js-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,119,182,0.2);
        }

        .js-phone-readonly {
            background: #f1f5f9;
        }

        .otp-preview {
            background: #e0f2fe;
            color: #075985;
            border: 1px solid #bae6fd;
            border-radius: 14px;
            padding: 14px;
            text-align: center;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="js-auth-card">
    <div class="js-auth-header">
        <div class="js-logo">J</div>
        <h2>Verify OTP</h2>
        <p>Enter the 4-digit OTP sent to {{ $phone ?? 'your phone' }}</p>
    </div>

    <div class="otp-preview">
        Demo OTP: {{ $generatedOtp ?? '1234' }}
    </div>

    @if ($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/partner/login/otp">
        @csrf
        <input type="hidden" name="phone" value="{{ $phone ?? '' }}">

        <!-- OTP -->
        <div class="js-form-group">
            <input type="text" name="otp" maxlength="4" class="js-input" placeholder="Enter OTP" required>
        </div>

        <button type="submit" class="js-btn">Verify</button>
    </form>

    <div style="text-align:center;margin-top:18px;">
        <a href="/partner/login/number" style="color:#64748b;text-decoration:none;font-size:14px;">Use another phone number</a>
    </div>
</div>

</body>
</html>
