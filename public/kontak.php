<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Kontak - SDN 5 Mamben Daya';
$page_heading = 'Hubungi Kami';
include 'header.php';

$profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();
$sent = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $pesan = trim($_POST['pesan']);
    
    if ($nama && $email && $pesan) {
        $sent = true;
    }
}
?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Kontak</h5>
                        <p><strong>Alamat:</strong><br><?php echo nl2br(htmlspecialchars($profil['alamat'])); ?></p>
                        <p><strong>Telepon:</strong><br><?php echo htmlspecialchars($profil['telepon']); ?></p>
                        <p><strong>Email:</strong><br><?php echo htmlspecialchars($profil['email']); ?></p>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i>Lokasi Kami</h5>
                    </div>
                    <div id="map-kontak" style="width: 100%; height: 350px; border-radius: 0 0 8px 8px;"></div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Kirim Pesan</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($sent): ?>
                            <div class="alert alert-success">
                                Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="tel" class="form-control" name="telepon">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pesan</label>
                                <textarea class="form-control" name="pesan" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <link rel="stylesheet" href="../assets/lib/leaflet/leaflet.min.css" />
    <script src="../assets/lib/leaflet/leaflet.min.js"></script>
    <script src="../assets/js/script.js"></script>

    <script>
        // Initialize map for kontak page
        const schoolLat = <?php echo floatval($profil['latitude'] ?? -8.7333); ?>;
        const schoolLng = <?php echo floatval($profil['longitude'] ?? 116.5667); ?>;
        const schoolName = "<?php echo htmlspecialchars($profil['nama']); ?>";
        const schoolAddress = "<?php echo htmlspecialchars($profil['alamat']); ?>";
        const schoolTelepon = "<?php echo htmlspecialchars($profil['telepon']); ?>";
        const schoolEmail = "<?php echo htmlspecialchars($profil['email']); ?>";
        
        const mapKontak = L.map('map-kontak').setView([schoolLat, schoolLng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(mapKontak);
        
        const markerKontak = L.marker([schoolLat, schoolLng], {
            icon: L.icon({
                iconUrl: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMiIgaGVpZ2h0PSIzMiIgdmlld0JveD0iMCAwIDI0IDI0Ij48Y2lyY2xlIGN4PSIxMiIgY3k9IjEyIiByPSIxMCIgZmlsbD0iIzE0M0Q2MCIgb3BhY2l0eT0iMC4yIi8+PHBhdGggZD0iTTEyIDJDNi40OCAyIDIgNi40OCAyIDEyYzAgNC40MSAzLjA1IDguMTQgNyA5Ljc3VjIyaDZ2LTIuMjNjMy45NS0xLjYzIDctNS4zNiA3LTkuNzdDMTkgNi40OCAxNC41MiAyIDEyIDJ6bTAgNGMtMS4xIDAtMiAuOS0yIDJzLjkgMiAyIDIgMi0uOSAyLTItLjkgMi0yIDJ6TTEyIDE4Yy0yLjIxIDAtNC0xLjc5LTQtNHMxLjc5LTQgNC00IDQgMS43OSA0IDQtMS43OSA0LTQgNHoiIGZpbGw9IiMxNDNENjAiLz48L3N2Zz4=',
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            })
        }).addTo(mapKontak);
        
        markerKontak.bindPopup(`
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
        
        markerKontak.openPopup();
    </script>
<?php include 'footer.php'; ?>
