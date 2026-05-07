<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Orders</title>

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
        .filters { border-bottom: 1px solid #edf2f7; padding: 24px 26px; background: #fff; }
        .form-control, .form-select { border-radius: 14px; border: 1px solid #dbe4ee; min-height: 48px; box-shadow: none !important; }
        .btn-filter { background: linear-gradient(135deg, #0077b6, #0096c7); color: #fff; border: none; border-radius: 14px; min-height: 48px; font-weight: 800; padding: 0 18px; }
        .btn-reset { background: #e2e8f0; color: #0f172a; border-radius: 14px; min-height: 48px; padding: 0 18px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; }
        .order-card { border: 1px solid #e2e8f0; border-radius: 22px; padding: 20px; margin-bottom: 18px; background: #f8fbff; }
        .order-top { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; margin-bottom: 18px; }
        .order-number { font-size: 18px; color: #0077b6; font-weight: 800; }
        .sub-text { color: #64748b; font-size: 13px; margin-top: 5px; }
        .badge-soft { display: inline-flex; padding: 7px 12px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: capitalize; background: #e0f2fe; color: #0369a1; }
        .status-form { display: grid; grid-template-columns: 1fr 1fr auto; gap: 14px; align-items: end; padding-top: 18px; border-top: 1px dashed #cbd5e1; }
        .form-label { font-weight: 700; color: #334155; margin-bottom: 8px; }
        .btn-update { background: #0f172a; color: #fff; border: none; border-radius: 14px; min-height: 48px; padding: 0 18px; font-weight: 800; }
        .empty-box { border: 1px dashed #cbd5e1; border-radius: 18px; padding: 36px; text-align: center; color: #64748b; background: #f8fafc; }
        @media (max-width: 1199px) { .order-top, .status-form { grid-template-columns: 1fr; } }
        @media (max-width: 991.98px) { .main-content { margin-left: 0; padding: 20px; } .page-header h1 { font-size: 24px; } .content, .filters { padding: 20px; } }
    </style>
</head>
<body>
    @include('partials.partner-sidebar')

    <main class="main-content">
        <div class="page-card">
            <div class="page-header">
                <div>
                    <h1>Your Orders</h1>
                </div>
                <a href="/partner/orders/create" class="header-link"><i class="fa-solid fa-file-circle-plus"></i> Create Order</a>
            </div>

            <div class="filters">
                <form action="/partner/orders" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Order number, customer or phone">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="created" {{ $status == 'created' ? 'selected' : '' }}>Created</option>
                                <option value="installation_started" {{ $status == 'installation_started' ? 'selected' : '' }}>Installation Started</option>
                                <option value="installation_completed" {{ $status == 'installation_completed' ? 'selected' : '' }}>Installation Completed</option>
                                <option value="payment_pending" {{ $status == 'payment_pending' ? 'selected' : '' }}>Payment Pending</option>
                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn-filter w-100">Filter</button>
                            <a href="/partner/orders" class="btn-reset w-100">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @forelse($orders as $order)
                    @php
                        $latestPayment = $order->payments->sortByDesc('id')->first();
                    @endphp
                    <div class="order-card">
                        <div class="order-top">
                            <div>
                                <div class="order-number">{{ $order->order_number }}</div>
                                <div class="sub-text">Order ID: {{ $order->id }}</div>
                            </div>
                            <div>
                                <strong>{{ $order->customer->name ?? 'N/A' }}</strong>
                                <div class="sub-text">{{ $order->customer->phone ?? '' }}</div>
                                <div class="sub-text">{{ $order->customer->city ?? '' }}{{ $order->customer?->state ? ', '.$order->customer->state : '' }}</div>
                            </div>
                            <div>
                                <strong>{{ $order->product_type }}</strong>
                                <div class="sub-text">Rs {{ number_format((float) $order->amount, 2) }}</div>
                                <div class="mt-2">
                                    <span class="badge-soft">{{ str_replace('_', ' ', $order->status) }}</span>
                                    <span class="badge-soft">{{ $order->payment_status }}</span>
                                </div>
                                @if($latestPayment && $latestPayment->payment_link_url && $latestPayment->status === 'pending')
                                    <div class="mt-3">
                                        <a href="{{ $latestPayment->payment_link_url }}" target="_blank" class="btn-filter text-decoration-none d-inline-flex align-items-center">
                                            Pay with Razorpay
                                        </a>
                                    </div>
                                    <div class="sub-text">Payment Link ID: {{ $latestPayment->payment_link_id }}</div>
                                @elseif($latestPayment && $latestPayment->status === 'paid')
                                    <div class="sub-text mt-2">Paid at {{ optional($latestPayment->paid_at)->format('d M Y h:i A') }}</div>
                                @endif
                            </div>
                        </div>

                        <form method="POST" action="/partner/orders/{{ $order->id }}/status" class="status-form">
                            @csrf
                            <div>
                                <label class="form-label">Order Status</label>
                                <select name="status" class="form-select">
                                    <option value="created" {{ $order->status == 'created' ? 'selected' : '' }}>Created</option>
                                    <option value="installation_started" {{ $order->status == 'installation_started' ? 'selected' : '' }}>Installation Started</option>
                                    <option value="installation_completed" {{ $order->status == 'installation_completed' ? 'selected' : '' }}>Installation Completed</option>
                                    <option value="payment_pending" {{ $order->status == 'payment_pending' ? 'selected' : '' }}>Payment Pending</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Payment Status</label>
                                <select name="payment_status" class="form-select">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-update">Update Status</button>
                        </form>
                    </div>
                @empty
                    <div class="empty-box">No orders found.</div>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>
