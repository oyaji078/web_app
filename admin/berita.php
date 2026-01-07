<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$page_title = 'Berita';
$page_breadcrumb = 'Dashboard / Berita';

$success = '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare('SELECT gambar FROM berita WHERE id=?');
    $stmt->execute([$id]);
    $berita = $stmt->fetch();
    if ($berita && $berita['gambar']) {
        @unlink('../uploads/berita/' . $berita['gambar']);
    }
    $pdo->prepare('DELETE FROM berita WHERE id=?')->execute([$id]);
    header('Location: berita.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $judul = trim($_POST['judul']);
        $konten = trim($_POST['konten']);
        $gambar = '';
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Pastikan folder exists
                $upload_dir = '../uploads/berita/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $gambar = time() . '.' . $ext;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar)) {
                    $stmt = $pdo->prepare('INSERT INTO berita (judul, konten, gambar) VALUES (?, ?, ?)');
                    $stmt->execute([$judul, $konten, $gambar]);
                    $success = 'Berita berhasil ditambahkan!';
                } else {
                    $error = 'Gagal upload gambar!';
                }
            }
        } else {
            $stmt = $pdo->prepare('INSERT INTO berita (judul, konten, gambar) VALUES (?, ?, ?)');
            $stmt->execute([$judul, $konten, $gambar]);
            $success = 'Berita berhasil ditambahkan!';
        }
    }
    
    if (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $judul = trim($_POST['judul']);
        $konten = trim($_POST['konten']);
        
        $stmt = $pdo->prepare('SELECT gambar FROM berita WHERE id=?');
        $stmt->execute([$id]);
        $berita = $stmt->fetch();
        $gambar = $berita['gambar'];
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Pastikan folder exists
                $upload_dir = '../uploads/berita/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                if ($gambar) @unlink($upload_dir . $gambar);
                $gambar = time() . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
            }
        }
        
        $stmt = $pdo->prepare('UPDATE berita SET judul=?, konten=?, gambar=? WHERE id=?');
        $stmt->execute([$judul, $konten, $gambar, $id]);
        $success = 'Berita berhasil diperbarui!';
    }
}

$total = $pdo->query('SELECT COUNT(*) as total FROM berita')->fetch()['total'];
$total_pages = ceil($total / $limit);

$berita_list = $pdo->query('SELECT * FROM berita ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset)->fetchAll();

include 'header.php';
?>
<div class="content-header">
    <h1 class="content-title"><i class="fas fa-newspaper" style="margin-right: 15px;"></i>Kelola Berita</h1>
    <p class="content-subtitle">Kelola berita dan pengumuman sekolah</p>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-plus" style="margin-right: 10px;"></i>Berita Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Judul Berita <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konten <span style="color: red;">*</span></label>
                        <textarea class="form-control" name="konten" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*">
                        <small class="text-muted d-block mt-2">Format: JPG, PNG, GIF</small>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success-admin">
                        <i class="fas fa-plus" style="margin-right: 8px;"></i>Tambah Berita
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-list" style="margin-right: 10px;"></i>Daftar Berita (<?php echo count($berita_list); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th style="width: 8%;">No</th>
                                <th style="width: 35%;">Judul</th>
                                <th style="width: 20%;">Tanggal</th>
                                <th style="width: 12%;">Gambar</th>
                                <th style="width: 25%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($berita_list as $b): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars(substr($b['judul'], 0, 30)); ?></strong></td>
                                <td><?php echo date('d-m-Y', strtotime($b['created_at'])); ?></td>
                                <td><?php echo $b['gambar'] ? '<i class="fas fa-check" style="color: #A0C878;"></i>' : '-'; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $b['id']; ?>">
                                            <i class="fas fa-edit" style="margin-right: 5px;"></i>Edit
                                        </button>
                                        <a href="?delete=<?php echo $b['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash" style="margin-right: 5px;"></i>Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($total_pages > 1): ?>
                <div class="pagination-admin mt-3">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                
                <?php if (empty($berita_list)): ?>
                    <div style="text-align: center; padding: 40px; color: #6c757d;">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p>Belum ada berita</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODALS - Render di luar table -->
<?php foreach ($berita_list as $b): ?>
<div class="modal fade" id="editModal<?php echo $b['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-admin-header">
                <h5><i class="fas fa-pen" style="margin-right: 10px;"></i>Edit Berita</h5>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-admin-body">
                    <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                    <div class="form-group">
                        <label class="form-label">Judul Berita</label>
                        <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($b['judul']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konten</label>
                        <textarea class="form-control" name="konten" rows="5" required><?php echo htmlspecialchars($b['konten']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*">
                        <?php if ($b['gambar']): ?>
                            <small class="text-muted d-block mt-2">Gambar saat ini: <?php echo htmlspecialchars($b['gambar']); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-admin-footer">
                    <button type="button" class="btn btn-secondary-admin" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary-admin">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include 'footer.php'; ?>
