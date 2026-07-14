<!DOCTYPE html>
<html>
<head>
    <title>Edit Culinary Place</title>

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

        .card-form {
            width: 100%;
            background: #fff;
            border: 1px solid #e8e2d8;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            padding: 40px;
        }

        h1 {
            color: #3f4a3c;
            font-weight: 700;
            font-size: 30px;
            margin-bottom: 4px;
            text-align: center;
        }

        .subtitle {
            font-size: 16px;
            color: #777;
            margin-bottom: 30px;
            text-align: center;
        }

        label {
            font-size: 15px;
            font-weight: 600;
            color: #3f4a3c;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            font-size: 15px;
            border: 1px solid #cbbba0;
            padding: 12px 16px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3f4a3c !important;
            box-shadow: 0 0 0 0.15rem rgba(63,74,60,0.15) !important;
        }

        textarea {
            resize: none;
            height: 100px;
        }

        .btn-main {
            background: #3f4a3c;
            color: #f5f1e8;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 15.5px;
            font-weight: 600;
            transition: .2s;
            box-shadow: 0 3px 8px rgba(0,0,0,.08);
        }

        .btn-main:hover {
            background: #2d352b;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,.12);
            color: #f5f1e8;
        }

        .btn-cancel {
            background: #ffffff;
            color: #777777;
            border: 1px solid #cbbba0;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15.5px;
            font-weight: 500;
            transition: 0.2s;
            display: inline-block;
            text-align: center;
        }

        .btn-cancel:hover {
            background: #faf8f5;
            color: #555555;
            border-color: #3f4a3c;
        }

        /* ── Foto Upload ── */
        .foto-upload-wrap {
            border: 2px dashed #cbbba0;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: #faf8f5;
            position: relative;
        }
        .foto-upload-wrap:hover {
            border-color: #3f4a3c;
            background: #f0ede8;
        }
        .foto-upload-wrap input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .foto-upload-icon {
            font-size: 32px;
            margin-bottom: 8px;
            color: #3f4a3c;
        }
        .foto-upload-text {
            font-size: 15px;
            color: #666;
            line-height: 1.4;
        }
        .foto-upload-text strong {
            color: #3f4a3c;
        }
        .foto-current {
            display: block;
            border-radius: 10px;
            max-height: 160px;
            object-fit: cover;
            border: 1px solid #e0d8cc;
            margin-bottom: 12px;
        }
        #fotoPreview {
            display: none;
            margin-top: 12px;
            border-radius: 10px;
            max-height: 200px;
            width: 100%;
            object-fit: cover;
            border: 1px solid #e0d8cc;
        }
    </style>
</head>

<body>

<?= view('layout/navbar'); ?>

<div class="container-fluid px-4 px-md-5 page-wrap">

    <div>
        <a href="javascript:history.back()" class="btn-back-link">
            ← Back to Places
        </a>
    </div>

    <div class="card-form">
        <form action="/place/update/<?= $place['id']; ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- LEFT COLUMN: FORM FIELDS -->
                <div class="col-lg-7">
                    <h1>Edit Culinary Place</h1>
                    <div class="subtitle">Update the information about this culinary spot</div>

                    <!-- Nama Tempat -->
                    <div class="mb-3">
                        <label>Place Name <span class="text-danger">*</span></label>
                        <input type="text" name="nama_tempat" class="form-control" placeholder="Enter place name" value="<?= esc($place['nama_tempat']); ?>" required>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label>Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id']; ?>" <?= $category['id'] == $place['category_id'] ? 'selected' : ''; ?>>
                                    <?= esc($category['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">
                        <label>Address <span class="text-danger">*</span></label>
                        <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Enter address" value="<?= esc($place['alamat']); ?>" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label>Description <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" placeholder="Tell us about this place..." required><?= esc($place['deskripsi']); ?></textarea>
                    </div>

                    <!-- Cari Lokasi di Peta -->
                    <div class="mb-3">
                        <label>Find Location on Map <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" id="alamat_search" class="form-control" placeholder="Enter an address to search location" value="<?= esc($place['alamat']); ?>">
                            <button type="button" id="findLocation" class="btn-main" style="border-radius: 0 8px 8px 0 !important; box-shadow: none;">
                                Search on Map
                            </button>
                        </div>
                    </div>

                    <!-- Lokasi (Pilih di Peta) -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <label>Latitude <span class="text-danger">*</span></label>
                            <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" value="<?= esc($place['latitude']); ?>" readonly required>
                        </div>
                        <div class="col-6">
                            <label>Longitude <span class="text-danger">*</span></label>
                            <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" value="<?= esc($place['longitude']); ?>" readonly required>
                        </div>
                    </div>

                    <!-- Foto Tempat -->
                    <div class="mb-4">
                        <label>Place Photo <span class="text-muted">(Leave empty if you do not want to change)</span></label>
                        
                        <?php if (!empty($place['foto'])): ?>
                            <div class="mb-2">
                                <span class="d-block mb-1 text-muted" style="font-size: 11px;">Current Photo:</span>
                                <img src="/uploads/<?= $place['foto']; ?>" alt="Foto Saat Ini" class="foto-current">
                            </div>
                        <?php endif; ?>

                        <div class="foto-upload-wrap" id="fotoDropArea">
                            <input type="file" name="foto" id="fotoInput" accept="image/*">
                            <div class="foto-upload-icon">📤</div>
                            <div class="foto-upload-text">
                                <strong>Click to upload a new photo</strong><br>
                                <span style="font-size:11px; color:#888;">Formats: JPG, PNG, WEBP. Max 2MB</span>
                            </div>
                        </div>
                        <img id="fotoPreview" src="" alt="Preview foto baru">
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-3 justify-content-start">
                        <a href="javascript:history.back()" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-main">Update Place</button>
                    </div>
                </div>

                <!-- RIGHT COLUMN: MAP -->
                <div class="col-lg-5 ps-lg-4 mt-4 mt-lg-0">
                    <div style="position: sticky; top: 90px;">
                        <label class="mb-2">Lokasi di Peta</label>
                        <div id="map" style="height: 520px; border-radius: 12px; overflow: hidden; border: 1px solid #e0d8cc;"></div>
                    </div>
                </div>
            </div>
        </form>
    </div>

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

var marker;
marker = L.marker([
    <?= $place['latitude']; ?>,
    <?= $place['longitude']; ?>
]).addTo(map)
.bindPopup(`
    <b><?= addslashes(esc($place['nama_tempat'])); ?></b><br>
    <?= addslashes(esc($place['alamat'])); ?>
`)
.openPopup();

// Klik di peta untuk menaruh marker dan set koordinat
map.on('click', function(e) {
    var lat = e.latlng.lat.toFixed(7);
    var lon = e.latlng.lng.toFixed(7);

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lon;

    if (marker) {
        map.removeLayer(marker);
    }
    marker = L.marker([lat, lon]).addTo(map);
});

// Cari lokasi di peta
document.getElementById("findLocation").addEventListener("click", function() {
    let alamat = document.getElementById("alamat_search").value;

    if (alamat == "") {
        alert("Masukkan alamat pencarian terlebih dahulu.");
        return;
    }

    fetch("https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=" + encodeURIComponent(alamat))
    .then(response => response.json())
    .then(data => {
        if (data.length == 0) {
            alert("Lokasi tidak ditemukan.");
            return;
        }

        let lat = data[0].lat;
        let lon = data[0].lon;

        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lon;

        map.setView([lat, lon], 17);

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lon]).addTo(map)
        .bindPopup(alamat)
        .openPopup();
    });
});

// Preview foto baru
document.getElementById('fotoInput').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('fotoPreview');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>