<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$page_title = 'Dashboard';
$page_breadcrumb = 'Home / Dashboard';

$jumlah_berita = $pdo->query('SELECT COUNT(*) as total FROM berita')->fetch()['total'];
$jumlah_galeri = $pdo->query('SELECT COUNT(*) as total FROM galeri')->fetch()['total'];
$jumlah_fasilitas = $pdo->query('SELECT COUNT(*) as total FROM fasilitas')->fetch()['total'];
$jumlah_eks = $pdo->query('SELECT COUNT(*) as total FROM ekstrakurikuler')->fetch()['total'];

// Get school profile for maps
$profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();
$schoolLat = $profil['latitude'] ?? -8.7333;
$schoolLng = $profil['longitude'] ?? 116.5667;

include 'header.php';
?>

<div class="content-header" style="margin-bottom: 20px; padding: 15px 0;">
    <h1 class="content-title" style="margin: 0 0 5px 0; font-size: 28px;">Welcome Back</h1>
    <p class="content-subtitle" style="margin: 0; font-size: 13px;">Kelola konten dan administrasi website sekolah Anda</p>
</div>

<!-- STATISTICS GRID -->
<div style="margin-bottom: 15px;">
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin: 0;">
        <div style="flex: 1; min-width: 45%; padding: 0 5px;">
            <div class="stat-box" style="padding: 15px; border-radius: 8px; margin-bottom: 0;">
                <div class="stat-icon" style="color: #EB5B00; font-size: 24px;">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-value" style="font-size: 24px; margin: 8px 0 2px 0;"><?php echo $jumlah_berita; ?></div>
                <div class="stat-label" style="font-size: 12px;">Berita</div>
            </div>
        </div>
        <div style="flex: 1; min-width: 45%; padding: 0 5px;">
            <div class="stat-box" style="padding: 15px; border-radius: 8px; margin-bottom: 0;">
                <div class="stat-icon" style="color: #143D60; font-size: 24px;">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-value" style="font-size: 24px; margin: 8px 0 2px 0;"><?php echo $jumlah_galeri; ?></div>
                <div class="stat-label" style="font-size: 12px;">Galeri Foto</div>
            </div>
        </div>
        <div style="flex: 1; min-width: 45%; padding: 0 5px;">
            <div class="stat-box" style="padding: 15px; border-radius: 8px; margin-bottom: 0;">
                <div class="stat-icon" style="color: #A0C878; font-size: 24px;">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-value" style="font-size: 24px; margin: 8px 0 2px 0;"><?php echo $jumlah_fasilitas; ?></div>
                <div class="stat-label" style="font-size: 12px;">Fasilitas</div>
            </div>
        </div>
        <div style="flex: 1; min-width: 45%; padding: 0 5px;">
            <div class="stat-box" style="padding: 15px; border-radius: 8px; margin-bottom: 0;">
                <div class="stat-icon" style="color: #17a2b8; font-size: 24px;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value" style="font-size: 24px; margin: 8px 0 2px 0;"><?php echo $jumlah_eks; ?></div>
                <div class="stat-label" style="font-size: 12px;">Ekstrakurikuler</div>
            </div>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div style="display: flex; gap: 10px; flex-wrap: wrap; margin: 0;">
    <div style="flex: 1; min-width: 45%; padding: 0 5px;">
        <div class="admin-card" style="padding: 15px;">
            <div class="card-header-admin" style="padding: 0 0 12px 0; border-bottom: 2px solid #143D60; margin-bottom: 12px;">
                <h5 style="margin: 0; font-size: 15px;"><i class="fas fa-lightning-bolt" style="margin-right: 8px;"></i>Akses Cepat</h5>
            </div>
            <div class="card-body" style="padding: 0;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 45%;">
                        <a href="berita.php" class="btn btn-primary-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-plus" style="margin-right: 5px;"></i>Berita
                        </a>
                    </div>
                    <div style="flex: 1; min-width: 45%;">
                        <a href="galeri.php" class="btn btn-primary-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-plus" style="margin-right: 5px;"></i>Galeri
                        </a>
                    </div>
                    <div style="flex: 1; min-width: 45%;">
                        <a href="fasilitas.php" class="btn btn-primary-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-plus" style="margin-right: 5px;"></i>Fasilitas
                        </a>
                    </div>
                    <div style="flex: 1; min-width: 45%;">
                        <a href="ekstrakurikuler.php" class="btn btn-primary-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-plus" style="margin-right: 5px;"></i>Ekskul
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="flex: 1; min-width: 45%; padding: 0 5px;">
        <div class="admin-card" style="padding: 15px;">
            <div class="card-header-admin" style="padding: 0 0 12px 0; border-bottom: 2px solid #143D60; margin-bottom: 12px;">
                <h5 style="margin: 0; font-size: 15px;"><i class="fas fa-sliders-h" style="margin-right: 8px;"></i>Pengaturan</h5>
            </div>
            <div class="card-body" style="padding: 0;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 45%;">
                        <a href="profil.php" class="btn btn-success-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-edit" style="margin-right: 5px;"></i>Profil
                        </a>
                    </div>
                    <div style="flex: 1; min-width: 45%;">
                        <a href="profil.php" class="btn btn-success-admin" style="font-size: 12px; padding: 8px 10px; width: 100%; display: block;">
                            <i class="fas fa-image" style="margin-right: 5px;"></i>Jumbotron
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- MAPS SECTION -->
<div class="admin-card" style="margin-top: 25px;">
    <div class="card-header-admin">
        <h5><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i>Lokasi Sekolah</h5>
    </div>
    <div class="card-body" style="padding: 0;">
        <div id="map" style="width: 100%; height: 400px; border-radius: 0 0 8px 8px;"></div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="../assets/lib/leaflet/leaflet.min.css" />
