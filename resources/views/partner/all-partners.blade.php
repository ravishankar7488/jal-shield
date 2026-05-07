<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Partners</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f8fb;
            font-family: Arial, sans-serif;
        }

        .main-content {
            margin-left: 285px;
            padding: 30px;
        }

        .page-card {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .page-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 30px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .page-header p {
            margin: 8px 0 0;
            color: rgba(255,255,255,0.9);
            font-size: 15px;
        }

        .custom-tabs {
            padding: 20px 20px 0 20px;
            border-bottom: 1px solid #eef2f7;
            background: #fff;
        }

        .custom-tabs .nav-link {
            border: none;
            color: #334155;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 18px;
            margin-right: 10px;
            background: #f8fafc;
        }

        .custom-tabs .nav-link.active {
            background: linear-gradient(135deg, #0077b6, #0096c7);
            color: #fff;
        }

        .tab-pane {
            padding: 24px;
        }

        .partner-card {
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            transition: 0.3s ease;
            height: 100%;
        }

        .partner-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 35px rgba(15, 23, 42, 0.08);
        }

        .partner-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 16px;
        }

        .partner-name {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .partner-company {
            font-size: 14px;
            color: #64748b;
        }

        .edit-btn {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 12px;
            background: #e0f2fe;
            color: #0077b6;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: 0.3s ease;
            flex-shrink: 0;
        }

        .edit-btn:hover {
            background: #0077b6;
            color: #fff;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .detail-list {
            margin-top: 18px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 14px;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #64748b;
            font-weight: 600;
            min-width: 120px;
        }

        .detail-value {
            color: #0f172a;
            text-align: right;
            word-break: break-word;
        }

        .empty-box {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
            font-size: 16px;
            background: #f8fafc;
            border-radius: 18px;
            border: 1px dashed #cbd5e1;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .page-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    @include('partials.sidebar')

    <div class="main-content">
        <div class="page-card">
            <div class="page-header">
                <h2>Registered Partners</h2>
                <p>View all partners status-wise and manage their details easily.</p>
            </div>

            <div class="custom-tabs">
                <ul class="nav nav-pills" id="partnerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#all-tab" type="button">
                            All
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pending-tab" type="button">
                            Pending
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#approved-tab" type="button">
                            Approved
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#rejected-tab" type="button">
                            Rejected
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                {{-- All --}}
                <div class="tab-pane fade show active" id="all-tab">
                    <div class="row g-4">
                        @forelse($partners as $partner)
                            <div class="col-md-6 col-xl-4">
                                <div class="partner-card">
                                    <div class="partner-top">
                                        <div>
                                            <div class="partner-name">{{ $partner->name }}</div>
                                            <div class="partner-company">
                                                {{ $partner->company_name ?: 'No company name' }}
                                            </div>
                                        </div>

                                        <a href="/edit-partner/{{ $partner->id }}" class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </div>

                                    <span class="status-badge status-{{ strtolower($partner->status) }}">
                                        {{ $partner->status }}
                                    </span>

                                    <div class="detail-list">
                                        <div class="detail-item">
                                            <div class="detail-label">Phone</div>
                                            <div class="detail-value">{{ $partner->phone }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Email</div>
                                            <div class="detail-value">{{ $partner->email }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">City</div>
                                            <div class="detail-value">{{ $partner->city }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">State</div>
                                            <div class="detail-value">{{ $partner->state }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Pincode</div>
                                            <div class="detail-value">{{ $partner->pincode }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-box">No partners found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Pending --}}
                <div class="tab-pane fade" id="pending-tab">
                    <div class="row g-4">
                        @php $pendingPartners = $partners->where('status', 'pending'); @endphp
                        @forelse($pendingPartners as $partner)
                            <div class="col-md-6 col-xl-4">
                                <div class="partner-card">
                                    <div class="partner-top">
                                        <div>
                                            <div class="partner-name">{{ $partner->name }}</div>
                                            <div class="partner-company">
                                                {{ $partner->company_name ?: 'No company name' }}
                                            </div>
                                        </div>

                                        <a href="/edit-partner/{{ $partner->id }}" class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </div>

                                    <span class="status-badge status-pending">Pending</span>

                                    <div class="detail-list">
                                        <div class="detail-item">
                                            <div class="detail-label">Phone</div>
                                            <div class="detail-value">{{ $partner->phone }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Email</div>
                                            <div class="detail-value">{{ $partner->email }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">City</div>
                                            <div class="detail-value">{{ $partner->city }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">State</div>
                                            <div class="detail-value">{{ $partner->state }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Pincode</div>
                                            <div class="detail-value">{{ $partner->pincode }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-box">No pending partners found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Approved --}}
                <div class="tab-pane fade" id="approved-tab">
                    <div class="row g-4">
                        @php $approvedPartners = $partners->where('status', 'approved'); @endphp
                        @forelse($approvedPartners as $partner)
                            <div class="col-md-6 col-xl-4">
                                <div class="partner-card">
                                    <div class="partner-top">
                                        <div>
                                            <div class="partner-name">{{ $partner->name }}</div>
                                            <div class="partner-company">
                                                {{ $partner->company_name ?: 'No company name' }}
                                            </div>
                                        </div>

                                        <a href="/edit-partner/{{ $partner->id }}" class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </div>

                                    <span class="status-badge status-approved">Approved</span>

                                    <div class="detail-list">
                                        <div class="detail-item">
                                            <div class="detail-label">Phone</div>
                                            <div class="detail-value">{{ $partner->phone }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Email</div>
                                            <div class="detail-value">{{ $partner->email }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">City</div>
                                            <div class="detail-value">{{ $partner->city }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">State</div>
                                            <div class="detail-value">{{ $partner->state }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Pincode</div>
                                            <div class="detail-value">{{ $partner->pincode }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-box">No approved partners found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Rejected --}}
                <div class="tab-pane fade" id="rejected-tab">
                    <div class="row g-4">
                        @php $rejectedPartners = $partners->where('status', 'rejected'); @endphp
                        @forelse($rejectedPartners as $partner)
                            <div class="col-md-6 col-xl-4">
                                <div class="partner-card">
                                    <div class="partner-top">
                                        <div>
                                            <div class="partner-name">{{ $partner->name }}</div>
                                            <div class="partner-company">
                                                {{ $partner->company_name ?: 'No company name' }}
                                            </div>
                                        </div>

                                        <a href="/edit-partner/{{ $partner->id }}" class="edit-btn">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </div>

                                    <span class="status-badge status-rejected">Rejected</span>

                                    <div class="detail-list">
                                        <div class="detail-item">
                                            <div class="detail-label">Phone</div>
                                            <div class="detail-value">{{ $partner->phone }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Email</div>
                                            <div class="detail-value">{{ $partner->email }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">City</div>
                                            <div class="detail-value">{{ $partner->city }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">State</div>
                                            <div class="detail-value">{{ $partner->state }}</div>
                                        </div>
                                        <div class="detail-item">
                                            <div class="detail-label">Pincode</div>
                                            <div class="detail-value">{{ $partner->pincode }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="empty-box">No rejected partners found.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>