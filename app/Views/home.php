<!DOCTYPE html>
<html>
<head>
    <title>Semarang Food Explorer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f6f3ee;
            font-family: 'Poppins', sans-serif;
        }

        /* ── HERO SECTION ── */
        .hero-section {
            background-color: #fbf9f4;
            background-image: linear-gradient(to right, rgba(251, 249, 244, 1) 45%, rgba(251, 249, 244, 0.8) 65%, rgba(251, 249, 244, 0.1) 100%), url('/uploads/search_bg.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            border: 1px solid #e0d8cc;
            border-radius: 20px;
            padding: 60px 80px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            margin-bottom: 25px;
            min-height: 360px;
            display: flex;
            align-items: center;
        }
        @media (max-width: 991.98px) {
            .hero-section {
                background-image: linear-gradient(to bottom, rgba(251, 249, 244, 0.95) 55%, rgba(251, 249, 244, 0.6) 100%), url('/uploads/search_bg.jpg');
                padding: 50px 30px;
                min-height: 300px;
            }
        }
        .hero-content-wrap {
            max-width: 620px;
            width: 100%;
            position: relative;
            z-index: 2;
        }
        .hero-title {
            font-weight: 700;
            font-size: 38px;
            color: #3f4a3c;
            line-height: 1.25;
            margin-bottom: 12px;
      
        }
        .hero-subtitle {
            font-size: 15px;
            color: #555555;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .hero-search-form {
            max-width: 480px;
        }
        .search-input-group {
            background: #ffffff;
            border: 1px solid #cbbba0;
            border-radius: 12px;
            padding: 5px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .search-input {
            border: none !important;
            box-shadow: none !important;
            background: transparent;
            padding-left: 15px;
            font-size: 14px;
        }
        .btn-search {
            background: #3f4a3c !important;
            color: #f5f1e8 !important;
            border-radius: 8px !important;
            padding: 10px 24px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            transition: 0.2s;
            border: none !important;
        }
        .btn-search:hover {
            background: #2d352b !important;
            transform: translateY(-1px);
        }

        /* ── MAP CONTAINER ── */
        .map-card {
            border: 1px solid #e0d8cc;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }

        /* ── SECTION HEADER ── */
        .section-title {
            font-weight: 700;
            color: #3f4a3c;
            font-size: 20px;
            margin: 0;
        }
        .view-all-link {
            color: #3f4a3c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.15s;
        }
        .view-all-link:hover {
            color: #2d352b;
            padding-right: 5px;
        }

        /* ── CARD FOTO ── */
        .place-card {
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
            background: #ffffff;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .place-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .place-image-wrap {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
        }
        .place-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .place-card-img-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #e8e2d8, #d6cbb8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #a0957e;
        }
        .category-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #ffffff;
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 11px;
            font-weight: 600;
            color: #3f4a3c;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            z-index: 5;
        }

        /* ── CARD BODY & BUTTONS ── */
        .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .place-title {
            color: #3f4a3c;
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 17px;
        }
        .place-rating {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .place-address {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.4;
        }
        .btn-card-action {
            display: block;
            text-align: center;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-main-card {
            background: #3f4a3c;
            color: #f5f1e8;
            border: none;
        }
        .btn-main-card:hover {
            background: #2d352b;
            color: #f5f1e8;
        }
        .btn-secondary-card {
            background: #d6cbb8;
            color: #3f4a3c;
        }
        .btn-secondary-card:hover {
            background: #c7bba6;
            color: #3f4a3c;
        }
        .btn-danger-card {
            background: #e6c8c8;
            color: #a33f3f;
        }
        .btn-danger-card:hover {
            background: #dba2a2;
            color: #a33f3f;
        }

        /* SEARCH FOCUS GREEN (REMOVE BLUE) */
        .form-control:focus {
            border-color: #cbbba0 !important;
            box-shadow: none !important;
        }
    </style>
</head>

<body>
<?= view('layout/navbar'); ?>

<div class="container-fluid px-4 px-md-5" style="flex:1; padding-top:30px; padding-bottom:50px;">

    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert"
    style="
        border-radius:12px;
        border:none;
        background:#d8f3dc;
        color:#2d6a4f;
    ">
        <?= session()->getFlashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- HERO SECTION -->
    <div class="hero-section">
        <div class="hero-content-wrap">
            <h1 class="hero-title">Discover the Best Culinary Spots in Semarang</h1>
            <p class="hero-subtitle">Explore various culinary spots in Semarang and read reviews from visitors</p>
            
            <form method="get" action="/" class="hero-search-form">
                <div class="input-group search-input-group">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control search-input"
                        style="border: none;"
                        placeholder="Search for food places..."
                        value="<?= esc($keyword ?? '') ?>">
                    <button type="submit" class="btn btn-search">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MAP CARD -->
    <div class="map-card">
        <div id="map" style="height: 350px;"></div>
    </div>

    

    <!-- LIST -->
    <div class="row">
    <?php if(empty($places)): ?>
        <div class="col-12">
            <div class="text-center py-5" style="background: #ffffff; border-radius: 16px; border: 1px solid #e0d8cc;">
                <h4 style="color:#3f4a3c;font-weight:600;">No places found</h4>
                <p style="color:#777;">We couldn't find any food places matching your search. Try using another keyword.</p>
                <a href="/" class="btn-card-action btn-main-card d-inline-block" style="width: auto; padding: 10px 24px;">
                    View All Places
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($places as $place): ?>
            <?php 
                $reviews = $place['reviews'] ?? [];
                $reviewCount = count($reviews);
                $averageRating = 0;
                if ($reviewCount > 0) {
                    $totalRating = array_sum(array_column($reviews, 'rating'));
                    $averageRating = round($totalRating / $reviewCount, 1);
                }
            ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="place-card">
                    <div class="place-image-wrap">
                        <span class="category-badge"><?= esc($place['nama_kategori']); ?></span>
                        <?php if (!empty($place['foto'])): ?>
                            <img
                                src="/uploads/<?= $place['foto']; ?>"
                                alt="<?= esc($place['nama_tempat']); ?>"
                                class="place-card-img">
                        <?php else: ?>
                            <div class="place-card-img-placeholder">🍽️</div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h4 class="place-title"><?= esc($place['nama_tempat']); ?></h4>
                        <div class="place-rating">
                            <span style="color: #f4b400;">★</span>
                            <strong><?= $averageRating > 0 ? number_format($averageRating, 1) : '0.0' ?></strong>
                            <span style="color: #999;">
                            (<?= $reviewCount ?> <?= $reviewCount == 1 ? 'review' : 'reviews' ?>)
                        </span>
                        </div>
                        <p class="place-address">
                            📍 <?= strlen($place['alamat']) > 60 ? esc(substr($place['alamat'], 0, 57)) . '...' : esc($place['alamat']); ?>
                        </p>
                        
                        <div class="mt-auto">
                            <?php if(!session()->get('logged_in')): ?>
                                <a href="/place/detail/<?= $place['id']; ?>" class="btn-card-action btn-main-card">Detail</a>
                            <?php elseif(session()->get('role') == 'admin'): ?>
                                <a href="/place/detail/<?= $place['id']; ?>" class="btn-card-action btn-main-card mb-2">Detail</a>
                                <div class="d-flex gap-2">
                                    <a href="/place/edit/<?= $place['id']; ?>" class="btn-card-action btn-secondary-card flex-grow-1">Edit</a>
                                    <a href="/place/delete/<?= $place['id']; ?>" class="btn-card-action btn-danger-card flex-grow-1" onclick="return confirm('Delete this place?')">Delete</a>
                                </div>
                            <?php else: ?>
                                <a href="/place/detail/<?= $place['id']; ?>" class="btn-card-action btn-main-card">Detail</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</div>

<script>
var map = L.map('map').setView([-6.982, 110.409], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

<?php foreach ($places as $place): ?>
    L.marker([
        <?= $place['latitude'] ?? -6.982; ?>,
        <?= $place['longitude'] ?? 110.409; ?>
    ])
    .addTo(map)
    .bindPopup(`
        <b><?= addslashes(esc($place['nama_tempat'])); ?></b><br>
        <?= addslashes(esc($place['alamat'])); ?>
    `);
<?php endforeach; ?>
</script>

<?= view('layout/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>