<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warranty Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #183153;
        }

        .main-content {
            margin-left: 285px;
            padding: 18px;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: #16325c;
        }

        .search-box {
            position: relative;
            width: 370px;
            max-width: 100%;
        }

        .search-box input {
            width: 100%;
            height: 52px;
            border: 1px solid #d9e1ec;
            border-radius: 18px;
            outline: none;
            padding: 0 18px 0 50px;
            background: #fff;
            font-size: 16px;
            color: #16325c;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            color: #8ea0bc;
            font-size: 20px;
        }

        .table-wrapper {
            background: #ffffff;
            border: 1px solid #e5eaf1;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }

        .table-header-row {
            display: grid;
            grid-template-columns: 1.2fr 1.4fr 1.6fr 1.2fr 0.9fr 0.7fr;
            gap: 20px;
            padding: 24px 30px 18px;
            background: #ffffff;
            border-bottom: 1px solid #edf2f7;
            font-size: 13px;
            font-weight: 700;
            color: #8a9bb7;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .warranty-row {
            display: grid;
            grid-template-columns: 1.2fr 1.4fr 1.6fr 1.2fr 0.9fr 0.7fr;
            gap: 20px;
            padding: 28px 30px;
            border-bottom: 1px solid #edf2f7;
            align-items: start;
            background: #fff;
        }

        .warranty-row:last-child {
            border-bottom: none;
        }

        .serial-badge {
            display: inline-block;
            background: #eef2f7;
            color: #62779a;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 14px;
            min-width: 96px;
            text-align: center;
        }

        .device-id {
            color: #0070e0;
            font-size: 14px;
            font-weight: 500;
        }

        .customer-name {
            font-size: 18px;
            font-weight: 700;
            color: #16325c;
            margin-bottom: 10px;
        }

        .meta-line {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f90aa;
            font-size: 14px;
            margin-bottom: 6px;
            word-break: break-word;
        }

        .meta-line i {
            color: #9aabc2;
            width: 14px;
        }

        .location-line {
            font-size: 14px;
            color: #16325c;
            margin-bottom: 6px;
        }

        .location-sub {
            color: #7f90aa;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .location-coord {
            color: #00a36c;
            font-size: 13px;
            word-break: break-word;
        }

        .purchase-text {
            font-size: 12px;
            text-transform: uppercase;
            color: #97a6bf;
            margin-bottom: 4px;
        }

        .date-line {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #16325c;
            font-size: 16px;
            font-weight: 700;
        }

        .date-line i {
            color: #c0cad8;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-active {
            background: #e6f8ef;
            color: #00a36c;
        }

        .status-active::before {
            background: #00c27a;
        }

        .status-expired {
            background: #fdecef;
            color: #ff3658;
        }

        .status-expired::before {
            background: #ff3658;
        }

        .actions-box {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-top: 6px;
        }

        .action-link {
            color: #8ea0bc;
            font-size: 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .action-link:hover {
            color: #16325c;
        }

        .register-btn {
            position: fixed;
            right: 22px;
            bottom: 18px;
            background: #0a1633;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 18px 28px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 16px 30px rgba(10, 22, 51, 0.28);
            z-index: 999;
        }

        .register-btn:hover {
            color: #fff;
            background: #10224b;
        }

        .empty-box {
            padding: 40px 20px;
            text-align: center;
            color: #7f90aa;
            font-size: 16px;
        }

        @media (max-width: 1200px) {
            .table-header-row,
            .warranty-row {
                grid-template-columns: 1fr;
            }

            .table-header-row {
                display: none;
            }

            .warranty-row {
                padding: 22px;
                gap: 16px;
            }

            .main-content {
                margin-left: 285px;
            }
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 16px;
            }

            .page-top {
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .register-btn {
                right: 16px;
                bottom: 16px;
                padding: 15px 22px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="page-top">
            <h1 class="page-title">Warranty Management</h1>

            <form action="/warranties" method="GET" class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search warranty, name or phone..."
                >
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-wrapper">
            <div class="table-header-row">
                <div>Serial Number</div>
                <div>Customer Details</div>
                <div>Location</div>
                <div>Dates</div>
                <div>Status</div>
                <div>Actions</div>
            </div>

            @forelse($warranties as $warranty)
                @php
                    $customer = $warranty->order?->customer;
                    $status = strtolower($warranty->status);

                    if (!$status) {
                        $status = now()->gt(\Carbon\Carbon::parse($warranty->end_date)) ? 'expired' : 'active';
                    }
                @endphp

                <div class="warranty-row">
                    <div>
                        <div class="serial-badge">{{ $warranty->warranty_number }}</div>
                        <div class="device-id">
                            Device ID : DEV-{{ $warranty->order_id }}
                        </div>
                    </div>

                    <div>
                        <div class="customer-name">
                            {{ $customer->name ?? 'N/A' }}
                        </div>

                        <div class="meta-line">
                            <i class="fa-solid fa-phone"></i>
                            <span>{{ $customer->phone ?? 'N/A' }}</span>
                        </div>

                        <div class="meta-line">
                            <i class="fa-regular fa-envelope"></i>
                            <span>{{ $customer->email ?? 'No email available' }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="location-line">
                            {{ $customer->address ?? 'No address available' }}
                        </div>

                        <div class="location-sub">
                            {{ $customer->city ?? 'N/A' }} - {{ $customer->pincode ?? 'N/A' }}
                        </div>

                        <div class="location-coord">
                            <i class="fa-regular fa-paper-plane"></i>
                            {{ $customer->state ?? 'N/A' }}
                        </div>
                    </div>

                    <div>
                        <div class="purchase-text">
                            Purchase: {{ \Carbon\Carbon::parse($warranty->start_date)->format('d M Y') }}
                        </div>

                        <div class="date-line">
                            <i class="fa-regular fa-calendar"></i>
                            <span>{{ \Carbon\Carbon::parse($warranty->end_date)->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="status-badge status-{{ $status }}">
                            {{ strtoupper($status) }}
                        </span>
                    </div>

                    <div>
                        <div class="actions-box">
                            <a href="/edit-warranty/{{ $warranty->id }}" class="action-link" title="Edit Warranty">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <a href="/delete-warranty/{{ $warranty->id }}" class="action-link" title="Delete Warranty"
                               onclick="return confirm('Are you sure you want to delete this warranty?')">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-box">
                    No warranties found.
                </div>
            @endforelse
        </div>
    </div>

    <a href="/add-warranty" class="register-btn">
        <i class="fa-solid fa-plus"></i>
        Register New
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
