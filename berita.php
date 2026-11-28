<?php

require_once __DIR__ . '/includes/helpers.php';

$pdo = get_db();
ensure_beritas_table($pdo);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

function badge_kategori(string $kategori): string
{
    return match ($kategori) {
        'Pengumuman' => 'bg-warning text-dark',
        'Prestasi' => 'bg-success',
        default => 'bg-primary',
    };
}

$extraStyles = <<<'HTML'
<style>
    .berita-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .berita-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 30px rgba(10, 30, 70, 0.1) !important;
    }
    .berita-thumb {
        height: 220px;
        object-fit: contain;
        background-color: #f1f5f9;
        width: 100%;
    }
    .berita-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #0a1e46 0%, #2563eb 100%);
        color: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
    }
</style>
HTML;

if ($id) {
    $stmt = $pdo->prepare('SELECT id, judul, kategori, isi, gambar, created_at FROM beritas WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $artikel = $stmt->fetch();

    if (!$artikel) {
        set_flash('error_berita', 'Berita atau informasi yang Anda cari tidak ditemukan.');
        redirect('berita.php');
    }

    $lainnyaStmt = $pdo->prepare('SELECT id, judul, kategori, created_at FROM beritas WHERE id != :id ORDER BY created_at DESC LIMIT 4');
    $lainnyaStmt->execute([':id' => $id]);
    $beritaLainnya = $lainnyaStmt->fetchAll();

    $pageTitle = e($artikel['judul']) . ' - SMAN 1 MAJALAYA';
    require __DIR__ . '/includes/header.php';
    ?>

    <section class="page-banner py-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2 small">
                    <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= e(base_url('berita.php')) ?>" class="text-white-50 text-decoration-none">Berita &amp; Informasi</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Detail</li>
                </ol>
            </nav>
            <span class="badge <?= badge_kategori($artikel['kategori']) ?> mb-2 px-3 py-2"><?= e($artikel['kategori']) ?></span>
            <h1 class="fw-bold h2 mb-2"><?= e($artikel['judul']) ?></h1>
            <p class="text-white-50 small mb-0"><i class="fa-regular fa-calendar me-2"></i>Dipublikasikan pada <?= e(format_tanggal($artikel['created_at'])) ?></p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <?php if (!empty($artikel['gambar'])): ?>
                        <img src="<?= e(base_url($artikel['gambar'])) ?>" alt="<?= e($artikel['judul']) ?>" class="img-fluid rounded-3 mb-4 w-100 h-auto">
                    <?php endif; ?>
                    <div class="fs-6 text-secondary" style="line-height: 1.85;">
                        <?= nl2br(e($artikel['isi'])) ?>
                    </div>
                    <hr class="my-4">
                    <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Daftar Berita
                    </a>
                </article>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3" style="color: #0a1e46;">Berita &amp; Info Lainnya</h5>
                    <?php if (empty($beritaLainnya)): ?>
                        <p class="text-muted small mb-0">Belum ada berita lainnya.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($beritaLainnya as $lain): ?>
                                <a href="<?= e(base_url('berita.php?id=' . (int) $lain['id'])) ?>" class="list-group-item list-group-item-action px-0 py-3">
                                    <span class="badge <?= badge_kategori($lain['kategori']) ?> mb-1" style="font-size: 0.7rem;"><?= e($lain['kategori']) ?></span>
                                    <h6 class="fw-semibold text-dark mb-1"><?= e($lain['judul']) ?></h6>
                                    <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><?= e(format_tanggal($lain['created_at'])) ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$kategoriFilter = trim((string) ($_GET['kategori'] ?? ''));
$search = trim((string) ($_GET['q'] ?? ''));
$allowedCategories = ['Berita', 'Pengumuman', 'Prestasi'];

$sql = 'SELECT id, judul, kategori, isi, gambar, created_at FROM beritas WHERE 1=1';
$params = [];

if (in_array($kategoriFilter, $allowedCategories, true)) {
    $sql .= ' AND kategori = :kategori';
    $params[':kategori'] = $kategoriFilter;
} else {
    $kategoriFilter = '';
}

if ($search !== '') {
    $sql .= ' AND (judul LIKE :q1 OR isi LIKE :q2)';
    $params[':q1'] = '%' . $search . '%';
    $params[':q2'] = '%' . $search . '%';
}

$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$beritas = $stmt->fetchAll();

$errorBerita = get_flash('error_berita');
$pageTitle = 'Berita & Informasi - SMAN 1 MAJALAYA';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner text-center">
    <div class="container">
        <span class="badge bg-info bg-opacity-25 text-info px-3 py-2 rounded-pill mb-3 fw-semibold">Pusat Informasi Sekolah</span>
        <h1 class="fw-bold mb-2">Berita &amp; Informasi</h1>
        <p class="text-white-50 mb-0 mx-auto" style="max-width: 600px;">
            Ikuti kabar terbaru, pengumuman resmi, dan prestasi siswa-siswi SMAN 1 MAJALAYA.
        </p>
    </div>
</section>

<div class="container py-5">
    <?php if ($errorBerita): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?= e($errorBerita) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filter & Pencarian -->
    <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4 bg-white">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= e(base_url('berita.php' . ($search !== '' ? '?q=' . urlencode($search) : ''))) ?>"
                       class="btn btn-sm rounded-pill px-3 fw-semibold <?= $kategoriFilter === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        Semua
                    </a>
                    <?php foreach ($allowedCategories as $kat): ?>
                        <?php
                        $qs = '?kategori=' . urlencode($kat) . ($search !== '' ? '&q=' . urlencode($search) : '');
                        ?>
                        <a href="<?= e(base_url('berita.php' . $qs)) ?>"
                           class="btn btn-sm rounded-pill px-3 fw-semibold <?= $kategoriFilter === $kat ? 'btn-primary' : 'btn-outline-secondary' ?>">
                            <?= e($kat) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <form action="<?= e(base_url('berita.php')) ?>" method="GET" class="d-flex gap-2">
                    <?php if ($kategoriFilter !== ''): ?>
                        <input type="hidden" name="kategori" value="<?= e($kategoriFilter) ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari berita atau pengumuman..." value="<?= e($search) ?>">
                    <button type="submit" class="btn btn-custom btn-sm rounded-pill px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Berita -->
    <div class="row g-4">
        <?php if (empty($beritas)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <i class="fa-regular fa-newspaper fs-1 text-muted mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Berita atau Informasi</h5>
                    <p class="text-muted mb-0">Belum ada artikel yang dipublikasikan<?= $search !== '' || $kategoriFilter !== '' ? ' untuk filter ini' : '' ?>.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($beritas as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card berita-card shadow-sm h-100 bg-white">
                        <?php if (!empty($item['gambar'])): ?>
                            <img src="<?= e(base_url($item['gambar'])) ?>" class="berita-thumb" alt="<?= e($item['judul']) ?>">
                        <?php else: ?>
                            <div class="berita-placeholder">
                                <i class="fa-regular fa-newspaper"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge <?= badge_kategori($item['kategori']) ?> px-2 py-1"><?= e($item['kategori']) ?></span>
                                <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= e(format_tanggal($item['created_at'])) ?></small>
                            </div>
                            <h5 class="fw-bold text-dark mb-2"><?= e($item['judul']) ?></h5>
                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.65;">
                                <?= e(excerpt($item['isi'], 125)) ?>
                            </p>
                            <a href="<?= e(base_url('berita.php?id=' . (int) $item['id'])) ?>" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold align-self-start px-3">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
