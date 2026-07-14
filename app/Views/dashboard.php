<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f6f3ee;
            font-family: 'Poppins', sans-serif;
        }

        .page-wrap {
            flex: 1;
            padding-top: 30px;
            padding-bottom: 50px;
        }

        h1 {
            font-weight: 700;
            color: #3f4a3c;
            font-size: 32px;
            margin-bottom: 4px;
            text-align: center;
        }

        .dashboard-subtitle {
            color: #777777;
            font-size: 16px;
            margin-bottom: 30px;
            text-align: center;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            border: 1px solid #e8e2d8;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }
        .stat-icon-wrap {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
        .bg-success-light { background: #f0fdf4; }
        .bg-warning-light { background: #fffbeb; }
        .bg-info-light { background: #f0f9ff; }
        .bg-primary-light { background: #fdf2f8; }
        
        .text-success { color: #16a34a; }
        .text-warning { color: #d97706; }
        .text-info { color: #0284c7; }
        .text-primary { color: #db2777; }

        .stat-label {
            font-size: 14px;
            color: #777777;
            font-weight: 500;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #3f4a3c;
            line-height: 1.1;
            margin: 4px 0;
        }
        .stat-sub {
            font-size: 13px;
            color: #999999;
        }

        /* ── DASHBOARD SECTION CARDS ── */
        .dashboard-card-custom {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px 30px;
            border: 1px solid #e8e2d8;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            height: 100%;
        }

        .dashboard-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .dashboard-card-title {
            font-size: 20px;
            font-weight: 700;
            color: #3f4a3c;
            margin: 0;
        }

        .btn-lihat-semua {
            border: 1px solid #cbbba0;
            border-radius: 8px;
            padding: 8px 18px;
            color: #3f4a3c;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-lihat-semua:hover {
            background: #faf9f6;
            border-color: #3f4a3c;
            color: #3f4a3c;
        }

        /* ── ROW ITEMS ── */
        .dashboard-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid #f1ece4;
        }
        .dashboard-item-row:last-child {
            border-bottom: none;
        }

        .item-title {
            font-weight: 600;
            color: #3f4a3c;
            font-size: 16.5px;
            margin-bottom: 4px;
        }

        .item-sub {
            color: #777777;
            font-size: 14px;
        }

        .badge-pending {
            background-color: #fffbeb;
            color: #d97706;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #fef3c7;
        }

        .rating-stars-span {
            font-size: 14px;
            color: #f4b400;
            margin-left: 5px;
            margin-right: 5px;
        }

        .item-date {
            font-size: 14px;
            color: #888888;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>

<body>

<?= view('layout/navbar'); ?>

<div class="container-fluid px-4 px-md-5 page-wrap">

    <h1>Admin Dashboard</h1>
    <div class="dashboard-subtitle">Admin Panel Overview</div>

    <!-- STAT CARDS -->
    <div class="row mb-4">
        <!-- Total Places -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-success-light text-success">🥗</div>
                <div>
                    <div class="stat-label">Total Places</div>
                    <div class="stat-value"><?= $total_place ?></div>
                    <div class="stat-sub">Registered culinary spots</div>
                </div>
            </div>
        </div>
        <!-- Pending Places -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-warning-light text-warning">🕒</div>
                <div>
                    <div class="stat-label">Pending Places</div>
                    <div class="stat-value"><?= $pending_place ?></div>
                    <div class="stat-sub">Awaiting approval</div>
                </div>
            </div>
        </div>
        <!-- Total Users -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-info-light text-info">👥</div>
                <div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value"><?= $total_user ?></div>
                    <div class="stat-sub">Registered users</div>
                </div>
            </div>
        </div>
        <!-- Total Reviews -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-primary-light text-primary">💬</div>
                <div>
                    <div class="stat-label">Total Reviews</div>
                    <div class="stat-value"><?= $total_review ?></div>
                    <div class="stat-sub">Reviews submitted</div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM ROW: DETAILS -->
    <div class="row">
        <!-- Pending Places Section -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card-custom">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Pending Places</h3>
                    <a href="/pending-places" class="btn-lihat-semua">View All</a>
                </div>
                
                <div class="dashboard-card-body">
                    <?php if(!empty($pending_list)): ?>
                        <?php foreach($pending_list as $place): ?>
                            <div class="dashboard-item-row">
                                <div>
                                    <div class="item-title"><?= esc($place['nama_tempat']) ?></div>
                                    <div class="item-sub">📍 <?= esc($place['alamat']) ?></div>
                                </div>
                                <div>
                                    <span class="badge-pending">Pending</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="py-4 text-center text-muted" style="font-size: 15px;">
                            No pending culinary spot submissions.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Reviews Section -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card-custom">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Recent Reviews</h3>
                    <a href="/" class="btn-lihat-semua">View All</a>
                </div>
                
                <div class="dashboard-card-body">
                    <?php if(!empty($recent_reviews)): ?>
                        <?php foreach($recent_reviews as $review): ?>
                            <div class="dashboard-item-row">
                                <div>
                                    <div class="item-title"><?= esc($review['place_nama']) ?></div>
                                    <div class="item-sub">
                                        <strong><?= esc($review['user_nama']) ?></strong>
                                        <span class="rating-stars-span">
                                            <?php for($i=1;$i<=5;$i++): ?>
                                                <?= $i <= $review['rating'] ? '★' : '☆' ?>
                                            <?php endfor; ?>
                                        </span>
                                        <strong><?= $review['rating'] ?></strong>
                                    </div>
                                </div>
                                <div class="item-date">
                                    <span style="color:#d97706;">◆</span> 
                                    <?= !empty($review['created_at']) ? date('d M Y', strtotime($review['created_at'])) : '12 May 2024'; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="py-4 text-center text-muted" style="font-size: 15px;">
                            No reviews submitted yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?= view('layout/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>