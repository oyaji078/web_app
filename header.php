<?php
// Header untuk halaman utama (index.php)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Beranda - SDN 5 Mamben Daya'; ?></title>
    <link href="assets/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/lib/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">SDN 5 Mamben Daya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/fasilitas.php">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="public/kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
