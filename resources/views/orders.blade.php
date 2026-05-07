<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            margin-left: 285px;
            padding: 28px;
        }

        .dashboard-card {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            border: none;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .dashboard-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .dashboard-header p {
            margin: 8px 0 0;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
        }

        .header-action {
            border: 1px solid rgba(255,255,255,0.55);
            color: #fff;
            border-radius: 14px;
            min-height: 46px;
            padding: 0 18px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .header-action:hover {
            color: #fff;
            background: rgba(255,255,255,0.14);
        }

        .filter-section {
            padding: 24px;
            border-bottom: 1px solid #edf2f7;
            background: #fff;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            min-height: 48px;
            border: 1px solid #dbe4ee;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0077b6;
        }

        .btn-filter {
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: #fff;
            border: none;
            border-radius: 14px;
            min-height: 48px;
            font-weight: 600;
            padding: 0 22px;
        }

        .btn-filter:hover {
            color: #fff;
            background: linear-gradient(135deg, #00699e, #008ab6);
        }

        .btn-reset {
            background: #e2e8f0;
            color: #0f172a;
            border: none;
            border-radius: 14px;
            min-height: 48px;
            font-weight: 600;
            padding: 0 22px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .table-wrapper {
            padding: 24px;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 14px;
        }

        .custom-table thead th {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
            border: none;
            padding: 0 16px 10px;
        }

        .custom-table tbody tr {
            background: #f8fbff;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.04);
        }

        .custom-table tbody td {
            padding: 18px 16px;
            vertical-align: middle;
            border-top: 1px solid #eef2f7;
            border-bottom: 1px solid #eef2f7;
            font-size: 14px;
            color: #0f172a;
        }

        .custom-table tbody td:first-child {
            border-left: 1px solid #eef2f7;
            border-top-left-radius: 18px;
            border-bottom-left-radius: 18px;
        }

        .custom-table tbody td:last-child {
            border-right: 1px solid #eef2f7;
            border-top-right-radius: 18px;
            border-bottom-right-radius: 18px;
        }

        .order-number {
            font-weight: 700;
            color: #0077b6;
        }

        .sub-text {
            color: #64748b;
            font-size: 13px;
            margin-top: 4px;
        }

        .status-badge,
        .payment-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-created {
            background: #e0f2fe;
            color: #0369a1;
        }

        .status-installation_started {
            background: #fef3c7;
            color: #92400e;
        }

        .status-installation_completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-payment_pending {
            background: #ede9fe;
            color: #5b21b6;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .payment-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .payment-paid {
            background: #dcfce7;
            color: #166534;
        }

        .payment-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .mini-badge {
            display: inline-block;
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 999px;
            font-weight: 700;
            margin-top: 6px;
            background: #e2e8f0;
            color: #334155;
        }

        .empty-box {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }

        @media (max-width: 1199px) {
            .table-responsive {
                overflow-x: auto;
            }

            .custom-table {
                min-width: 1100px;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="dashboard-card">
            <div class="dashboard-header">
                <div>
                    <h2>Admin Dashboard</h2>
                    <p>View and filter all orders created by all partners.</p>
                </div>
                <a href="/orders/create" class="header-action">
                    <i class="fa-solid fa-plus"></i>
                    Create Order
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success m-4 mb-0">
                    {{ session('success') }}
                </div>
            @endif

            <div class="filter-section">
                <form action="/orders" method="GET">
                    <div class="row g-4 align-items-end">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">Search</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Order no, customer, partner..."
                                value="{{ $search }}"
                            >
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label">Partner</label>
                            <select name="partner_id" class="form-select">
                                <option value="">All Partners</option>
                                @foreach($partners as $partner)
                                    <option value="{{ $partner->id }}" {{ (string)$partnerId === (string)$partner->id ? 'selected' : '' }}>
                                        {{ $partner->name }}{{ $partner->company_name ? ' - '.$partner->company_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-2">
                            <label class="form-label">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="created" {{ $status == 'created' ? 'selected' : '' }}>Created</option>
                                <option value="installation_started" {{ $status == 'installation_started' ? 'selected' : '' }}>Installation Started</option>
                                <option value="installation_completed" {{ $status == 'installation_completed' ? 'selected' : '' }}>Installation Completed</option>
                                <option value="payment_pending" {{ $status == 'payment_pending' ? 'selected' : '' }}>Payment Pending</option>
                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-2">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="">All</option>
                                <option value="pending" {{ $paymentStatus == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $paymentStatus == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-2 d-flex gap-2">
                            <button type="submit" class="btn-filter w-100">Filter</button>
                            <a href="/orders" class="btn-reset w-100">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <div class="table-responsive">
                    @if($orders->count())
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Partner</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Order Status</th>
                                    <th>Payment</th>
                                    <th>Installation</th>
                                    <th>Warranty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    @php
                                        $latestPayment = $order->payments->sortByDesc('id')->first();
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="order-number">{{ $order->order_number }}</div>
                                            <div class="sub-text">Order ID: {{ $order->id }}</div>
                                        </td>

                                        <td>
                                            <div><strong>{{ $order->partner->name ?? 'N/A' }}</strong></div>
                                            <div class="sub-text">{{ $order->partner->company_name ?? 'No company' }}</div>
                                            <div class="sub-text">{{ $order->partner->phone ?? '' }}</div>
                                        </td>

                                        <td>
                                            <div><strong>{{ $order->customer->name ?? 'N/A' }}</strong></div>
                                            <div class="sub-text">{{ $order->customer->phone ?? '' }}</div>
                                            <div class="sub-text">
                                                {{ $order->customer->city ?? '' }}{{ isset($order->customer->state) ? ', '.$order->customer->state : '' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div><strong>{{ $order->product_type }}</strong></div>
                                        </td>

                                        <td>
                                            <div><strong>₹{{ number_format((float)$order->amount, 2) }}</strong></div>
                                        </td>

                                        <td>
                                            <span class="status-badge status-{{ $order->status }}">
                                                {{ str_replace('_', ' ', $order->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="payment-badge payment-{{ $order->payment_status }}">
                                                {{ $order->payment_status }}
                                            </span>

                                            @if($latestPayment)
                                                <div class="sub-text mt-2">
                                                    Payment ID: {{ $latestPayment->payment_id ?? 'N/A' }}
                                                </div>
                                                <div class="sub-text">
                                                    Link ID: {{ $latestPayment->payment_link_id ?? 'N/A' }}
                                                </div>
                                                @if($latestPayment->payment_link_url && $latestPayment->status === 'pending')
                                                    <a href="{{ $latestPayment->payment_link_url }}" target="_blank" class="mini-badge text-decoration-none">
                                                        Open Razorpay Link
                                                    </a>
                                                @endif
                                            @endif
                                        </td>

                                        <td>
                                            @if($order->installation)
                                                <div><strong>{{ ucfirst($order->installation->status) }}</strong></div>
                                                <div class="sub-text">
                                                    Start:
                                                    {{ $order->installation->started_at ? \Carbon\Carbon::parse($order->installation->started_at)->format('d M Y h:i A') : 'N/A' }}
                                                </div>
                                                <div class="sub-text">
                                                    End:
                                                    {{ $order->installation->completed_at ? \Carbon\Carbon::parse($order->installation->completed_at)->format('d M Y h:i A') : 'N/A' }}
                                                </div>
                                            @else
                                                <span class="mini-badge">No Installation</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($order->warranty)
                                                <div><strong>{{ $order->warranty->warranty_number }}</strong></div>
                                                <div class="sub-text">
                                                    {{ \Carbon\Carbon::parse($order->warranty->start_date)->format('d M Y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($order->warranty->end_date)->format('d M Y') }}
                                                </div>
                                                <span class="mini-badge">{{ $order->warranty->status }}</span>
                                            @else
                                                <span class="mini-badge">No Warranty</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-box">
                            No orders found for the selected filters.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</body>
</html>
