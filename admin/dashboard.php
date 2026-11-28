<?php

require_once __DIR__ . '/../includes/helpers.php';

require_admin();

$pdo = get_db();
ensure_beritas_table($pdo);

/**
 * Validasi dan simpan file gambar upload (JPG/PNG maksimal 2 MB).
 */
function handle_image_upload(?array $file, string $subDir): array
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Terjadi kesalahan saat mengunggah gambar.'];
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran file gambar maksimal 2 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Format gambar harus JPG atau PNG.'];
    }

    $uploadDir = __DIR__ . '/../images/' . $subDir;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $namaFile = time() . '_' . $safeBase . '.' . $allowedMimes[$mime];
    $targetPath = $uploadDir . '/' . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar ke server.'];
    }

    return ['ok' => true, 'path' => 'images/' . $subDir . '/' . $namaFile];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete_pendaftar') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM calon_siswas WHERE id = :id');
            $stmt->execute([':id' => $id]);
            set_flash('sukses', 'Data pendaftar berhasil dihapus.');
        }
        redirect('admin/dashboard.php');
    }

    if ($action === 'store_berita') {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? 'Berita'));
        $isi = trim((string) ($_POST['isi'] ?? ''));
        $allowedCategories = ['Berita', 'Pengumuman', 'Prestasi'];

        if (!in_array($kategori, $allowedCategories, true)) {
            $kategori = 'Berita';
        }

        if ($judul === '' || $isi === '') {
            set_flash('error_berita', 'Judul dan isi berita wajib diisi.');
            set_flash('active_tab', 'berita');
            redirect('admin/dashboard.php');
        }

        $upload = handle_image_upload($_FILES['gambar'] ?? null, 'berita');
        if (!$upload['ok']) {
            set_flash('error_berita', $upload['error']);
            set_flash('active_tab', 'berita');
            redirect('admin/dashboard.php');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO beritas (judul, kategori, isi, gambar, created_at, updated_at)
             VALUES (:judul, :kategori, :isi, :gambar, NOW(), NOW())'
        );
        $stmt->execute([
            ':judul' => $judul,
            ':kategori' => $kategori,
            ':isi' => $isi,
            ':gambar' => $upload['path'],
        ]);

        set_flash('sukses_berita', 'Berita & informasi berhasil dipublikasikan!');
        set_flash('active_tab', 'berita');
        redirect('admin/dashboard.php');
    }

    if ($action === 'delete_berita') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('SELECT gambar FROM beritas WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $beritaItem = $stmt->fetch();

            if ($beritaItem) {
                if (!empty($beritaItem['gambar'])) {
                    $filePath = __DIR__ . '/../' . ltrim($beritaItem['gambar'], '/');
                    if (is_file($filePath)) {
                        unlink($filePath);
                    }
                }
                $delStmt = $pdo->prepare('DELETE FROM beritas WHERE id = :id');
                $delStmt->execute([':id' => $id]);
                set_flash('sukses_berita', 'Berita berhasil dihapus.');
            }
        }
        set_flash('active_tab', 'berita');
        redirect('admin/dashboard.php');
    }

    if ($action === 'store_galeri') {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $file = $_FILES['foto'] ?? null;

        if ($judul === '' || $deskripsi === '' || !$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            set_flash('error_galeri', 'Judul, deskripsi, dan file foto wajib diisi.');
            set_flash('active_tab', 'galeri');
            redirect('admin/dashboard.php');
        }

        $upload = handle_image_upload($file, 'galeri');
        if (!$upload['ok'] || $upload['path'] === null) {
            set_flash('error_galeri', $upload['error'] ?? 'File foto tidak valid.');
            set_flash('active_tab', 'galeri');
            redirect('admin/dashboard.php');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO galeris (judul, deskripsi, foto, created_at, updated_at)
             VALUES (:judul, :deskripsi, :foto, NOW(), NOW())'
        );
        $stmt->execute([
            ':judul' => $judul,
            ':deskripsi' => $deskripsi,
            ':foto' => $upload['path'],
        ]);

        set_flash('sukses_galeri', 'Foto galeri berhasil ditambahkan!');
        set_flash('active_tab', 'galeri');
        redirect('admin/dashboard.php');
    }

    if ($action === 'delete_galeri') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('SELECT foto FROM galeris WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $galeriItem = $stmt->fetch();

            if ($galeriItem) {
                $filePath = __DIR__ . '/../' . ltrim($galeriItem['foto'], '/');
                if (is_file($filePath)) {
                    unlink($filePath);
                }

                $delStmt = $pdo->prepare('DELETE FROM galeris WHERE id = :id');
                $delStmt->execute([':id' => $id]);
                set_flash('sukses_galeri', 'Foto galeri berhasil dihapus.');
            }
        }
        set_flash('active_tab', 'galeri');
        redirect('admin/dashboard.php');
    }
}

