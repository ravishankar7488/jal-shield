<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jal Shield</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0f7ff, #f8fbff);
            font-family: Arial, sans-serif;
            color: #0f172a;
        }

        .landing-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px;
        }

        .landing-panel {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.1);
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
        }

        .brand-side {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 46px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 460px;
        }

        .logo-mark {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 800;
        }

        .brand-side h1 {
            font-size: 44px;
            line-height: 1.08;
            font-weight: 800;
            margin: 28px 0 14px;
        }

        .brand-side p {
            color: rgba(255,255,255,0.9);
            line-height: 1.7;
            margin: 0;
            max-width: 430px;
        }

        .feature-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .feature-pill {
            border: 1px solid rgba(255,255,255,0.32);
            background: rgba(255,255,255,0.12);
            border-radius: 999px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 700;
        }

        .action-side {
            padding: 46px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .action-side h2 {
            font-size: 28px;
            font-weight: 800;
            margin: 0 0 10px;
        }

        .action-side p {
            color: #64748b;
            margin: 0 0 28px;
            line-height: 1.7;
        }

        .login-option {
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            text-decoration: none;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
            transition: 0.25s ease;
            background: #f8fbff;
        }

        .login-option:hover {
            color: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(0, 119, 182, 0.12);
            border-color: #bae6fd;
        }

        .option-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: #e0f2fe;
            color: #0077b6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .option-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .option-text {
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 860px) {
            .landing-panel {
                grid-template-columns: 1fr;
            }

            .brand-side {
                min-height: auto;
                padding: 34px;
            }

            .brand-side h1 {
                font-size: 34px;
            }

            .action-side {
                padding: 34px;
            }
        }
    </style>
</head>
<body>
    <main class="landing-shell">
        <section class="landing-panel">
            <div class="brand-side">
                <div>
                    <div class="logo-mark">J</div>
                    <h1>Jal Shield Management</h1>
                    <p>Admin operations and partner field workflow.</p>
                </div>

                <div class="feature-row">
                    <span class="feature-pill">Partners</span>
                    <span class="feature-pill">Customers</span>
                    <span class="feature-pill">Orders</span>
                    <span class="feature-pill">Warranty</span>
                </div>
            </div>

            <div class="action-side">
                <h2>Choose Login</h2>

                <a href="/admin/login" class="login-option">
                    <span class="option-icon"><i class="fa-solid fa-user-shield"></i></span>
                    <span>
                        <span class="option-title d-block">Login as Admin</span>
                        <span class="option-text">Manage partners, orders, warranties and tickets.</span>
                    </span>
                </a>

                <a href="/partner/login/number" class="login-option">
                    <span class="option-icon"><i class="fa-solid fa-briefcase"></i></span>
                    <span>
                        <span class="option-title d-block">Login as Partner</span>
                        <span class="option-text">Create customers, create orders and update order status.</span>
                    </span>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
