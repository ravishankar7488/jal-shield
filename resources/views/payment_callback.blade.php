<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            max-width: 450px;
            width: 100%;
        }

        .checkmark {
            font-size: 70px;
            color: #22c55e;
            margin-bottom: 20px;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .btn-home {
            background: #0f172a;
            color: #fff;
            border-radius: 12px;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-home:hover {
            background: #1e293b;
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="checkmark">&#10003;</div>

    <div class="title">Payment Successful!</div>

    <div class="subtitle">
        Thank you for your payment.<br>
        Your order has been completed successfully.
    </div>

    <a href="/" class="btn-home">Go to Home</a>
</div>

</body>
</html>
