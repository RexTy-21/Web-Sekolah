<?php

require_once __DIR__ . '/includes/helpers.php';

$errors = [];
$old = [
    'nama_lengkap' => '',
    'nisn' => '',
    'asal_sekolah' => '',
    'nomor_hp' => '',
    'alamat' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $old = [
        'nama_lengkap' => trim((string) ($_POST['nama_lengkap'] ?? '')),
        'nisn' => trim((string) ($_POST['nisn'] ?? '')),
        'asal_sekolah' => trim((string) ($_POST['asal_sekolah'] ?? '')),
        'nomor_hp' => trim((string) ($_POST['nomor_hp'] ?? '')),
        'alamat' => trim((string) ($_POST['alamat'] ?? '')),
    ];

    if ($old['nama_lengkap'] === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if ($old['nisn'] === '') {
        $errors[] = 'NISN wajib diisi.';
    }
    if ($old['asal_sekolah'] === '') {
        $errors[] = 'Asal sekolah wajib diisi.';
    }
    if ($old['nomor_hp'] === '') {
        $errors[] = 'No. WhatsApp wajib diisi.';
    }
    if ($old['alamat'] === '') {
        $errors[] = 'Alamat lengkap wajib diisi.';
    }

    if (empty($errors)) {
        $pdo = get_db();

        $checkStmt = $pdo->prepare('SELECT id FROM calon_siswas WHERE nisn = :nisn LIMIT 1');
        $checkStmt->execute([':nisn' => $old['nisn']]);

        if ($checkStmt->fetch()) {
            $errors[] = 'NISN tersebut sudah terdaftar sebelumnya.';
        } else {
            $insertStmt = $pdo->prepare(
                'INSERT INTO calon_siswas (nama_lengkap, nisn, asal_sekolah, nomor_hp, alamat, created_at, updated_at)
                 VALUES (:nama_lengkap, :nisn, :asal_sekolah, :nomor_hp, :alamat, NOW(), NOW())'
            );
            $insertStmt->execute([
                ':nama_lengkap' => $old['nama_lengkap'],
                ':nisn' => $old['nisn'],
                ':asal_sekolah' => $old['asal_sekolah'],
                ':nomor_hp' => $old['nomor_hp'],
                ':alamat' => $old['alamat'],
            ]);

            set_flash('sukses', 'Mantap! Pendaftaran berhasil dikirim.');
            redirect('ppdb.php');
        }
    }
}

$sukses = get_flash('sukses');
$pageTitle = 'PPDB Online - SMAN 1 MAJALAYA';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner text-center">
    <div class="container">
        <span class="badge bg-info bg-opacity-25 text-info px-3 py-2 rounded-pill mb-3 fw-semibold">Tahun Ajaran 2026/2027</span>
        <h1 class="fw-bold mb-2">PPDB Online SMAN 1 MAJALAYA</h1>
        <p class="text-white-50 mb-0 mx-auto" style="max-width: 600px;">
            Lengkapi formulir pendaftaran di bawah ini dengan data yang benar dan nomor WhatsApp yang aktif.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center g-4">
        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white text-center">
                        <span class="badge bg-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">1</span>
                        <h6 class="fw-bold mb-1">Isi Formulir</h6>
                        <small class="text-muted">Lengkapi biodata &amp; NISN</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white text-center">
                        <span class="badge bg-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">2</span>
                        <h6 class="fw-bold mb-1">Verifikasi Panitia</h6>
                        <small class="text-muted">Data diperiksa oleh admin</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white text-center">
                        <span class="badge bg-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">3</span>
                        <h6 class="fw-bold mb-1">Konfirmasi WA</h6>
                        <small class="text-muted">Informasi lanjutan via WhatsApp</small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white">
                <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #0a1e46, #143678);">
                    <h4 class="mb-0 fw-bold"><i class="fa-solid fa-file-signature me-2"></i>Formulir Pendaftaran Siswa Baru</h4>
                </div>
                <div class="card-body p-4 p-md-5">

                    <?php if ($sukses): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong><i class="fa-solid fa-circle-check me-2"></i>Berhasil!</strong> <?= e($sukses) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong><i class="fa-solid fa-triangle-exclamation me-2"></i>Periksa kembali data Anda:</strong>
                            <ul class="mb-0 mt-1">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= e(base_url('ppdb.php')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control form-control-lg bg-light" placeholder="Masukkan nama lengkap" value="<?= e($old['nama_lengkap']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">NISN</label>
                                <input type="number" name="nisn" class="form-control form-control-lg bg-light" placeholder="Nomor Induk Siswa Nasional" value="<?= e($old['nisn']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="form-control form-control-lg bg-light" placeholder="Contoh: SMPN 2 Majalaya" value="<?= e($old['asal_sekolah']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">No. WhatsApp</label>
                                <input type="text" name="nomor_hp" class="form-control form-control-lg bg-light" placeholder="08xxxxxxxxxx" value="<?= e($old['nomor_hp']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold text-secondary">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control form-control-lg bg-light" rows="3" placeholder="Masukkan alamat domisili saat ini" required><?= e($old['alamat']) ?></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-custom w-100 py-3 fw-bold fs-5 rounded-3">
                                    Kirim Data Pendaftaran <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
