<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Partner Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            color: #0f172a;
        }

        .main-content {
            margin-left: 285px;
            padding: 30px;
            min-height: 100vh;
        }

        .form-card {
            max-width: 980px;
            margin: 0 auto;
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-header h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
        }

        .form-header p {
            margin: 8px 0 0;
            color: rgba(255,255,255,0.9);
        }

        .form-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            border: 1px solid #dbe4ee;
            min-height: 50px;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0077b6;
        }

        .hint {
            color: #64748b;
            font-size: 13px;
            margin-top: 6px;
        }

        .btn-save {
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: #fff;
            border: none;
            border-radius: 14px;
            min-height: 50px;
            padding: 0 24px;
            font-weight: 800;
        }

        .btn-back {
            background: #e2e8f0;
            color: #0f172a;
            border-radius: 14px;
            min-height: 50px;
            padding: 0 24px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 800;
        }

        .header-link {
            color: #fff;
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 14px;
            padding: 11px 18px;
            text-decoration: none;
            font-weight: 800;
        }

        .header-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.14);
        }

        .summary-panel {
            background: #f8fbff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            height: 100%;
        }

        .summary-title {
            font-size: 15px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 14px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 10px 0;
            border-bottom: 1px dashed #dbe4ee;
            font-size: 14px;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #64748b;
            font-weight: 600;
        }

        .summary-value {
            text-align: right;
            color: #0f172a;
            font-weight: 700;
            word-break: break-word;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .form-body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

@include('partials.partner-sidebar')

<main class="main-content">
    <div class="form-card">

        <div class="form-header">
            <div>
                <h1>Create Order</h1>
                <p>Create a new customer order easily.</p>
            </div>

            <a href="/partner/orders" class="header-link">
                <i class="fa-solid fa-clipboard-list"></i>
                Orders
            </a>
        </div>

        <div class="form-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$customers->count())
                <div class="alert alert-info">
                    Create a customer first, then you can create an order for that customer.
                </div>
            @endif

            <form method="POST" action="/partner/orders/create">
                @csrf

                <div class="row g-4">

                    <!-- LEFT SIDE -->
                    <div class="col-lg-8">

                        <div class="row g-4">

                            <div class="col-md-6">
                                <label class="form-label">Order Number</label>
                                <input
                                    type="text"
                                    name="order_number"
                                    class="form-control"
                                    value="{{ old('order_number', 'ORD-' . strtoupper(\Illuminate\Support\Str::random(6))) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Customer</label>

                                <select name="customer_id" id="customerSelect" class="form-select" required>
                                    <option value="">Select customer</option>

                                    @foreach($customers as $customer)
                                        <option
                                            value="{{ $customer->id }}"
                                            data-phone="{{ $customer->phone }}"
                                            data-city="{{ $customer->city }}"
                                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                                        >
                                            {{ $customer->name }} - {{ $customer->phone }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="hint">
                                    Only your customers are available here.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Product Type</label>

                                <input
                                    type="text"
                                    name="product_type"
                                    class="form-control"
                                    value="{{ old('product_type') }}"
                                    placeholder="Water purifier shield"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Amount</label>

                                <input
                                    type="number"
                                    name="amount"
                                    id="amountInput"
                                    min="0"
                                    step="0.01"
                                    class="form-control"
                                    value="{{ old('amount') }}"
                                    required
                                >
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT SIDE SUMMARY -->
                    <div class="col-lg-4">

                        <div class="summary-panel">

                            <div class="summary-title">
                                Live Summary
                            </div>

                            <div class="summary-item">
                                <span class="summary-label">Customer</span>
                                <span class="summary-value" id="summaryCustomer">
                                    Not selected
                                </span>
                            </div>

                            <div class="summary-item">
                                <span class="summary-label">Phone</span>
                                <span class="summary-value" id="summaryPhone">
                                    -
                                </span>
                            </div>

                            <div class="summary-item">
                                <span class="summary-label">City</span>
                                <span class="summary-value" id="summaryCity">
                                    -
                                </span>
                            </div>

                            <div class="summary-item">
                                <span class="summary-label">Amount</span>
                                <span class="summary-value" id="summaryAmount">
                                    Rs 0.00
                                </span>
                            </div>

                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="col-12 d-flex gap-3 justify-content-end flex-wrap">
                        <a href="/partner/dashboard" class="btn-back">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn-save"
                            {{ !$customers->count() ? 'disabled' : '' }}
                        >
                            Create Order
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</main>

<script>

    const customerSelect = document.getElementById('customerSelect');
    const amountInput = document.getElementById('amountInput');

    function updateSummary() {

        const selected =
            customerSelect.options[customerSelect.selectedIndex];

        document.getElementById('summaryCustomer').textContent =
            selected && selected.value
                ? selected.textContent.trim().split(' - ')[0]
                : 'Not selected';

        document.getElementById('summaryPhone').textContent =
            selected && selected.value
                ? selected.dataset.phone
                : '-';

        document.getElementById('summaryCity').textContent =
            selected && selected.value
                ? selected.dataset.city
                : '-';

        document.getElementById('summaryAmount').textContent =
            'Rs ' + Number(amountInput.value || 0).toFixed(2);
    }

    customerSelect.addEventListener('change', updateSummary);
    amountInput.addEventListener('input', updateSummary);

    updateSummary();

</script>

</body>
</html>