$pendaftar = $pdo->query('SELECT id, nama_lengkap, nisn, asal_sekolah, nomor_hp, alamat, created_at FROM calon_siswas ORDER BY created_at DESC')->fetchAll();
$beritas = $pdo->query('SELECT id, judul, kategori, isi, gambar, created_at FROM beritas ORDER BY created_at DESC')->fetchAll();
$galeri = $pdo->query('SELECT id, judul, deskripsi, foto, created_at FROM galeris ORDER BY created_at DESC')->fetchAll();

$sukses = get_flash('sukses');
$suksesBerita = get_flash('sukses_berita');
$errorBerita = get_flash('error_berita');
$suksesGaleri = get_flash('sukses_galeri');
$errorGaleri = get_flash('error_galeri');
$activeTab = get_flash('active_tab', 'ppdb');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMAN 1 MAJALAYA</title>
    <link rel="icon" type="image/png" href="<?= e(base_url('images/logo.png')) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background-color: #0a1e46; min-height: 100vh; color: white; position: fixed; width: 260px; top: 0; left: 0; }
        .sidebar .nav-link { color: rgba(255,255,255,0.78); padding: 12px 18px; font-weight: 600; border-radius: 8px; margin-bottom: 6px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #2563eb; color: white; }
        .main-content { margin-left: 260px; padding: 30px; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: relative; min-height: auto; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigasi -->
    <div class="sidebar p-3 shadow d-flex flex-column">
        <div class="text-center py-3 border-bottom border-light border-opacity-25 mb-4">
            <img src="<?= e(base_url('images/logo.png')) ?>" alt="Logo SMAN 1 MAJALAYA" width="52" height="52" class="rounded-circle bg-white p-1 mb-2">
            <h5 class="fw-bold mb-0">Panel Admin</h5>
            <small class="text-white-50">SMAN 1 MAJALAYA</small>
        </div>
        <ul class="nav nav-pills flex-column mb-auto" id="adminTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link <?= $activeTab === 'ppdb' ? 'active' : '' ?> w-100 text-start" id="ppdb-tab" data-bs-toggle="tab" data-bs-target="#ppdb-pane" type="button" role="tab">
                    <i class="fa-solid fa-users-line me-2"></i> Data PPDB
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $activeTab === 'berita' ? 'active' : '' ?> w-100 text-start" id="berita-tab" data-bs-toggle="tab" data-bs-target="#berita-pane" type="button" role="tab">
                    <i class="fa-regular fa-newspaper me-2"></i> Berita &amp; Informasi
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $activeTab === 'galeri' ? 'active' : '' ?> w-100 text-start" id="galeri-tab" data-bs-toggle="tab" data-bs-target="#galeri-pane" type="button" role="tab">
                    <i class="fa-solid fa-images me-2"></i> Kelola Galeri
                </button>
            </li>
        </ul>
        <hr class="border-light border-opacity-25 my-4">
        <div class="d-grid gap-2">
            <a href="<?= e(base_url('index.php')) ?>" target="_blank" class="btn btn-outline-light btn-sm fw-semibold"><i class="fa-solid fa-globe me-2"></i> Lihat Web Utama</a>
            <a href="<?= e(base_url('logout.php')) ?>" class="btn btn-danger btn-sm fw-semibold"><i class="fa-solid fa-power-off me-2"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <!-- Ringkasan Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold">Total Pendaftar PPDB</small>
                            <h3 class="fw-bold mb-0 text-primary"><?= count($pendaftar) ?></h3>
                        </div>
                        <i class="fa-solid fa-users fs-2 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold">Berita &amp; Informasi</small>
                            <h3 class="fw-bold mb-0 text-success"><?= count($beritas) ?></h3>
                        </div>
                        <i class="fa-regular fa-newspaper fs-2 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold">Foto Galeri</small>
                            <h3 class="fw-bold mb-0 text-info"><?= count($galeri) ?></h3>
                        </div>
                        <i class="fa-solid fa-images fs-2 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-content" id="adminTabContent">

            <!-- TAB 1: DATA PPDB -->
            <div class="tab-pane fade <?= $activeTab === 'ppdb' ? 'show active' : '' ?>" id="ppdb-pane" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Manajemen PPDB Siswa Baru</h3>
                        <p class="text-muted small mb-0">Daftar calon siswa yang masuk melalui formulir pendaftaran web.</p>
                    </div>
                </div>

                <?php if ($sukses): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= e($sukses) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3 px-3">No</th>
                                        <th class="py-3">Nama Lengkap</th>
                                        <th class="py-3">NISN</th>
                                        <th class="py-3">Asal Sekolah</th>
                                        <th class="py-3">No. WhatsApp</th>
                                        <th class="py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pendaftar)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-5">Belum ada data pendaftar masuk.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($pendaftar as $index => $siswa): ?>
                                            <tr>
                                                <td class="px-3"><?= $index + 1 ?></td>
                                                <td class="fw-bold text-dark"><?= e($siswa['nama_lengkap']) ?></td>
                                                <td><?= e($siswa['nisn']) ?></td>
                                                <td><?= e($siswa['asal_sekolah']) ?></td>
                                                <td>
                                                    <a href="https://wa.me/<?= e($siswa['nomor_hp']) ?>" target="_blank" class="text-decoration-none fw-semibold text-success">
                                                        <i class="fa-brands fa-whatsapp me-1"></i> <?= e($siswa['nomor_hp']) ?>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    <form action="<?= e(base_url('admin/dashboard.php')) ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="action" value="delete_pendaftar">
                                                        <input type="hidden" name="id" value="<?= (int) $siswa['id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2"><i class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: BERITA & INFORMASI -->
            <div class="tab-pane fade <?= $activeTab === 'berita' ? 'show active' : '' ?>" id="berita-pane" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Manajemen Berita &amp; Informasi</h3>
                        <p class="text-muted small mb-0">Tambahkan berita, pengumuman, atau prestasi sekolah untuk ditampilkan di website.</p>
                    </div>
                    <button class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBerita">
                        <i class="fa-solid fa-plus me-2"></i> Tambah Berita
                    </button>
                </div>

                <?php if ($suksesBerita): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= e($suksesBerita) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errorBerita): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= e($errorBerita) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <?php if (empty($beritas)): ?>
                        <div class="col-12 text-center text-muted py-5">
                            <p class="fs-5">Belum ada berita atau informasi yang ditambahkan.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($beritas as $item): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">
                                    <?php if (!empty($item['gambar'])): ?>
                                        <img src="<?= e(base_url($item['gambar'])) ?>" class="card-img-top" style="height: 180px; object-fit: contain; background-color: #f1f5f9;" alt="<?= e($item['judul']) ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center text-white" style="height: 180px; background: linear-gradient(135deg, #0a1e46, #2563eb);">
                                            <i class="fa-regular fa-newspaper fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-primary"><?= e($item['kategori']) ?></span>
                                            <small class="text-muted"><?= e(format_tanggal($item['created_at'])) ?></small>
                                        </div>
                                        <h5 class="fw-bold text-dark"><?= e($item['judul']) ?></h5>
                                        <p class="text-muted small mb-3 flex-grow-1"><?= e(excerpt($item['isi'], 110)) ?></p>
                                        <div class="d-flex gap-2">
                                            <a href="<?= e(base_url('berita.php?id=' . (int) $item['id'])) ?>" target="_blank" class="btn btn-sm btn-outline-primary w-50 fw-semibold">
                                                <i class="fa-regular fa-eye me-1"></i> Lihat
                                            </a>
                                            <form action="<?= e(base_url('admin/dashboard.php')) ?>" method="POST" class="w-50" onsubmit="return confirm('Hapus berita ini?')">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="delete_berita">
                                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger w-100 fw-semibold"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB 3: KELOLA GALERI -->
            <div class="tab-pane fade <?= $activeTab === 'galeri' ? 'show active' : '' ?>" id="galeri-pane" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Manajemen Foto Galeri</h3>
                        <p class="text-muted small mb-0">Tambah atau hapus foto kegiatan sekolah yang tampil di halaman publik.</p>
                    </div>
                    <button class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahFoto">
                        <i class="fa-solid fa-plus me-2"></i> Upload Foto Baru
                    </button>
                </div>

                <?php if ($suksesGaleri): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= e($suksesGaleri) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errorGaleri): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= e($errorGaleri) ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <?php if (empty($galeri)): ?>
                        <div class="col-12 text-center text-muted py-5">
                            <p class="fs-5">Belum ada foto galeri yang diunggah.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($galeri as $item): ?>
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">
                                    <img src="<?= e(base_url($item['foto'])) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= e($item['judul']) ?>">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-dark"><?= e($item['judul']) ?></h5>
                                        <p class="text-muted small mb-3"><?= e($item['deskripsi']) ?></p>
                                        <form action="<?= e(base_url('admin/dashboard.php')) ?>" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_galeri">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger w-100 fw-semibold"><i class="fa-solid fa-trash me-1"></i> Hapus Foto</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL POPUP TAMBAH BERITA -->
    <div class="modal fade" id="modalTambahBerita" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fa-regular fa-newspaper me-2"></i>Tambah Berita &amp; Informasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= e(base_url('admin/dashboard.php')) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="store_berita">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Judul Berita / Informasi</label>
                                <input type="text" name="judul" class="form-control" placeholder="Contoh: Jadwal Pembagian Rapor Semester Genap" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="Berita">Berita</option>
                                    <option value="Pengumuman">Pengumuman</option>
                                    <option value="Prestasi">Prestasi</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Isi Berita / Informasi</label>
                                <textarea name="isi" class="form-control" rows="6" placeholder="Tulis isi berita atau informasi lengkap di sini..." required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Gambar Pendukung (Opsional, JPG/PNG maks. 2 MB)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">Publikasikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP UPLOAD FOTO GALERI -->
    <div class="modal fade" id="modalTambahFoto" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Foto Galeri</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= e(base_url('admin/dashboard.php')) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="store_galeri">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Kegiatan</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Upacara Hari Pahlawan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan / Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan secara singkat kegiatan di foto ini..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih File Foto (JPG/PNG)</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">Simpan &amp; Unggah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
