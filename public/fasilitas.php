<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Sarana & Prasarana - SDN 5 Mamben Daya';
$page_heading = 'Sarana & Prasarana';
include 'header.php';

$fasilitas_list = $pdo->query('SELECT * FROM fasilitas ORDER BY id DESC')->fetchAll();
?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <?php foreach ($fasilitas_list as $f): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <?php if ($f['gambar']): ?>
                        <img src="../uploads/fasilitas/<?php echo htmlspecialchars($f['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($f['nama']); ?>" style="height: 300px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                            <span class="text-muted">Tidak ada gambar</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($f['nama']); ?></h5>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($f['deskripsi'])); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($fasilitas_list)): ?>
            <div class="alert alert-info text-center">
                <p>Belum ada data fasilitas yang ditampilkan.</p>
            </div>
        <?php endif; ?>
    </div>

<?php include 'footer.php'; ?>
