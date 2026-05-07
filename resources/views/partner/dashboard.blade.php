<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body { margin: 0; background: #f4f7fb; font-family: Arial, sans-serif; color: #0f172a; }
        .main-content { margin-left: 285px; padding: 30px; min-height: 100vh; }
        .hero { background: linear-gradient(135deg, #0077b6, #00a8e8); color: #fff; border-radius: 28px; padding: 30px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08); margin-bottom: 24px; }
        .hero h1 { margin: 0; font-size: 30px; font-weight: 800; }
        .hero p { margin: 8px 0 0; color: rgba(255,255,255,0.9); }
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
        .stat-card, .action-card, .orders-card { background: #fff; border: 1px solid #e5eaf1; border-radius: 22px; padding: 22px; box-shadow: 0 12px 28px rgba(15, 23, 42, 0.05); }
        .stat-icon { width: 44px; height: 44px; border-radius: 14px; background: #e0f2fe; color: #0077b6; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .stat-value { font-size: 30px; font-weight: 800; }
        .stat-label { color: #64748b; font-weight: 700; font-size: 14px; }
        .action-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
        .action-card { text-decoration: none; color: #0f172a; transition: 0.25s ease; }
        .action-card:hover { color: #0f172a; transform: translateY(-3px); box-shadow: 0 18px 34px rgba(0, 119, 182, 0.12); }
        .action-card i { color: #0077b6; font-size: 24px; margin-bottom: 14px; }
        .action-card strong { display: block; font-size: 17px; margin-bottom: 6px; }
        .action-card span { color: #64748b; font-size: 14px; line-height: 1.5; }
        .orders-card h2 { font-size: 20px; font-weight: 800; margin-bottom: 16px; }
        .order-row { display: grid; grid-template-columns: 1.1fr 1fr 0.9fr 0.8fr; gap: 16px; padding: 16px 0; border-top: 1px solid #edf2f7; align-items: center; }
        .order-number { color: #0077b6; font-weight: 800; }
        .sub-text { color: #64748b; font-size: 13px; margin-top: 4px; }
        .badge-soft { display: inline-flex; padding: 7px 12px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: capitalize; background: #e0f2fe; color: #0369a1; }
        .empty-box { border: 1px dashed #cbd5e1; border-radius: 18px; padding: 30px; text-align: center; color: #64748b; background: #f8fafc; }
        @media (max-width: 1199px) { .stats-grid, .action-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .order-row { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 991.98px) { .main-content { margin-left: 0; padding: 20px; } .hero h1 { font-size: 24px; } }
        @media (max-width: 575.98px) { .stats-grid, .action-grid, .order-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    @include('partials.partner-sidebar')

    <main class="main-content">
        <section class="hero">
            <h1>Welcome, {{ $partner->name }}</h1>
            <p>Create customers, place orders, and move installations through their status flow.</p>
        </section>

        <section class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-users"></i></div><div class="stat-value">{{ $customersCount }}</div><div class="stat-label">Customers</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></div><div class="stat-value">{{ $ordersCount }}</div><div class="stat-label">Orders</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fa-regular fa-clock"></i></div><div class="stat-value">{{ $pendingOrders }}</div><div class="stat-label">Open Orders</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fa-regular fa-circle-check"></i></div><div class="stat-value">{{ $completedOrders }}</div><div class="stat-label">Completed</div></div>
        </section>

        <section class="action-grid">
            <a href="/partner/customers/create" class="action-card"><i class="fa-solid fa-user-plus"></i><strong>Create Customer</strong><span>Add a customer under your partner account.</span></a>
            <a href="/partner/orders/create" class="action-card"><i class="fa-solid fa-file-circle-plus"></i><strong>Create Order</strong><span>Create an order for one of your customers.</span></a>
            <a href="/partner/customers" class="action-card"><i class="fa-solid fa-users"></i><strong>All Customers</strong><span>See customer records created by you.</span></a>
            <a href="/partner/orders" class="action-card"><i class="fa-solid fa-sliders"></i><strong>Update Status</strong><span>Track and update your order progress.</span></a>
        </section>

        <section class="orders-card">
            <h2>Recent Orders</h2>
            @forelse($recentOrders as $order)
                <div class="order-row">
                    <div>
                        <div class="order-number">{{ $order->order_number }}</div>
                        <div class="sub-text">Order ID: {{ $order->id }}</div>
                    </div>
                    <div>
                        <strong>{{ $order->customer->name ?? 'N/A' }}</strong>
                        <div class="sub-text">{{ $order->customer->phone ?? '' }}</div>
                    </div>
                    <div><span class="badge-soft">{{ str_replace('_', ' ', $order->status) }}</span></div>
                    <div><strong>Rs {{ number_format((float) $order->amount, 2) }}</strong></div>
                </div>
            @empty
                <div class="empty-box">No orders yet. Create your first customer and order to begin.</div>
            @endforelse
        </section>
    </main>
</body>
</html>
