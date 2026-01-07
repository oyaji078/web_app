<?php
require_once __DIR__ . '/../config/database.php';

$page_title = 'Ekstrakurikuler - SDN 5 Mamben Daya';
$page_heading = 'Ekstrakurikuler';
include 'header.php';

$eks_list = $pdo->query('SELECT * FROM ekstrakurikuler ORDER BY id DESC')->fetchAll();
?>
<style>
    .ekstrakurikuler-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        min-height: 300px;
    }

    .ekstrakurikuler-card:hover {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .ekstrakurikuler-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: inline-block;
    }

    .ekstrakurikuler-card .card-body {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .ekstrakurikuler-card h5 {
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 15px;
    }

    .ekstrakurikuler-card .deskripsi {
        flex-grow: 1;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 15px;
        opacity: 0.95;
    }

    .pembimbing-info {
        background: rgba(255, 255, 255, 0.15);
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            border-left: 4px solid rgba(255, 255, 255, 0.5);
        }

        .pembimbing-info strong {
            display: block;
            margin-bottom: 5px;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .header-hero {
            background: linear-gradient(135deg, #143D60 0%, #1a5380 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .header-hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .page-intro {
            background: #f8f9fa;
            padding: 40px 0;
            margin-bottom: 40px;
            border-radius: 10px;
        }

        .page-intro p {
            color: #666;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        /* Color variations for cards */
        .ekstrakurikuler-card.color-1 {
            background: linear-gradient(135deg, #143D60 0%, #1a5280 100%);
        }

        .ekstrakurikuler-card.color-2 {
            background: linear-gradient(135deg, #EB5B00 0%, #d44a00 100%);
        }

        .ekstrakurikuler-card.color-3 {
            background: linear-gradient(135deg, #A0C878 0%, #88b35c 100%);
        }

        .ekstrakurikuler-card.color-4 {
            background: linear-gradient(135deg, #DDEB9D 0%, #c8d987 100%);
            color: #143D60;
        }

        .ekstrakurikuler-card.color-4 .ekstrakurikuler-icon,
        .ekstrakurikuler-card.color-4 .pembimbing-info,
        .ekstrakurikuler-card.color-4 .deskripsi {
            color: #143D60;
        }

        .ekstrakurikuler-card.color-4 .pembimbing-info {
            background: rgba(20, 61, 96, 0.1);
            border-left: 4px solid #143D60;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 30px 0;
            margin-top: 60px;
            text-align: center;
        }
    </style>
</head>
<body>
    

    <div class="container mt-5 mb-5">
        <div class="row g-4">
            <?php $colors = ['color-1', 'color-2', 'color-3', 'color-4']; $i = 0; ?>
            <?php foreach ($eks_list as $e): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card ekstrakurikuler-card <?php echo $colors[$i++ % 4]; ?> h-100">
                    <div class="card-body">
                        <div class="ekstrakurikuler-icon">
                            <i class="fas fa-futbol"></i>
                        </div>
                        <h5 class="card-title"><?php echo htmlspecialchars($e['nama']); ?></h5>
                        <div class="deskripsi">
                            <?php echo nl2br(htmlspecialchars($e['deskripsi'] ?: 'Kegiatan ekstrakurikuler yang menarik dan edukatif')); ?>
                        </div>
                        <div class="pembimbing-info">
                            <strong><i class="fas fa-user-tie me-2"></i>Pembimbing</strong>
                            <?php echo htmlspecialchars($e['pembimbing'] ?: 'Staff Sekolah'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($eks_list)): ?>
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-info-circle fa-2x mb-3" style="color: #667eea;"></i>
                <p style="font-size: 1.1rem; color: #666;">Belum ada data ekstrakurikuler yang ditampilkan.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/lib/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
<?php include 'footer.php'; ?>
