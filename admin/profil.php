<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Get current profil data
$profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();

$page_title = 'Profil Sekolah';
$page_breadcrumb = 'Dashboard / Profil Sekolah';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $npsn = trim($_POST['npsn']);
    $alamat = trim($_POST['alamat']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);
    $visi = trim($_POST['visi']);
    $misi = trim($_POST['misi']);
    $tagline = trim($_POST['tagline']);
    $latitude = !empty(trim($_POST['latitude'])) ? trim($_POST['latitude']) : NULL;
    $longitude = !empty(trim($_POST['longitude'])) ? trim($_POST['longitude']) : NULL;
    
    $jumbotron_gambar = $profil['jumbotron_gambar'];
    
    if (isset($_FILES['jumbotron_gambar']) && $_FILES['jumbotron_gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['jumbotron_gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Pastikan folder exists
            $upload_dir = '../uploads/jumbotron/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            if ($jumbotron_gambar) @unlink($upload_dir . $jumbotron_gambar);
            $jumbotron_gambar = 'jumbotron_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['jumbotron_gambar']['tmp_name'], $upload_dir . $jumbotron_gambar);
        }
    }
    
    $stmt = $pdo->prepare('UPDATE profil_sekolah SET nama=?, npsn=?, alamat=?, telepon=?, email=?, visi=?, misi=?, tagline=?, jumbotron_gambar=?, latitude=?, longitude=? WHERE id=1');
    $stmt->execute([$nama, $npsn, $alamat, $telepon, $email, $visi, $misi, $tagline, $jumbotron_gambar, $latitude, $longitude]);
    
    $success = 'Profil berhasil diperbarui!';
    
    // Refresh profil data after update
    $profil = $pdo->query('SELECT * FROM profil_sekolah WHERE id=1')->fetch();
}

include 'header.php';
?>

<div class="content-header">
    <h1 class="content-title"><i class="fas fa-school" style="margin-right: 15px;"></i>Kelola Profil Sekolah</h1>
    <p class="content-subtitle">Perbarui informasi, visi, misi, dan jumbotron sekolah</p>
</div>

<?php if (isset($success)): ?>
    <div class="alert-admin alert-success-admin">
        <i class="fas fa-check-circle"></i>
        <span><?php echo htmlspecialchars($success); ?></span>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-header-admin">
                <h5><i class="fas fa-pen" style="margin-right: 10px;"></i>Form Edit Profil</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Nama Sekolah <span style="color: red;">*</span></label>
                        <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($profil['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">NPSN</label>
                        <input type="text" class="form-control" name="npsn" value="<?php echo htmlspecialchars($profil['npsn']); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat <span style="color: red;">*</span></label>
                        <textarea class="form-control" name="alamat" rows="3" required><?php echo htmlspecialchars($profil['alamat']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon" value="<?php echo htmlspecialchars($profil['telepon']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($profil['email']); ?>">
                            </div>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #e9ecef; margin: 25px 0;">

                    <h6 style="color: var(--primary); font-weight: 600; margin-bottom: 15px;">
                        <i class="fas fa-image" style="margin-right: 8px;"></i>Jumbotron
                    </h6>

                    <div class="form-group">
                        <label class="form-label">Tagline Jumbotron</label>
                        <input type="text" class="form-control" name="tagline" value="<?php echo htmlspecialchars($profil['tagline'] ?? ''); ?>" placeholder="Contoh: Membangun Generasi Berkarakter dan Berprestasi">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gambar Jumbotron</label>
                        <input type="file" class="form-control" name="jumbotron_gambar" accept="image/*">
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                            Format: JPG, PNG, GIF. Ukuran maksimal: 5MB
                        </small>
                        <?php if ($profil['jumbotron_gambar']): ?>
                            <div class="mt-3" style="padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                                <small class="text-muted"><strong>Gambar Saat Ini:</strong> <?php echo htmlspecialchars($profil['jumbotron_gambar']); ?></small><br>
                                <img src="../uploads/jumbotron/<?php echo htmlspecialchars($profil['jumbotron_gambar']); ?>" style="max-width: 200px; margin-top: 10px; border-radius: 6px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <hr style="border-top: 2px solid #e9ecef; margin: 25px 0;">

                    <h6 style="color: var(--primary); font-weight: 600; margin-bottom: 15px;">
                        <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i>Lokasi Sekolah
                    </h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Latitude</label>
                                <input type="number" step="0.0000001" class="form-control" name="latitude" value="<?php echo htmlspecialchars($profil['latitude'] ?? ''); ?>" placeholder="-8.7333">
                                <small class="text-muted d-block mt-2">Contoh: -8.7333 (untuk Mamben Daya)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Longitude</label>
                                <input type="number" step="0.00000001" class="form-control" name="longitude" value="<?php echo htmlspecialchars($profil['longitude'] ?? ''); ?>" placeholder="116.5667">
                                <small class="text-muted d-block mt-2">Contoh: 116.5667 (untuk Mamben Daya)</small>
                            </div>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #e9ecef; margin: 25px 0;">

                    <div class="form-group">
                        <label class="form-label">Visi <span style="color: red;">*</span></label>
                        <textarea class="form-control" name="visi" rows="3" required><?php echo htmlspecialchars($profil['visi']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Misi <span style="color: red;">*</span></label>
                        <textarea class="form-control" name="misi" rows="5" required><?php echo htmlspecialchars($profil['misi']); ?></textarea>
                    </div>

                    <div class="btn-group-admin">
                        <button type="submit" class="btn btn-primary-admin">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary-admin">
                            <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
