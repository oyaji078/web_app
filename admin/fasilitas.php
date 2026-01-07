<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$page_title = 'Fasilitas';
$page_breadcrumb = 'Dashboard / Fasilitas';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare('SELECT gambar FROM fasilitas WHERE id=?');
    $stmt->execute([$id]);
    $fasilitas = $stmt->fetch();
    if ($fasilitas && $fasilitas['gambar']) {
        @unlink('../uploads/fasilitas/' . $fasilitas['gambar']);
    }
    $pdo->prepare('DELETE FROM fasilitas WHERE id=?')->execute([$id]);
    header('Location: fasilitas.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $nama = trim($_POST['nama']);
        $deskripsi = trim($_POST['deskripsi']);
        $gambar = '';
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Pastikan folder exists
                $upload_dir = '../uploads/fasilitas/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $gambar = time() . '.' . $ext;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar)) {
                    $stmt = $pdo->prepare('INSERT INTO fasilitas (nama, deskripsi, gambar) VALUES (?, ?, ?)');
                    $stmt->execute([$nama, $deskripsi, $gambar]);
                    $success = 'Fasilitas berhasil ditambahkan!';
                } else {
                    $error = 'Gagal upload gambar!';
                }
            }
        } else {
            $stmt = $pdo->prepare('INSERT INTO fasilitas (nama, deskripsi, gambar) VALUES (?, ?, ?)');
            $stmt->execute([$nama, $deskripsi, $gambar]);
            $success = 'Fasilitas berhasil ditambahkan!';
        }
    }
    
    if (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $nama = trim($_POST['nama']);
        $deskripsi = trim($_POST['deskripsi']);
        
        $stmt = $pdo->prepare('SELECT gambar FROM fasilitas WHERE id=?');
        $stmt->execute([$id]);
        $fasilitas = $stmt->fetch();
        $gambar = $fasilitas['gambar'];
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['gambar']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Pastikan folder exists
                $upload_dir = '../uploads/fasilitas/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                if ($gambar) @unlink($upload_dir . $gambar);
                $gambar = time() . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
            }
        }
        
        $stmt = $pdo->prepare('UPDATE fasilitas SET nama=?, deskripsi=?, gambar=? WHERE id=?');
        $stmt->execute([$nama, $deskripsi, $gambar, $id]);
        $success = 'Fasilitas berhasil diperbarui!';
    }
}

$fasilitas_list = $pdo->query('SELECT * FROM fasilitas ORDER BY id DESC')->fetchAll();

include 'header.php';
?>
<div class="content-header">
    <h1 class="content-title"><i class="fas fa-tools" style="margin-right: 15px;"></i>Kelola Fasilitas</h1>
    <p class="content-subtitle">Kelola fasilitas sekolah dan deskripsinya</p>
</div>

<?php if ($success): ?>
    <div class="alert-admin alert-success-admin">
        <i class="fas fa-check-circle"></i>
        <span><?php echo htmlspecialchars($success); ?></span>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert-admin alert-danger-admin">
        <i class="fas fa-exclamation-circle"></i>
        <span><?php echo htmlspecialchars($error); ?></span>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-plus" style="margin-right: 10px;"></i>Tambah Fasilitas Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Nama Fasilitas <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*">
                        <small class="text-muted d-block mt-2">Format: JPG, PNG, GIF</small>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success-admin">
                        <i class="fas fa-plus" style="margin-right: 8px;"></i>Tambah Fasilitas
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-list" style="margin-right: 10px;"></i>Daftar Fasilitas (<?php echo count($fasilitas_list); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th style="width: 30%;">Nama</th>
                                <th style="width: 25%;">Deskripsi</th>
                                <th style="width: 10%;">Gambar</th>
                                <th style="width: 25%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($fasilitas_list as $f): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($f['nama']); ?></strong></td>
                                <td><?php echo substr(htmlspecialchars($f['deskripsi']), 0, 25) . (strlen($f['deskripsi']) > 25 ? '...' : ''); ?></td>
                                <td><?php echo $f['gambar'] ? '<i class="fas fa-check" style="color: #A0C878;"></i>' : '-'; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $f['id']; ?>">
                                            <i class="fas fa-edit" style="margin-right: 5px;"></i>Edit
                                        </button>
                                        <a href="?delete=<?php echo $f['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash" style="margin-right: 5px;"></i>Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($fasilitas_list)): ?>
                    <div style="text-align: center; padding: 40px; color: #6c757d;">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p>Belum ada fasilitas</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODALS - Render di luar table -->
<?php foreach ($fasilitas_list as $f): ?>
<div class="modal fade" id="editModal<?php echo $f['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-admin-header">
                <h5><i class="fas fa-pen" style="margin-right: 10px;"></i>Edit Fasilitas</h5>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-admin-body">
                    <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                    <div class="form-group">
                        <label class="form-label">Nama Fasilitas</label>
                        <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($f['nama']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"><?php echo htmlspecialchars($f['deskripsi']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*">
                        <?php if ($f['gambar']): ?>
                            <small class="text-muted d-block mt-2">Gambar saat ini: <?php echo htmlspecialchars($f['gambar']); ?></small>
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
