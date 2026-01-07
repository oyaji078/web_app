<?php
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: berita.php');
    exit;
}

$berita = $pdo->prepare('SELECT * FROM berita WHERE id = ?');
$berita->execute([$id]);
$berita = $berita->fetch();

if (!$berita) {
    header('Location: berita.php');
    exit;
}

$berita_terkait = $pdo->prepare('SELECT * FROM berita WHERE id != ? ORDER BY created_at DESC LIMIT 3');
$berita_terkait->execute([$id]);
$berita_terkait = $berita_terkait->fetchAll();

$page_title = htmlspecialchars($berita['judul']) . ' - SDN 5 Mamben Daya';
$page_heading = htmlspecialchars($berita['judul']);
include 'header.php';
?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-8">
                <article>
                    <?php if ($berita['gambar']): ?>
                        <img src="../uploads/berita/<?php echo htmlspecialchars($berita['gambar']); ?>" class="img-fluid rounded mb-4" alt="<?php echo htmlspecialchars($berita['judul']); ?>" style="width: 100%; max-height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i> Dipublikasikan: <?php echo date('d F Y H:i', strtotime($berita['created_at'])); ?>
                        </small>
                    </div>
                    
                    <div class="article-content">
                        <?php echo nl2br(htmlspecialchars($berita['konten'])); ?>
                    </div>

                    <hr class="my-4">
                    
                    <div class="mb-3">
                        <a href="berita.php" class="btn btn-secondary">Kembali ke Berita</a>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Berita Terkait</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($berita_terkait as $bt): ?>
                                <a href="berita-detail.php?id=<?php echo $bt['id']; ?>" class="list-group-item list-group-item-action">
                                    <h6 class="mb-1"><?php echo htmlspecialchars(substr($bt['judul'], 0, 50)); ?></h6>
                                    <small class="text-muted"><?php echo date('d-m-Y', strtotime($bt['created_at'])); ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>
