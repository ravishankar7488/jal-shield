<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Customers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body { margin: 0; background: #f4f7fb; font-family: Arial, sans-serif; color: #0f172a; }
        .main-content { margin-left: 285px; padding: 30px; min-height: 100vh; }
        .page-card { background: #fff; border-radius: 28px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08); overflow: hidden; }
        .page-header { background: linear-gradient(135deg, #0077b6, #00a8e8); color: #fff; padding: 30px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .page-header h1 { margin: 0; font-size: 30px; font-weight: 800; }
        .page-header p { margin: 8px 0 0; color: rgba(255,255,255,0.9); }
        .header-link { color: #fff; border: 1px solid rgba(255,255,255,0.5); border-radius: 14px; padding: 11px 18px; text-decoration: none; font-weight: 800; }
        .header-link:hover { color: #fff; background: rgba(255,255,255,0.14); }
        .content { padding: 26px; }
        .customer-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .customer-card { border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px; background: #f8fbff; }
        .customer-name { font-size: 19px; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
        .meta-line { color: #64748b; font-size: 14px; margin-top: 8px; display: flex; gap: 8px; align-items: flex-start; }
        .orders-badge { display: inline-flex; background: #e0f2fe; color: #0369a1; border-radius: 999px; padding: 7px 12px; font-size: 12px; font-weight: 800; margin-top: 14px; }
        .empty-box { border: 1px dashed #cbd5e1; border-radius: 18px; padding: 36px; text-align: center; color: #64748b; background: #f8fafc; }
        @media (max-width: 1199px) { .customer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 991.98px) { .main-content { margin-left: 0; padding: 20px; } .page-header h1 { font-size: 24px; } }
        @media (max-width: 575.98px) { .customer-grid { grid-template-columns: 1fr; } .content { padding: 20px; } }
    </style>
</head>
<body>
    @include('partials.partner-sidebar')

    <main class="main-content">
        <div class="page-card">
            <div class="page-header">
                <div>
                    <h1>Your Customers</h1>
                    <p>Only customers created by your partner login appear here.</p>
                </div>
                <a href="/partner/customers/create" class="header-link"><i class="fa-solid fa-user-plus"></i> Create Customer</a>
            </div>

            <div class="content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="customer-grid">
                    @forelse($customers as $customer)
                        <div class="customer-card">
                            <div class="customer-name">{{ $customer->name }}</div>
                            <div class="meta-line"><i class="fa-solid fa-phone"></i><span>{{ $customer->phone }}</span></div>
                            @if($customer->alternate_phone)
                                <div class="meta-line"><i class="fa-solid fa-phone-volume"></i><span>{{ $customer->alternate_phone }}</span></div>
                            @endif
                            <div class="meta-line"><i class="fa-solid fa-location-dot"></i><span>{{ $customer->address }}, {{ $customer->city }}, {{ $customer->state }} - {{ $customer->pincode }}</span></div>
                            <span class="orders-badge">{{ $customer->orders_count }} Orders</span>
                        </div>
                    @empty
                        <div class="empty-box">No customers created yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</body>
</html>
