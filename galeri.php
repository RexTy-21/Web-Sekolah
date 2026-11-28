<?php

require_once __DIR__ . '/includes/helpers.php';

$pdo = get_db();
$stmt = $pdo->query('SELECT id, judul, deskripsi, foto, created_at FROM galeris ORDER BY created_at DESC');
$galeri = $stmt->fetchAll();

$pageTitle = 'Galeri - SMAN 1 MAJALAYA';
$extraStyles = <<<'HTML'
<style>
    .galeri-item { position: relative; overflow: hidden; border-radius: 16px; cursor: pointer; }
    .galeri-item img { width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s ease; }
    .galeri-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to top, rgba(10, 30, 70, 0.92), rgba(10, 30, 70, 0.4));
        color: white;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        opacity: 0; transition: 0.35s ease; padding: 24px; text-align: center;
    }
    .galeri-item:hover img { transform: scale(1.08); }
    .galeri-item:hover .galeri-overlay { opacity: 1; }
    .galeri-overlay h5 { color: #38bdf8; font-weight: 700; }
</style>
HTML;

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner text-center">
    <div class="container">
        <span class="badge bg-info bg-opacity-25 text-info px-3 py-2 rounded-pill mb-3 fw-semibold">Dokumentasi Kegiatan</span>
        <h1 class="fw-bold mb-2">Galeri Sekolah</h1>
        <p class="text-white-50 mb-0 mx-auto" style="max-width: 580px;">
            Momen-momen berharga dan dokumentasi kegiatan di lingkungan SMAN 1 MAJALAYA.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <?php if (empty($galeri)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <i class="fa-regular fa-images fs-1 text-muted mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
                    <p class="text-muted mb-0">Foto kegiatan sekolah akan ditampilkan di halaman ini.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($galeri as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="galeri-item shadow-sm bg-white">
                        <img src="<?= e(base_url($item['foto'])) ?>" alt="<?= e($item['judul']) ?>">
                        <div class="galeri-overlay">
                            <h5><?= e($item['judul']) ?></h5>
                            <p class="mb-0 text-light small"><?= e($item['deskripsi']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