<script src="../assets/lib/leaflet/leaflet.min.js"></script>

<script>
    // Hardcoded coordinates untuk Mamben Daya, Wanasaba, Lombok Timur
    const schoolLat = <?php echo floatval($schoolLat); ?>;
    const schoolLng = <?php echo floatval($schoolLng); ?>;
    const schoolName = "<?php echo htmlspecialchars($profil['nama']); ?>";
    const schoolAddress = "<?php echo htmlspecialchars($profil['alamat']); ?>";
    const schoolTelepon = "<?php echo htmlspecialchars($profil['telepon']); ?>";
    const schoolEmail = "<?php echo htmlspecialchars($profil['email']); ?>";
    
    // Initialize map
    const map = L.map('map').setView([schoolLat, schoolLng], 15);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Add school marker with custom icon
    const marker = L.marker([schoolLat, schoolLng], {
        icon: L.icon({
            iconUrl: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMiIgaGVpZ2h0PSIzMiIgdmlld0JveD0iMCAwIDI0IDI0Ij48Y2lyY2xlIGN4PSIxMiIgY3k9IjEyIiByPSIxMCIgZmlsbD0iIzE0M0Q2MCIgb3BhY2l0eT0iMC4yIi8+PHBhdGggZD0iTTEyIDJDNi40OCAyIDIgNi40OCAyIDEyYzAgNC40MSAzLjA1IDguMTQgNyA5Ljc3VjIyaDZ2LTIuMjNjMy45NS0xLjYzIDctNS4zNiA3LTkuNzdDMTkgNi40OCAxNC41MiAyIDEyIDJ6bTAgNGMtMS4xIDAtMiAuOS0yIDJzLjkgMiAyIDIgMi0uOSAyLTItLjkgMi0yIDJ6TTEyIDE4Yy0yLjIxIDAtNC0xLjc5LTQtNHMxLjc5LTQgNC00IDQgMS43OSA0IDQtMS43OSA0LTQgNHoiIGZpbGw9IiMxNDNENjAiLz48L3N2Zz4=',
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -40]
        })
    }).addTo(map);
    
    // Add popup with school info
    marker.bindPopup(`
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
        maxWidth: 320,
        className: 'school-popup'
    });
    
    // Open popup on load
    marker.openPopup();
</script>

<?php include 'footer.php'; ?>
