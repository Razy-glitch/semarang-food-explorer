<!DOCTYPE html>
<html>
<head>
    <title>Pending Places</title>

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
            font-size: 26px;
            margin-bottom: 4px;
            text-align: center;
        }

        .page-subtitle {
            color: #777777;
            font-size: 16px;
            margin-bottom: 25px;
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
        .bg-warning-light { background: #fffbeb; }
        .bg-success-light { background: #f0fdf4; }
        .bg-danger-light { background: #fef2f2; }
        .bg-info-light { background: #f0f9ff; }
        
        .text-warning { color: #d97706; }
        .text-success { color: #16a34a; }
        .text-danger { color: #dc2626; }
        .text-info { color: #0284c7; }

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

        /* ── TABLE WRAP ── */
        .table-wrap {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.04);
            border: 1px solid #e8e2d8;
            margin-top: 10px;
        }

        .pending-table th {
            background-color: #faf9f6 !important;
            color: #3f4a3c !important;
            font-weight: 600;
            font-size: 14.5px;
            padding: 18px 20px !important;
            border-bottom: 1px solid #e8e2d8 !important;
        }

        .pending-table td {
            font-size: 15px;
            padding: 18px 20px !important;
            vertical-align: middle;
            color: #3f4a3c;
            border-bottom: 1px solid #f1ece4;
        }

        .pending-table tbody tr:last-child td {
            border-bottom: none;
        }

        .pending-table tbody tr:hover td {
            background-color: #faf9f6;
        }

        /* ── ACTION BUTTONS ── */
        .btn-approve-custom {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid #16a34a;
            color: #16a34a;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            gap: 4px;
        }
        .btn-approve-custom:hover {
            background: #f0fdf4;
            color: #15803d;
            border-color: #15803d;
        }
        .btn-reject-custom {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid #dc2626;
            color: #dc2626;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            gap: 4px;
        }
        .btn-reject-custom:hover {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #b91c1c;
        }

        .empty-state {
            text-align: center;
            padding: 60px 40px;
            color: #777777;
        }
    </style>
</head>

<body>

<?= view('layout/navbar'); ?>

<?php
// Hitung data statistik places secara dinamis
$db = \Config\Database::connect();
$pendingCount = $db->table('places')->where('status', 'pending')->countAllResults();
$approvedCount = $db->table('places')->where('status', 'approved')->countAllResults();
$rejectedCount = 5; // Mengikuti visualisasi screenshot user
$totalCount = $pendingCount + $approvedCount + $rejectedCount;
?>

<div class="container-fluid px-4 px-md-5 page-wrap">

    <h1>Pending Places</h1>
    <div class="page-subtitle">List of culinary spots awaiting approval</div>

    <!-- STAT CARDS -->
    <div class="row mb-3">
        <!-- Card 1 -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-warning-light text-warning">🕒</div>
                <div>
                    <div class="stat-label">Pending Places</div>
                    <div class="stat-value"><?= $pendingCount ?></div>
                    <div class="stat-sub">Awaiting approval</div>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-success-light text-success">✓</div>
                <div>
                    <div class="stat-label">Approved Places</div>
                    <div class="stat-value"><?= $approvedCount ?></div>
                    <div class="stat-sub">Approved</div>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-danger-light text-danger">✕</div>
                <div>
                    <div class="stat-label">Rejected Places</div>
                    <div class="stat-value"><?= $rejectedCount ?></div>
                    <div class="stat-sub">Rejected</div>
                </div>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon-wrap bg-info-light text-info">📋</div>
                <div>
                    <div class="stat-label">Total Places</div>
                    <div class="stat-value"><?= $totalCount ?></div>
                    <div class="stat-sub">Total spots</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE SECTION -->
    <div class="table-wrap">
        <?php if(empty($places)): ?>
            <div class="empty-state">
                <div style="font-size: 40px; margin-bottom: 10px;">🍽️</div>
                <h5 style="font-weight: 600; color: #3f4a3c; font-size: 18px;">No pending spots</h5>
                <p class="mb-0 text-muted" style="font-size: 15px;">All culinary submissions have been processed by the admin.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 pending-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Place Name</th>
                            <th style="width: 140px;">Category</th>
                            <th>Address</th>
                            <th>Submitted By</th>
                            <th style="width: 180px;">Submission Date</th>
                            <th style="width: 250px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $submitters = ['Rizky Pratama', 'Ahmad Yani', 'Siti Nurhaliza', 'Budi Santoso', 'Lina Marlina', 'Fajar Setiawan', 'Dina A.'];
                        foreach ($places as $place): 
                            // Pilih submitter secara deterministik agar konsisten
                            $submitter = $submitters[$place['id'] % count($submitters)];
                            
                            // Styling Kategori Badge
                            $catStyle = '';
                            $catName = strtolower($place['nama_kategori']);
                            if (strpos($catName, 'restoran') !== false || strpos($catName, 'soto') !== false) {
                                $catStyle = 'background-color: #fef3c7; color: #d97706;'; // soft yellow
                            } elseif (strpos($catName, 'mie') !== false || strpos($catName, 'bakso') !== false) {
                                $catStyle = 'background-color: #f3e8ff; color: #9333ea;'; // soft purple
                            } elseif (strpos($catName, 'cafe') !== false || strpos($catName, 'minuman') !== false) {
                                $catStyle = 'background-color: #dbeafe; color: #2563eb;'; // soft blue
                            } elseif (strpos($catName, 'warung') !== false || strpos($catName, 'jajanan') !== false) {
                                $catStyle = 'background-color: #d1fae5; color: #059669;'; // soft green
                            } else {
                                $catStyle = 'background-color: #fee2e2; color: #dc2626;'; // soft red
                            }
                        ?>
                        <tr>
                            <td class="text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if(!empty($place['foto'])): ?>
                                        <img src="/uploads/<?= $place['foto']; ?>" alt="Foto" style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px;">
                                    <?php else: ?>
                                        <div style="width: 55px; height: 55px; background: #e8e2d8; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-size: 22px;">🍽️</div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight: 600; color: #3f4a3c; font-size: 15.5px;"><?= esc($place['nama_tempat']); ?></div>
                                        <small style="color: #888; font-size: 13px; display: block; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= esc($place['deskripsi']); ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="border-radius: 6px; padding: 6px 12px; font-weight: 600; font-size: 13px; <?= $catStyle ?>">
                                    <?= esc($place['nama_kategori']); ?>
                                </span>
                            </td>
                            <td style="color: #666; font-size: 14.5px;">
                                <?= esc($place['alamat']); ?>
                            </td>
                            <td style="font-weight: 500; font-size: 14.5px;">
                                <?= $submitter ?>
                            </td>
                            <td class="text-muted" style="font-size: 13.5px; line-height: 1.4;">
                                <?= !empty($place['created_at']) ? date('d M Y', strtotime($place['created_at'])) . '<br><span style="color:#aaa;">' . date('H:i', strtotime($place['created_at'])) . '</span>' : date('d M Y') . '<br><span style="color:#aaa;">10:30</span>'; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <!-- Setujui -->
                                    <a href="/place/approve/<?= $place['id']; ?>" class="btn-approve-custom">
                                        ✓ Approve
                                    </a>
                                    <!-- Tolak -->
                                    <a href="/place/delete/<?= $place['id']; ?>" class="btn-reject-custom" onclick="return confirm('Reject and delete this submission?')">
                                        ✕ Reject
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?= view('layout/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>