<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$page_title = 'Ekstrakurikuler';
$page_breadcrumb = 'Dashboard / Ekstrakurikuler';

$success = '';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare('DELETE FROM ekstrakurikuler WHERE id=?')->execute([$id]);
    header('Location: ekstrakurikuler.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $nama = trim($_POST['nama']);
        $deskripsi = trim($_POST['deskripsi']);
        $pembimbing = trim($_POST['pembimbing']);
        
        $stmt = $pdo->prepare('INSERT INTO ekstrakurikuler (nama, deskripsi, pembimbing) VALUES (?, ?, ?)');
        $stmt->execute([$nama, $deskripsi, $pembimbing]);
        $success = 'Ekstrakurikuler berhasil ditambahkan!';
    }
    
    if (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $nama = trim($_POST['nama']);
        $deskripsi = trim($_POST['deskripsi']);
        $pembimbing = trim($_POST['pembimbing']);
        
        $stmt = $pdo->prepare('UPDATE ekstrakurikuler SET nama=?, deskripsi=?, pembimbing=? WHERE id=?');
        $stmt->execute([$nama, $deskripsi, $pembimbing, $id]);
        $success = 'Ekstrakurikuler berhasil diperbarui!';
    }
}

$eks_list = $pdo->query('SELECT * FROM ekstrakurikuler ORDER BY id DESC')->fetchAll();

include 'header.php';
?>

<div class="content-header">
    <h1 class="content-title"><i class="fas fa-users" style="margin-right: 15px;"></i>Kelola Ekstrakurikuler</h1>
    <p class="content-subtitle">Kelola aktivitas ekstrakurikuler sekolah</p>
</div>

<?php if ($success): ?>
    <div class="alert-admin alert-success-admin">
        <i class="fas fa-check-circle"></i>
        <span><?php echo htmlspecialchars($success); ?></span>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-plus" style="margin-right: 10px;"></i>Tambah Ekstrakurikuler Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nama Ekstrakurikuler <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pembimbing</label>
                        <input type="text" class="form-control" name="pembimbing" placeholder="Nama Guru Pembimbing">
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success-admin">
                        <i class="fas fa-plus" style="margin-right: 8px;"></i>Tambah Ekstrakurikuler
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-list" style="margin-right: 10px;"></i>Daftar Ekstrakurikuler (<?php echo count($eks_list); ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th style="width: 35%;">Nama</th>
                                <th style="width: 30%;">Pembimbing</th>
                                <th style="width: 25%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($eks_list as $e): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($e['nama']); ?></strong></td>
                                <td><?php echo htmlspecialchars($e['pembimbing'] ?: '-'); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $e['id']; ?>">
                                            <i class="fas fa-edit" style="margin-right: 5px;"></i>Edit
                                        </button>
                                        <a href="?delete=<?php echo $e['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash" style="margin-right: 5px;"></i>Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($eks_list)): ?>
                    <div style="text-align: center; padding: 40px; color: #6c757d;">
                        <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p>Belum ada ekstrakurikuler</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODALS - Render di luar table -->
<?php foreach ($eks_list as $e): ?>
<div class="modal fade" id="editModal<?php echo $e['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-admin-header">
                <h5><i class="fas fa-pen" style="margin-right: 10px;"></i>Edit Ekstrakurikuler</h5>
            </div>
            <form method="POST">
                <div class="modal-admin-body">
                    <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                    <div class="form-group">
                        <label class="form-label">Nama Ekstrakurikuler</label>
                        <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($e['nama']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"><?php echo htmlspecialchars($e['deskripsi']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pembimbing</label>
                        <input type="text" class="form-control" name="pembimbing" value="<?php echo htmlspecialchars($e['pembimbing']); ?>">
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
