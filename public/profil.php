<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Profil Sekolah - SDN 5 Mamben Daya';
$page_heading = 'Profil Sekolah';
include 'header.php';

$profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();
?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-8">
                <h2><?php echo htmlspecialchars($profil['nama']); ?></h2>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Dasar</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>NPSN:</strong> <?php echo htmlspecialchars($profil['npsn']); ?></p>
                        <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($profil['alamat'])); ?></p>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($profil['telepon']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($profil['email']); ?></p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Visi</h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($profil['visi'])); ?></p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Misi</h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($profil['misi'])); ?></p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i>Lokasi Sekolah</h5>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div id="map-profil" style="width: 100%; height: 400px; border-radius: 0 0 8px 8px;"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header">
                        <h5 class="mb-0">Menu Cepat</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="fasilitas.php" class="list-group-item list-group-item-action">Sarana & Prasarana</a>
                        <a href="ekstrakurikuler.php" class="list-group-item list-group-item-action">Ekstrakurikuler</a>
                        <a href="galeri.php" class="list-group-item list-group-item-action">Galeri</a>
                        <a href="berita.php" class="list-group-item list-group-item-action">Berita</a>
                        <a href="kontak.php" class="list-group-item list-group-item-action">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="../assets/lib/leaflet/leaflet.min.css" />
    <script src="../assets/lib/leaflet/leaflet.min.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
        // Initialize map for profil page
        const schoolLat = <?php echo floatval($profil['latitude'] ?? -8.7333); ?>;
        const schoolLng = <?php echo floatval($profil['longitude'] ?? 116.5667); ?>;
        const schoolName = "<?php echo htmlspecialchars($profil['nama']); ?>";
        const schoolAddress = "<?php echo htmlspecialchars($profil['alamat']); ?>";
        const schoolTelepon = "<?php echo htmlspecialchars($profil['telepon']); ?>";
        const schoolEmail = "<?php echo htmlspecialchars($profil['email']); ?>";
        
        const mapProfil = L.map('map-profil').setView([schoolLat, schoolLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(mapProfil);
        
        const markerProfil = L.marker([schoolLat, schoolLng], {
            icon: L.icon({
                iconUrl: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMiIgaGVpZ2h0PSIzMiIgdmlld0JveD0iMCAwIDI0IDI0Ij48Y2lyY2xlIGN4PSIxMiIgY3k9IjEyIiByPSIxMCIgZmlsbD0iIzE0M0Q2MCIgb3BhY2l0eT0iMC4yIi8+PHBhdGggZD0iTTEyIDJDNi40OCAyIDIgNi40OCAyIDEyYzAgNC40MSAzLjA1IDguMTQgNyA5Ljc3VjIyaDZ2LTIuMjNjMy45NS0xLjYzIDctNS4zNiA3LTkuNzdDMTkgNi40OCAxNC41MiAyIDEyIDJ6bTAgNGMtMS4xIDAtMiAuOS0yIDJzLjkgMiAyIDIgMi0uOSAyLTItLjkgMi0yIDJ6TTEyIDE4Yy0yLjIxIDAtNC0xLjc5LTQtNHMxLjc5LTQgNC00IDQgMS43OSA0IDQtMS43OSA0LTQgNHoiIGZpbGw9IiMxNDNENjAiLz48L3N2Zz4=',
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            })
        }).addTo(mapProfil);
        
        markerProfil.bindPopup(`
            <div style="min-width: 280px; font-family: 'Segoe UI', sans-serif;">
                <strong style="color: #143D60; font-size: 1.15rem; display: block; margin-bottom: 8px;">${schoolName}</strong>
                <small style="color: #666; display: block; margin-bottom: 10px;">${schoolAddress}</small>
                <hr style="margin: 8px 0; border: none; border-top: 1px solid #ddd;">
                <div style="font-size: 0.9rem; color: #666;">
                    <p style="margin: 5px 0;"><i class="fas fa-map-marker-alt" style="color: #143D60; margin-right: 8px;"></i>
                        <strong>${schoolLat.toFixed(4)}, ${schoolLng.toFixed(4)}</strong>
                    </p>
                    <p style="margin: 5px 0;"><i class="fas fa-phone" style="color: #EB5B00; margin-right: 8px;"></i>${schoolTelepon}</p>
                    <p style="margin: 5px 0;"><i class="fas fa-envelope" style="color: #A0C878; margin-right: 8px;"></i>${schoolEmail}</p>
                </div>
            </div>
        `, {
            maxWidth: 320
        });
        
        markerProfil.openPopup();
    </script>
    <link rel="stylesheet" href="../assets/lib/leaflet/leaflet.min.css" />
    <script src="../assets/lib/leaflet/leaflet.min.js"></script>
</head>
<body>
    <div id="map" style="height: 400px; margin-top: 40px;"></div>

<?php include 'footer.php'; ?>
