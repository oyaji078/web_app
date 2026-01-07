<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Berita & Pengumuman - SDN 5 Mamben Daya';
$page_heading = 'Berita & Pengumuman';
include 'header.php';

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$total = $pdo->query('SELECT COUNT(*) as total FROM berita')->fetch()['total'];
$total_pages = ceil($total / $limit);

$berita_list = $pdo->query('SELECT * FROM berita ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset)->fetchAll();
?>

    <div class="container mt-5 mb-5">
        <div class="row">
            <?php foreach ($berita_list as $b): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <?php if ($b['gambar']): ?>
                        <img src="../uploads/berita/<?php echo htmlspecialchars($b['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($b['judul']); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <span class="text-muted">Tidak ada gambar</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($b['judul']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo nl2br(htmlspecialchars(substr($b['konten'], 0, 100))); ?>...</p>
                        <div class="mt-auto">
                            <small class="text-muted">Dipublikasikan: <?php echo date('d F Y', strtotime($b['created_at'])); ?></small>
                            <div class="mt-2">
                                <a href="berita-detail.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php if (empty($berita_list)): ?>
            <div class="alert alert-info text-center">
                <p>Belum ada berita yang ditampilkan.</p>
            </div>
        <?php endif; ?>
    </div>

<?php include 'footer.php'; ?>
