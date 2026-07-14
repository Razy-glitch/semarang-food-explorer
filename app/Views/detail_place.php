<!DOCTYPE html>
<html>
<head>
    <title>Detail Place</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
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

        /* ── BACK BUTTON ── */
        .btn-back-link {
            color: #3f4a3c;
            text-decoration: none;
            font-weight: 600;
            font-size: 20px;
            display: inline-flex;
            align-items: center;
            transition: 0.2s;
            margin-bottom: 25px;
        }
        .btn-back-link:hover {
            color: #2d352b;
            transform: translateX(-4px);
        }

        /* ── CARD DETAIL ── */
        .card-detail {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            border: 1px solid #e8e2d8;
            padding: 30px;
            margin-bottom: 30px;
        }

        .detail-place-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e8e2d8;
        }

        .detail-place-img-placeholder {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #e8e2d8, #d6cbb8);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #a0957e;
        }

        .category-badge-detail {
            display: inline-block;
            background: #fef3c7;
            color: #d97706;
            font-weight: 600;
            font-size: 11px;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .detail-title {
            font-weight: 700;
            color: #3f4a3c;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .detail-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .detail-desc {
            color: #555555;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .detail-address-wrap {
            font-size: 13.5px;
            color: #666666;
            font-weight: 500;
        }

        /* ── ADMIN ACTIONS ── */
        .btn-admin-edit {
            background: #faf8f5;
            color: #3f4a3c;
            border: 1px solid #cbbba0;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-admin-edit:hover {
            background: #3f4a3c;
            color: #f5f1e8;
            border-color: #3f4a3c;
        }
        .btn-admin-delete {
            background: #faf5f5;
            color: #b55b5b;
            border: 1px solid #eccbc8;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-admin-delete:hover {
            background: #b55b5b;
            color: #ffffff;
            border-color: #b55b5b;
        }
        .admin-status-label {
            font-size: 14px;
            color: #777777;
            font-weight: 500;
            margin-right: 8px;
        }

        /* ── REVIEW CARD ── */
        .review-card-custom {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e8e2d8;
            box-shadow: 0 4px 10px rgba(0,0,0,0.01);
            height: 100%;
        }
        .review-card-stars {
            font-size: 14px;
        }
        .review-card-date {
            font-size: 12.5px;
            color: #999999;
        }
        .review-card-comment {
            font-size: 14px;
            color: #555555;
            line-height: 1.5;
        }

        /* ── GUEST BANNER ── */
        .guest-banner-card {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.01);
        }
        .guest-banner-icon {
            width: 48px;
            height: 48px;
            background: #fef3c7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .btn-nav-action {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }
        .btn-nav-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
            opacity: 0.9;
        }

        /* ── REVIEW FORM CARD ── */
        .review-form-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 24px;
            border: 1px solid #e8e2d8;
            box-shadow: 0 4px 12px rgba(0,0,0,0.01);
        }
        .btn-search {
            background: #3f4a3c !important;
            color: #f5f1e8 !important;
            border-radius: 8px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            transition: 0.2s;
            border: none !important;
        }
        .btn-search:hover {
            background: #2d352b !important;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

<?= view('layout/navbar'); ?>

<div class="container-fluid px-4 px-md-5 page-wrap">

    <div>
        <a href="/" class="btn-back-link">
            ← Back to places
        </a>
    </div>

    <!-- MAIN DETAIL CARD -->
    <div class="card-detail">
        <div class="row">
            <!-- Col 1: Foto -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <?php if (!empty($place['foto'])): ?>
                    <img src="/uploads/<?= $place['foto']; ?>" alt="<?= esc($place['nama_tempat']); ?>" class="detail-place-img">
                <?php else: ?>
                    <div class="detail-place-img-placeholder">🍽️</div>
                <?php endif; ?>
            </div>
            
            <!-- Col 2: Info Detail -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <span class="category-badge-detail"><?= esc($place['nama_kategori']); ?></span>
                <h2 class="detail-title"><?= esc($place['nama_tempat']); ?></h2>
                
                <?php
                $reviewCount = count($reviews);
                $averageRating = 0;
                if ($reviewCount > 0) {
                    $totalRating = array_sum(array_column($reviews, 'rating'));
                    $averageRating = round($totalRating / $reviewCount, 1);
                }
                ?>
                <div class="detail-rating">
                    <span style="color: #f4b400;">★</span>
                    <strong><?= $averageRating > 0 ? number_format($averageRating, 1) : '0.0' ?></strong>
                    <span class="text-muted">(<?= $reviewCount ?> reviews)</span>
                </div>
                
                <p class="detail-desc"><?= esc($place['deskripsi']); ?></p>
                
                <div class="detail-address-wrap">
                    📍 <?= esc($place['alamat']); ?>
                </div>
            </div>
            
            <!-- Col 3: Map -->
            <div class="col-lg-4">
                <div id="map" style="height: 100%; min-height: 250px; border-radius: 12px; overflow: hidden; border: 1px solid #e0d8cc;"></div>
            </div>
        </div>

        <!-- ADMIN CONTROLS -->
        <?php if (session()->get('logged_in') && session()->get('role') == 'admin'): ?>
            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <span class="admin-status-label">Place Status:</span>
                    <span class="badge bg-success-light text-success" style="font-size: 13.5px; padding: 6px 12px; border-radius: 6px; font-weight: 600;">
                        <?= ucfirst(esc($place['status'])) ?>
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <a href="/place/edit/<?= $place['id'] ?>" class="btn-admin-edit">
                        ✏️ Edit Place
                    </a>
                    <a href="/place/delete/<?= $place['id'] ?>" class="btn-admin-delete" onclick="return confirm('Delete this place?')">
                        🗑️ Delete Place
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- REVIEWS & FORM SECTION -->
    <?php if(session()->get('logged_in')): ?>
        <!-- USER / ADMIN LOGGED IN: CAN SEE REVIEWS AND SUBMIT REVIEW -->
        <div class="reviews-section">
            <h4 style="font-weight: 700; color: #3f4a3c; margin-bottom: 20px;">
                Reviews (<?= $reviewCount ?>)
            </h4>
            
            <div class="row">
                <?php if(!empty($reviews)): ?>
                    <?php foreach($reviews as $review): ?>
                        <div class="col-md-4 mb-3">
                            <div class="review-card-custom">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div style="font-weight: 600; color: #3f4a3c; font-size: 14px;">
                                        <?= esc($review['nama']); ?>
                                    </div>
                                    <div class="review-card-stars">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                            <span style="color: <?= $i <= $review['rating'] ? '#f4b400' : '#d6cbb8' ?>;">★</span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="review-card-date mb-2">
                                    <?= !empty($review['created_at']) ? date('d M Y', strtotime($review['created_at'])) : '12 May 2024'; ?>
                                </div>
                                <div class="review-card-comment">
                                    "<?= esc($review['komentar']); ?>"
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 mb-3">
                        <p class="text-muted">No reviews for this place yet. Be the first to leave a review!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- REVIEW FORM CARD -->
        <div class="review-form-card mt-3">
            <h5 style="font-weight: 700; color: #3f4a3c; margin-bottom: 20px;">Write Your Review</h5>
            <form action="/place/review/<?= $place['id']; ?>" method="post">
                <div class="row align-items-end">
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="form-label" style="font-weight: 500; font-size: 13.5px; color: #3f4a3c;">Rating</label>
                        <select name="rating" class="form-select" required style="border-radius: 8px; border: 1px solid #cbbba0; font-size: 14px; padding: 10px;">
                            <option value="" disabled selected>Select rating</option>
                            <option value="5">⭐⭐⭐⭐⭐ 5 - Excellent</option>
                            <option value="4">⭐⭐⭐⭐ 4 - Good</option>
                            <option value="3">⭐⭐⭐ 3 - Average</option>
                            <option value="2">⭐⭐ 2 - Poor</option>
                            <option value="1">⭐ 1 - Very Bad</option>
                        </select>
                    </div>
                    <div class="col-md-7 mb-3 mb-md-0">
                        <label class="form-label" style="font-weight: 500; font-size: 13.5px; color: #3f4a3c;">Comment</label>
                        <textarea name="komentar" class="form-control" placeholder="Write your comment..." required style="border-radius: 8px; border: 1px solid #cbbba0; font-size: 14px; height: 45px; resize: none; padding: 10px;"></textarea>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-search w-100" style="padding: 11px 0 !important; font-size: 14px !important;">
                            Submit Review
                        </button>
                    </div>
                </div>
            </form>
        </div>

    <?php else: ?>
        <!-- GUEST NOT LOGGED IN: BLOCK REVIEWS AND SHOW LOGIN BANNER -->
        <div class="guest-banner-card mt-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="guest-banner-icon">💡</div>
                    <div>
                        <div style="font-weight: 700; color: #3f4a3c; font-size: 15px;">Want to see & write reviews?</div>
                        <div style="color: #666; font-size: 13.5px;">Please login first to view and write reviews.</div>
                    </div>
                </div>
                <a href="/login" class="btn-nav-action" style="background: #3f4a3c; color: #f5f1e8; padding: 10px 30px;">
                    Login
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?= view('layout/footer'); ?>

<script>
var map = L.map('map').setView([
    <?= $place['latitude']; ?>,
    <?= $place['longitude']; ?>
], 16);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

L.marker([
    <?= $place['latitude']; ?>,
    <?= $place['longitude']; ?>
]).addTo(map)
.bindPopup(`
    <b><?= esc($place['nama_tempat']); ?></b><br>
    <?= esc($place['alamat']); ?>
`)
.openPopup();
</script>

</body>
</html>