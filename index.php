<?php
require_once __DIR__ . '/config/database.php';

$page_title = 'Beranda - SDN 5 Mamben Daya';
include 'header.php';

$profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();
$berita_terbaru = $pdo->query('SELECT * FROM berita ORDER BY created_at DESC LIMIT 3')->fetchAll();
?>

    <div class="jumbotron-custom" <?php if ($profil['jumbotron_gambar']): ?>style="background-image: url('uploads/jumbotron/<?php echo htmlspecialchars($profil['jumbotron_gambar']); ?>');"<?php endif; ?>>
        <div class="jumbotron-content">
            <h1 class="jumbotron-title"><?php echo htmlspecialchars($profil['nama']); ?></h1>
            <p class="jumbotron-subtitle"><?php echo htmlspecialchars($profil['tagline'] ?? 'Membangun Generasi Berkarakter dan Berprestasi'); ?></p>
            <a href="public/profil.php" class="btn btn-lg btn-primary mt-3">Pelajari Lebih Lanjut</a>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <h2>Visi Kami</h2>
                <p><?php echo nl2br(htmlspecialchars($profil['visi'])); ?></p>
            </div>
            <div class="col-lg-6">
                <h2>Misi Kami</h2>
                <p><?php echo nl2br(htmlspecialchars($profil['misi'])); ?></p>
            </div>
        </div>

        <hr class="my-5">

        <h2 class="mb-4">Berita Terbaru</h2>
        <div class="row mb-5">
            <?php foreach ($berita_terbaru as $b): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if ($b['gambar']): ?>
                        <img src="uploads/berita/<?php echo htmlspecialchars($b['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($b['judul']); ?>" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($b['judul']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo substr(htmlspecialchars($b['konten']), 0, 100) . '...'; ?></p>
                    </div>
                    <div class="card-footer bg-white">
                        <small class="text-muted"><?php echo date('d-m-Y', strtotime($b['created_at'])); ?></small>
                        <div class="mt-2">
                            <a href="public/berita-detail.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mb-5">
            <a href="public/berita.php" class="btn btn-primary btn-lg">Lihat Semua Berita</a>
        </div>
    </div>

    <!-- MAPS SECTION -->
    <div style="background: #f8f9fa; padding: 60px 0; margin-top: 60px;">
        <div class="container">
            <h2 class="mb-4 text-center">Lokasi Sekolah Kami</h2>
            <div class="card">
                <div class="card-body" style="padding: 0;">
                    <div id="map-beranda" style="width: 100%; height: 500px; border-radius: 8px;"></div>
                </div>
            </div>
        </div>
    </div>


    <link rel="stylesheet" href="assets/lib/leaflet/leaflet.min.css">
    <script src="assets/lib/leaflet/leaflet.min.js"></script>
    <script src="assets/lib/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    
    <script>
        // Initialize map
        const mapBeranda = L.map('map-beranda').setView([<?php echo $profil['latitude'] ?? '-8.7333'; ?>, <?php echo $profil['longitude'] ?? '116.5667'; ?>], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(mapBeranda);
        
        L.marker([<?php echo $profil['latitude'] ?? '-8.7333'; ?>, <?php echo $profil['longitude'] ?? '116.5667'; ?>]).addTo(mapBeranda)
            .bindPopup('<b><?php echo htmlspecialchars($profil['nama']); ?></b><br><?php echo htmlspecialchars($profil['alamat']); ?>')
            .openPopup();
    </script>
<?php include 'footer.php'; ?>
