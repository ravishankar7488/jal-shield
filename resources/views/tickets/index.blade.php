<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickets</title>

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

        .page-card {
            background: #fff;
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .page-header {
            background: linear-gradient(135deg, #0077b6, #00a8e8);
            color: #fff;
            padding: 32px;
        }

        .page-header h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }

        .page-header p {
            margin: 8px 0 0;
            color: rgba(255,255,255,0.92);
        }

        .content-area {
            padding: 28px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .stat-box {
            background: #f8fbff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: #e0f2fe;
            color: #0077b6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            margin-top: 4px;
            font-weight: 600;
        }

        .empty-panel {
            border: 1px dashed #cbd5e1;
            border-radius: 22px;
            background: #f8fafc;
            padding: 48px 24px;
            text-align: center;
        }

        .empty-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 24px;
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            color: #0077b6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .empty-panel h3 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 8px;
            color: #0f172a;
        }

        .empty-panel p {
            max-width: 560px;
            margin: 0 auto;
            color: #64748b;
            line-height: 1.7;
        }

        .workflow-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .workflow-item {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px;
            text-align: left;
        }

        .workflow-item strong {
            display: block;
            margin-bottom: 6px;
            color: #16325c;
        }

        .workflow-item span {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 1199px) {
            .stats-grid,
            .workflow-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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

        @media (max-width: 575.98px) {
            .stats-grid,
            .workflow-list {
                grid-template-columns: 1fr;
            }

            .content-area {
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
                <h2>Support Tickets</h2>
                <p>Ticket backend is not connected yet. This page is ready for the ticket module when the data layer is added.</p>
            </div>

            <div class="content-area">
                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-regular fa-circle-check"></i></div>
                        <div class="stat-value">0</div>
                        <div class="stat-label">Resolved</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-regular fa-clock"></i></div>
                        <div class="stat-value">0</div>
                        <div class="stat-label">Pending</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        <div class="stat-value">0</div>
                        <div class="stat-label">In Progress</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon"><i class="fa-regular fa-folder-open"></i></div>
                        <div class="stat-value">0</div>
                        <div class="stat-label">Total Tickets</div>
                    </div>
                </div>

                <div class="empty-panel">
                    <div class="empty-icon"><i class="fa-regular fa-life-ring"></i></div>
                    <h3>No ticket records available</h3>
                    <p>
                        The previous route returned a development JSON response. This responsive screen keeps the admin panel consistent while the ticket model, migration, and controller are added.
                    </p>

                    <div class="workflow-list">
                        <div class="workflow-item">
                            <strong>Customer Issue</strong>
                            <span>Expected ticket source for warranty, payment, installation, and service problems.</span>
                        </div>
                        <div class="workflow-item">
                            <strong>Assignment</strong>
                            <span>Ready for partner or admin ownership once ticket records exist.</span>
                        </div>
                        <div class="workflow-item">
                            <strong>Resolution</strong>
                            <span>Status counters can be wired directly to ticket lifecycle states.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
