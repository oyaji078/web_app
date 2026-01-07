<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$success = '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $galeri = $pdo->query('SELECT gambar FROM galeri WHERE id=?')->execute([$id])->fetch();
    if ($galeri && $galeri['gambar']) {
        @unlink('../uploads/galeri/' . $galeri['gambar']);
    }
    $pdo->prepare('DELETE FROM galeri WHERE id=?')->execute([$id]);
    header('Location: galeri.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah']) && isset($_FILES['gambar'])) {
        $files = $_FILES['gambar'];
        $count = 0;
        
        if (is_array($files['name'])) {
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $files['name'][$i];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed)) {
                        $gambar = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                        if (move_uploaded_file($files['tmp_name'][$i], '../uploads/galeri/' . $gambar)) {
                            $stmt = $pdo->prepare('INSERT INTO galeri (gambar) VALUES (?)');
                            $stmt->execute([$gambar]);
                            $count++;
                        }
                    }
                }
            }
        } else {
            if ($files['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $files['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $gambar = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($files['tmp_name'], '../uploads/galeri/' . $gambar)) {
                        $stmt = $pdo->prepare('INSERT INTO galeri (gambar) VALUES (?)');
                        $stmt->execute([$gambar]);
                        $count++;
                    }
                }
            }
        }
        
        if ($count > 0) {
            $success = $count . ' foto berhasil ditambahkan!';
            header('Location: galeri.php?success=' . urlencode($success));
            exit;
        }
    }
}

$total = $pdo->query('SELECT COUNT(*) as total FROM galeri')->fetch()['total'];
$total_pages = ceil($total / $limit);

$galeri_list = $pdo->query('SELECT * FROM galeri ORDER BY created_at DESC LIMIT ' . $limit . ' OFFSET ' . $offset)->fetchAll();

$page_title = 'Galeri';
$page_breadcrumb = 'Dashboard / Galeri';

include 'header.php';
?>

<div class="content-header">
    <h1 class="content-title"><i class="fas fa-image" style="margin-right: 15px;"></i>Kelola Galeri</h1>
    <p class="content-subtitle">Kelola foto dan gambar galeri sekolah</p>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-upload" style="margin-right: 10px;"></i>Upload Foto</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Pilih Foto <span style="color: red;">*</span></label>
                        <input type="file" class="form-control" name="gambar[]" accept="image/*" multiple required>
                        <small class="text-muted d-block mt-2">Format: JPG, PNG, GIF (Bisa lebih dari 1)</small>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success-admin">
                        <i class="fas fa-upload" style="margin-right: 8px;"></i>Upload Foto
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-list" style="margin-right: 10px;"></i>Galeri Foto (<?php echo $total; ?> foto)</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert-admin alert-success-admin" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($_GET['success']); ?></span>
                    </div>
                <?php elseif ($success): ?>
                    <div class="alert-admin alert-success-admin" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>

                <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;">
                    <?php foreach ($galeri_list as $index => $g): ?>
                    <div class="gallery-item-admin" data-id="<?php echo $g['id']; ?>" style="position: relative; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                        <img src="../uploads/galeri/<?php echo htmlspecialchars($g['gambar']); ?>" alt="Galeri" style="width: 100%; height: 150px; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0); transition: background 0.3s ease; display: flex; align-items: flex-end;" class="gallery-overlay">
                            <div style="width: 100%; padding: 10px; display: none; color: white;" class="gallery-action">
                                <a href="?delete=<?php echo $g['id']; ?>" class="btn-delete" style="display: inline-block; width: 100%;" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash" style="margin-right: 5px;"></i>Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Gallery hover effect handler
                        const galleryItems = document.querySelectorAll('.gallery-item-admin');
                        galleryItems.forEach(item => {
                            const overlay = item.querySelector('.gallery-overlay');
                            const action = item.querySelector('.gallery-action');
                            
                            if (overlay && action) {
                                overlay.addEventListener('mouseenter', function() {
                                    overlay.style.background = 'rgba(0,0,0,0.7)';
                                    action.style.display = 'block';
                                });
                                
                                overlay.addEventListener('mouseleave', function() {
                                    overlay.style.background = 'rgba(0,0,0,0)';
                                    action.style.display = 'none';
                                });
                            }
                        });
                    });
                </script>
                
                <?php if ($total_pages > 1): ?>
                <div class="pagination-admin mt-4">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                
                <?php if (empty($galeri_list)): ?>
                    <div style="text-align: center; padding: 60px 20px; color: #6c757d;">
                        <i class="fas fa-images" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p style="font-size: 1.1rem;">Belum ada foto di galeri</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
