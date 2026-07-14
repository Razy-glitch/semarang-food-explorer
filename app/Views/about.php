<!DOCTYPE html>
<html>
<head>
    <title>Tentang Website — Semarang Food Explorer</title>
    <meta name="description" content="Semarang Food Explorer adalah platform kuliner terbaik untuk menemukan, menjelajahi, dan berbagi informasi tempat makan di Kota Semarang.">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f6f3ee;
            font-family: 'Poppins', sans-serif;
            color: #3f4a3c;
        }

        .page-wrap {
            flex: 1;
            padding-top: 30px;
            padding-bottom: 60px;
        }

        /* ── SECTION LABEL ── */
        .section-eyebrow {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #3f4a3c;
            text-transform: uppercase;
            display: inline-block;
            padding: 5px 14px;
            background: rgba(63,74,60,0.09);
            border-radius: 20px;
            margin-bottom: 14px;
        }

        /* ── HERO SECTION ── */
        .hero-section {
            background: #ffffff;
            border: 1px solid #e8e2d8;
            border-radius: 24px;
            padding: 50px 55px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(63,74,60,0.06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-title {
            font-size: 40px;
            font-weight: 800;
            color: #3f4a3c;
            line-height: 1.15;
            margin-bottom: 8px;
        }

        .hero-tagline {
            font-size: 18px;
            font-weight: 600;
            color: #7a9a72;
            margin-bottom: 18px;
        }

        .hero-desc {
            color: #5a5a5a;
            font-size: 16px;
            line-height: 1.85;
            max-width: 520px;
        }

        .hero-illustration {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 18px;
        }

        /* ── SECTION TITLE ── */
        .section-title {
            font-size: 26px;
            font-weight: 700;
            color: #3f4a3c;
            margin-bottom: 6px;
        }

        .section-desc {
            color: #777;
            font-size: 16px;
            margin-bottom: 32px;
        }

        /* ── FITUR CARDS ── */
        .fitur-card {
            background: #ffffff;
            border: 1px solid #e8e2d8;
            border-radius: 16px;
            padding: 24px 22px;
            height: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .fitur-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.06);
        }

        .fitur-icon {
            font-size: 32px;
            margin-bottom: 12px;
            display: block;
        }

        .fitur-title {
            font-size: 16.5px;
            font-weight: 700;
            color: #3f4a3c;
            margin-bottom: 8px;
        }

        .fitur-desc {
            font-size: 14.5px;
            color: #888;
            line-height: 1.65;
            margin: 0;
        }

        /* ── TEKNOLOGI SECTION ── */
        .tech-section {
            background: #3f4a3c;
            border-radius: 20px;
            padding: 36px 45px;
            margin-bottom: 30px;
        }

        .tech-section .section-title {
            color: #fff;
        }

        .tech-section .section-desc {
            color: rgba(255,255,255,0.6);
        }

        .tech-badge {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 18px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }

        .tech-badge:hover {
            background: rgba(255,255,255,0.18);
            transform: translateY(-3px);
        }

        .tech-badge .tech-emoji {
            font-size: 26px;
        }

        .tech-badge .tech-name {
            font-size: 14.5px;
            font-weight: 600;
            color: #ffffff;
        }

        /* ── TUJUAN SECTION ── */
        .tujuan-section {
            background: #ffffff;
            border: 1px solid #e8e2d8;
            border-radius: 24px;
            padding: 40px 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }

        .tujuan-main-desc {
            font-size: 16px;
            color: #555;
            line-height: 1.85;
            margin-bottom: 32px;
        }

        .tujuan-card {
            text-align: center;
            padding: 10px 10px;
        }

        .tujuan-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: #f0ede8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 14px;
        }

        .tujuan-title {
            font-size: 16.5px;
            font-weight: 700;
            color: #3f4a3c;
            margin-bottom: 6px;
        }

        .tujuan-desc {
            font-size: 14.5px;
            color: #888;
            line-height: 1.6;
        }

        /* Phone mockup on left in tujuan */
        .tujuan-phone-area {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
        }

        .phone-mock {
            background: #3f4a3c;
            border-radius: 22px;
            padding: 12px;
            width: 120px;
            box-shadow: 0 12px 30px rgba(63,74,60,0.25);
        }

        .phone-inner {
            background: #f6f3ee;
            border-radius: 14px;
            padding: 12px 8px;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .phone-bar {
            height: 8px;
            border-radius: 4px;
            background: #d6cbb8;
        }

        .phone-bar.green { background: #3f4a3c; width: 60%; }
        .phone-bar.short { width: 40%; }

        .rating-badge-demo {
            background: #3f4a3c;
            color: #fff;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
        }
    </style>
</head>

<body>

<?= view('layout/navbar'); ?>

<div class="container-fluid px-4 px-md-5 page-wrap">

    <!-- ── HERO SECTION ── -->
    <div class="hero-section mb-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="section-eyebrow">Tentang Website</span>
                <h1 class="hero-title">Semarang Food Explorer</h1>
                <div class="hero-tagline">Temukan, Jelajahi, Nikmati.</div>
                <p class="hero-desc" style="text-align: justify;">
                    Semarang Food Explorer merupakan website yang membantu pengguna menemukan berbagai tempat kuliner terbaik di Kota Semarang. Pengguna dapat melihat informasi tempat makan, lokasi pada peta, membaca ulasan dari pengguna lain, serta membagikan pengalaman kuliner melalui fitur review.
                </p>
            </div>
<div class="col-lg-5 text-center">
    <img
        src="<?= base_url('uploads/search_bg.jpg') ?>"
        alt="Semarang Food Explorer"
        class="hero-illustration"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
    <div style="display:none; height:240px; background:#f0ede8; border-radius:18px; align-items:center; justify-content:center; font-size:60px;">🍜</div>
</div>
        </div>
    </div>

    <!-- ── FITUR UTAMA ── -->
    <div class="mb-4">
        <div class="text-center mb-4">
            
            <h2 class="section-title">Fitur Utama</h2>
            <p class="section-desc">Segala kebutuhan kuliner Semarang dalam satu platform yang mudah digunakan.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">📋</span>
                    <div class="fitur-title">Melihat daftar tempat kuliner</div>
                    <p class="fitur-desc">Jelajahi ratusan tempat kuliner terbaik di Semarang dengan tampilan yang menarik dan informatif.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">🔍</span>
                    <div class="fitur-title">Mencari tempat berdasarkan kata kunci</div>
                    <p class="fitur-desc">Temukan tempat kuliner impianmu dengan mudah menggunakan fitur pencarian berdasarkan nama atau kategori.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">🗺️</span>
                    <div class="fitur-title">Menampilkan lokasi menggunakan peta interaktif</div>
                    <p class="fitur-desc">Lihat letak tepat lokasi kuliner di peta dan mudah dinavigasi ke tujuan yang kamu inginkan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">➕</span>
                    <div class="fitur-title">Menambahkan tempat kuliner baru</div>
                    <p class="fitur-desc">Kontribusi dengan menambahkan tempat kuliner baru yang belum terdaftar agar semakin banyak orang tahu.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">⭐</span>
                    <div class="fitur-title">Memberikan rating dan ulasan</div>
                    <p class="fitur-desc">Bagikan pengalamanmu dengan memberikan rating dan ulasan jujur untuk membantu pengguna lainnya memilih tempat yang pas.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="fitur-card">
                    <span class="fitur-icon">🛡️</span>
                    <div class="fitur-title">Sistem persetujuan admin</div>
                    <p class="fitur-desc">Setiap pengajuan tempat kuliner akan diverifikasi oleh admin untuk memastikan informasi yang ditampilkan akurat dan terpercaya.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── TEKNOLOGI YANG DIGUNAKAN ── -->
    <div class="tech-section mb-4">
        <div class="text-center mb-4">
            <h2 class="section-title">Teknologi yang Digunakan</h2>
            <p class="section-desc">Dibangun dengan teknologi modern yang handal dan terpercaya.</p>
        </div>
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="tech-badge">
                    <span class="tech-emoji">🔥</span>
                    <span class="tech-name">CodeIgniter 4</span>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="tech-badge">
                    <span class="tech-emoji">🅱️</span>
                    <span class="tech-name">Bootstrap 5</span>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="tech-badge">
                    <span class="tech-emoji">🗄️</span>
                    <span class="tech-name">MySQL</span>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="tech-badge">
                    <span class="tech-emoji">🌿</span>
                    <span class="tech-name">Leaflet.js</span>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="tech-badge">
                    <span class="tech-emoji">📍</span>
                    <span class="tech-name">OpenStreetMap</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── TUJUAN WEBSITE ── -->
    <div class="tujuan-section">
        <div class="row align-items-start gy-4">
            <!-- Left: Phone mock + main desc -->
            <div class="col-lg-5">
                
                <h2 class="section-title mb-3">Tujuan Website</h2>
                <p class="tujuan-main-desc" style="text-align: justify;">
                    Website ini dibuat untuk memudahkan mahasiswa, masyarakat, maupun wisatawan dalam menemukan rekomendasi kuliner di Kota Semarang secara cepat, sekaligus menjadi media berbagi informasi mengenai tempat makan yang menarik untuk dikunjungi.
                </p>

                <!-- Phone mockup -->
                <div class="d-flex align-items-center gap-3">
                    <div class="phone-mock">
                        <div class="phone-inner">
                            <div class="phone-bar green"></div>
                            <div class="phone-bar"></div>
                            <div class="phone-bar short"></div>
                            <div class="phone-bar"></div>
                            <div class="phone-bar short" style="width:50%;"></div>
                            <div class="rating-badge-demo">★ 4.8</div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:13px; font-weight:600; color:#3f4a3c;">Mudah Diakses</div>
                        <div style="font-size:11.5px; color:#888; max-width:180px;">Temukan kuliner favoritmu kapan saja dan di mana saja.</div>
                    </div>
                </div>
            </div>

            <!-- Right: 3 tujuan cards -->
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="tujuan-card">
                            <div class="tujuan-icon-wrap">🔎</div>
                            <div class="tujuan-title">Memudahkan Pencarian</div>
                            <p class="tujuan-desc">Membantu pengguna menemukan tempat makan terbaik di Semarang dengan cepat dan tepat.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="tujuan-card">
                            <div class="tujuan-icon-wrap">💬</div>
                            <div class="tujuan-title">Berbagi Informasi</div>
                            <p class="tujuan-desc">Media berbagi informasi dan pengalaman kuliner antar pengguna di seluruh Semarang.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="tujuan-card">
                            <div class="tujuan-icon-wrap">🌐</div>
                            <div class="tujuan-title">Dukung Kuliner Lokal</div>
                            <p class="tujuan-desc">Memperkenalkan dan mempromosikan kuliner lokal khas Semarang kepada khalayak yang lebih luas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= view('layout/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>