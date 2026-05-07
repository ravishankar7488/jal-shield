<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Warranty</title>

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
            padding: 30px;
            min-height: 100vh;
        }

        .page-card {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e5eaf1;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.07);
        }

        .page-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .page-header p {
            margin: 8px 0 0;
            color: rgba(255,255,255,0.9);
        }

        .header-link {
            border: 1px solid rgba(255,255,255,0.55);
            border-radius: 14px;
            color: #fff;
            font-weight: 700;
            padding: 11px 18px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .header-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.14);
        }

        .form-body {
            padding: 30px;
        }

        .record-note {
            background: #f8fbff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            color: #475569;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .form-label {
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 50px;
            border-radius: 14px;
            border: 1px solid #d9e1ec;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0077b6;
        }

        .hint {
            font-size: 13px;
            color: #7f90aa;
            margin-top: 6px;
        }

        .preview-panel {
            background: #f8fbff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            height: 100%;
        }

        .preview-title {
            font-size: 13px;
            font-weight: 800;
            color: #8a9bb7;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 11px 0;
            border-bottom: 1px dashed #dbe4ee;
            font-size: 14px;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            color: #64748b;
            font-weight: 700;
        }

        .preview-value {
            color: #16325c;
            font-weight: 800;
            text-align: right;
            word-break: break-word;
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

        .btn-save:hover {
            color: #fff;
            background: linear-gradient(135deg, #00699e, #008ab6);
        }

        .btn-back {
            min-height: 50px;
            padding: 0 24px;
            border-radius: 14px;
            background: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .page-header h2 {
                font-size: 24px;
            }

            .form-body {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="page-card">
            <div class="page-header">
                <div>
                    <h2>Edit Warranty</h2>
                    <p>Update warranty details and validity dates.</p>
                </div>
                <a href="/warranties" class="header-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Warranties
                </a>
            </div>

            <div class="form-body">
                <div class="record-note">
                    Warranty ID: <strong>{{ $warranty->id }}</strong>
                </div>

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

                <form action="/update-warranty/{{ $warranty->id }}" method="POST">
                    @csrf

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label">Order</label>
                                    <select name="order_id" id="orderSelect" class="form-select" required>
                                        @foreach($orders as $order)
                                            @php
                                                $locked = $order->warranty && $order->warranty->id !== $warranty->id;
                                            @endphp
                                            <option
                                                value="{{ $order->id }}"
                                                data-customer="{{ $order->customer->name ?? 'N/A' }}"
                                                data-partner="{{ $order->partner->name ?? 'N/A' }}"
                                                data-product="{{ $order->product_type }}"
                                                data-order="{{ $order->order_number }}"
                                                {{ old('order_id', $warranty->order_id) == $order->id ? 'selected' : '' }}
                                                {{ $locked ? 'disabled' : '' }}
                                            >
                                                {{ $order->order_number }} - {{ $order->customer->name ?? 'N/A' }}{{ $locked ? ' (Warranty exists)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="hint">Another warranty cannot be attached to an order that already has one.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Warranty Number</label>
                                    <input type="text" name="warranty_number" class="form-control" value="{{ old('warranty_number', $warranty->warranty_number) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" id="statusSelect" class="form-select" required>
                                        <option value="active" {{ old('status', $warranty->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="expired" {{ old('status', $warranty->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($warranty->start_date)->format('Y-m-d')) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($warranty->end_date)->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="preview-panel">
                                <div class="preview-title">Order Preview</div>
                                <div class="preview-item">
                                    <span class="preview-label">Order</span>
                                    <span class="preview-value" id="previewOrder">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Customer</span>
                                    <span class="preview-value" id="previewCustomer">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Partner</span>
                                    <span class="preview-value" id="previewPartner">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Product</span>
                                    <span class="preview-value" id="previewProduct">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-3 justify-content-end flex-wrap">
                            <a href="/warranties" class="btn-back">Cancel</a>
                            <button type="submit" class="btn-save">Update Warranty</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const orderSelect = document.getElementById('orderSelect');

        function updatePreview() {
            const selected = orderSelect.options[orderSelect.selectedIndex];
            const hasValue = selected && selected.value;
            document.getElementById('previewOrder').textContent = hasValue ? selected.dataset.order : '-';
            document.getElementById('previewCustomer').textContent = hasValue ? selected.dataset.customer : '-';
            document.getElementById('previewPartner').textContent = hasValue ? selected.dataset.partner : '-';
            document.getElementById('previewProduct').textContent = hasValue ? selected.dataset.product : '-';
        }

        orderSelect.addEventListener('change', updatePreview);
        updatePreview();
    </script>
</body>
</html>
