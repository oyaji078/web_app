<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Galeri - SDN 5 Mamben Daya';
$page_heading = 'Galeri Foto';
include 'header.php';

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$total = $pdo->query('SELECT COUNT(*) as total FROM galeri')->fetch()['total'];
$total_pages = ceil($total / $limit);

$galeri_list = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset)->fetchAll();
?>
<style>
    .gallery-modal-img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }
</style>

    <div class="container mt-5 mb-5">
        <div class="gallery-grid">
            <?php foreach ($galeri_list as $g): ?>
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal<?php echo $g['id']; ?>">
                <img src="../uploads/galeri/<?php echo htmlspecialchars($g['gambar']); ?>" alt="Galeri" style="width: 100%; height: 100%; object-fit: cover;">
                <div class="gallery-overlay">
                    <h6>Lihat Foto</h6>
                </div>
            </div>

            <div class="modal fade" id="imageModal<?php echo $g['id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="../uploads/galeri/<?php echo htmlspecialchars($g['gambar']); ?>" class="gallery-modal-img" alt="Galeri">
                        </div>
                        <div class="modal-footer">
                            <small class="text-muted">Diupload: <?php echo date('d F Y', strtotime($g['created_at'])); ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php if (empty($galeri_list)): ?>
            <div class="alert alert-info text-center">
                <p>Belum ada foto di galeri.</p>
            </div>
        <?php endif; ?>
    </div>

<?php include 'footer.php'; ?>
