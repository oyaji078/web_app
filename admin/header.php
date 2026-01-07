<?php
// Admin Header/Sidebar Template
if (!isset($page_title)) {
    $page_title = 'Dashboard';
}
if (!isset($page_breadcrumb)) {
    $page_breadcrumb = 'Home';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - SDN 5 Mamben Daya Admin</title>
    <link href="../assets/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/lib/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        /* Mobile Responsive Admin Styles */
        @media (max-width: 768px) {
            body.admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                position: fixed;
                top: 60px;
                left: -280px;
                width: 280px;
                height: calc(100vh - 60px);
                transition: left 0.3s ease;
                z-index: 998;
            }

            .admin-sidebar.active {
                left: 0;
            }

            .admin-header {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 60px;
                padding: 0 15px;
                z-index: 999;
            }

            .header-title {
                font-size: 1.2rem;
            }

            .header-breadcrumb {
                display: none;
            }

            .header-right {
                gap: 10px;
            }

            .admin-user-info {
                display: none;
            }

            .btn-logout {
                padding: 6px 10px;
                font-size: 0.8rem;
            }

            .admin-main {
                margin-left: 0;
                margin-top: 60px;
                padding: 15px;
            }

            .sidebar-menu a {
                padding: 12px 20px;
                font-size: 0.9rem;
            }

            .sidebar-menu i {
                margin-right: 10px;
            }

            .hamburger-toggle {
                display: inline-block;
                background: none;
                border: none;
                color: var(--primary);
                font-size: 1.5rem;
                cursor: pointer;
                padding: 5px 10px;
            }

            .content-header {
                margin-bottom: 15px;
            }

            .row {
                margin-left: -10px;
                margin-right: -10px;
            }

            .col-lg-4,
            .col-lg-5,
            .col-lg-7,
            .col-lg-8 {
                flex: 0 0 100%;
                padding: 10px;
                max-width: 100%;
            }

            .admin-card {
                margin-bottom: 15px;
            }

            .table-responsive {
                overflow-x: auto;
            }

            .stat-box {
                flex: 1 1 calc(50% - 10px);
            }
        }

        @media (max-width: 576px) {
            .header-right {
                gap: 5px;
            }

            .admin-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }

            .btn-logout {
                padding: 5px 8px;
                font-size: 0.75rem;
            }

            .sidebar-logo {
                font-size: 1.1rem;
            }

            .sidebar-subtitle {
                font-size: 0.8rem;
            }

            .stat-box {
                flex: 1 1 100%;
            }

            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)) !important;
            }
        }

        /* Tablet Landscape */
        @media (min-width: 768px) and (max-width: 1024px) {
            .admin-sidebar {
                width: 220px;
            }

            .admin-header {
                left: 220px;
            }

            .admin-main {
                margin-left: 220px;
            }

            :root {
                --sidebar-width: 220px;
            }

            .sidebar-menu a {
                padding: 12px 15px;
            }

            .sidebar-menu i {
                margin-right: 8px;
            }
        }

        /* Overlay untuk sidebar mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 997;
        }

        .sidebar-overlay.active {
            display: block;
        }

        @media (max-width: 768px) {
            .hamburger-toggle {
                display: inline-block;
            }
        }

        @media (min-width: 769px) {
            .hamburger-toggle {
                display: none;
            }
        }
    </style>
</head>
<body class="admin-layout">
    <!-- SIDEBAR OVERLAY (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><i class="fas fa-school"></i> SDN 5</div>
            <div class="sidebar-subtitle">Mamben Daya</div>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="profil.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'profil.php') ? 'active' : ''; ?>">
                    <i class="fas fa-building"></i> Profil Sekolah
                </a>
            </li>
            <li>
                <a href="fasilitas.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'fasilitas.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tools"></i> Fasilitas
                </a>
            </li>
            <li>
                <a href="ekstrakurikuler.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'ekstrakurikuler.php') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Ekstrakurikuler
                </a>
            </li>
            <li>
                <a href="berita.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'berita.php') ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i> Berita
                </a>
            </li>
            <li>
                <a href="galeri.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'galeri.php') ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> Galeri
                </a>
            </li>
            <div class="sidebar-divider"></div>
            <li>
                <a href="logout.php" style="color: #ff6b6b;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <i class="fas fa-lock"></i> Admin Panel
        </div>
    </aside>

    <!-- HEADER -->
    <header class="admin-header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <button class="hamburger-toggle" id="hamburgerToggle" style="display: none;">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1 class="header-title"><?php echo htmlspecialchars($page_title); ?></h1>
                <div class="header-breadcrumb"><?php echo htmlspecialchars($page_breadcrumb); ?></div>
            </div>
        </div>
        <div class="header-right">
            <div class="admin-user">
                <div class="admin-avatar">A</div>
                <div class="admin-user-info">
                    <div class="admin-user-name">Admin</div>
                    <div class="admin-user-role">Manager</div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt" style="margin-right: 5px;"></i>Logout
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburgerToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (hamburger) {
                // Toggle sidebar on hamburger click
                hamburger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                });

                // Close sidebar when clicking overlay
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                });

                // Close sidebar when clicking menu items
                const sidebarLinks = sidebar.querySelectorAll('a');
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                    });
                });

                // Show hamburger on mobile
                const updateHamburger = () => {
                    if (window.innerWidth <= 768) {
                        hamburger.style.display = 'inline-block';
                    } else {
                        hamburger.style.display = 'none';
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                    }
                };

                updateHamburger();
                window.addEventListener('resize', updateHamburger);
            }
        });
    </script>
