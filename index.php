<?php

require_once __DIR__ . '/includes/helpers.php';

$pdo = get_db();
ensure_beritas_table($pdo);
$beritaTerbaru = $pdo->query('SELECT id, judul, kategori, isi, gambar, created_at FROM beritas ORDER BY created_at DESC LIMIT 3')->fetchAll();

$pageTitle = 'Beranda - SMAN 1 MAJALAYA';
$heroBg = e(base_url('images/dashboard.jpg'));
$extraStyles = <<<HTML
<style>
    .hero-section {
        background: linear-gradient(120deg, rgba(10, 30, 70, 0.9) 0%, rgba(20, 54, 120, 0.78) 100%),
                    url('{$heroBg}') center/cover no-repeat;
        min-height: 76vh;
        display: flex;
        align-items: center;
        color: white;
    }
    .feature-strip {
        margin-top: -42px;
        position: relative;
        z-index: 2;
    }
    .card-kegiatan {
        border: none;
        border-radius: 16px;
        border-top: 4px solid var(--biru-muda);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card-kegiatan:hover {
        transform: translateY(-8px);
        box-shadow: 0 14px 28px rgba(10, 30, 70, 0.08) !important;
    }
    .icon-bulat {
        width: 62px; height: 62px;
        background: linear-gradient(135deg, var(--biru-muda), var(--aksen-cyan));
        color: white;
        display: flex; align-items: center; justify-content: center;
        border-radius: 16px; font-size: 1.5rem; margin-bottom: 16px;
    }
    .berita-home-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease;
    }
    .berita-home-card:hover { transform: translateY(-5px); }
</style>
HTML;

require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-info bg-opacity-25 text-info px-3 py-2 rounded-pill mb-3 fw-semibold">
                    <i class="fa-solid fa-graduation-cap me-1"></i> Penerimaan Peserta Didik Baru 2026/2027
                </span>
                <h1 class="display-4 fw-bold mb-3 lh-sm">Masa Depan Gemilang Dimulai Dari Sini</h1>
                <p class="lead text-white-75 mb-4" style="max-width: 620px;">
                    SMAN 1 MAJALAYA berdedikasi menciptakan generasi berakhlak, cerdas, dan mandiri yang siap menghadapi tantangan global melalui pendidikan berkualitas.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(base_url('ppdb.php')) ?>" class="btn btn-custom btn-lg px-4 py-3 rounded-pill shadow-sm">
                        <i class="fa-solid fa-user-plus me-2"></i>Daftar PPDB Sekarang
                    </a>
                    <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-semibold">
                        <i class="fa-regular fa-newspaper me-2"></i>Berita &amp; Informasi
                    </a>
                    <a href="<?= e(base_url('galeri.php')) ?>" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-semibold">
                        <i class="fa-regular fa-images me-2"></i>Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Highlight Strip -->
<section class="container feature-strip mb-5">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100 bg-white text-center">
                <i class="fa-solid fa-award fs-2 text-primary mb-2"></i>
                <h6 class="fw-bold mb-1" style="color: #0a1e46;">Terakreditasi B</h6>
                <small class="text-muted">Standar mutu pendidikan unggul</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100 bg-white text-center">
                <i class="fa-solid fa-laptop-code fs-2 text-info mb-2"></i>
                <h6 class="fw-bold mb-1" style="color: #0a1e46;">Berbasis Digital</h6>
                <small class="text-muted">Laboratorium komputer &amp; PPDB online</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100 bg-white text-center">
                <i class="fa-solid fa-users fs-2 text-success mb-2"></i>
                <h6 class="fw-bold mb-1" style="color: #0a1e46;">Guru Profesional</h6>
                <small class="text-muted">Pendidik berpengalaman &amp; berdedikasi</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100 bg-white text-center">
                <i class="fa-solid fa-trophy fs-2 text-warning mb-2"></i>
                <h6 class="fw-bold mb-1" style="color: #0a1e46;">Aktif Berprestasi</h6>
                <small class="text-muted">Akademik &amp; ekstrakurikuler juara</small>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah & Informasi -->
<section class="container my-5 py-3">
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <img src="<?= e(base_url('images/halaman.jpg')) ?>" class="img-fluid rounded-4 shadow" alt="Gedung SMAN 1 MAJALAYA">
        </div>
        <div class="col-md-6 px-md-4">
            <span class="text-primary fw-bold small text-uppercase">Tentang Kami</span>
            <h2 class="fw-bold mt-1 mb-2" style="color: #0a1e46;">Profil &amp; Sejarah Sekolah</h2>
            <div class="section-divider mb-3"></div>
            <p class="text-muted" style="line-height: 1.85;">
                Didirikan pada tahun 1990, SMAN 1 MAJALAYA berawal dari komitmen untuk menghadirkan fasilitas pembelajaran terbaik di Kabupaten Karawang. Hingga kini, kami terus berinovasi dan telah mencetak ribuan alumni yang berhasil melanjutkan ke perguruan tinggi ternama serta berkarya di berbagai bidang profesional.
            </p>
            <a href="<?= e(base_url('galeri.php')) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold mt-2">
                <i class="fa-regular fa-images me-2"></i>Lihat Galeri Kegiatan
            </a>
        </div>
    </div>
</section>

<!-- Kegiatan Unggulan -->
<section class="bg-white py-5 border-top border-bottom">
    <div class="container py-2">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold small text-uppercase">Ekstrakurikuler</span>
            <h2 class="fw-bold mt-1" style="color: #0a1e46;">Kegiatan Unggulan</h2>
            <div class="section-divider mx-auto my-2"></div>
            <p class="text-muted mb-0">Fasilitas dan wadah pengembangan minat serta bakat siswa.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-kegiatan shadow-sm h-100 p-4 text-center bg-light">
                    <div class="d-flex justify-content-center"><div class="icon-bulat"><i class="fa-solid fa-laptop-code"></i></div></div>
                    <h5 class="fw-bold" style="color: #0a1e46;">Klub Informatika</h5>
                    <p class="text-muted small mb-0">Pembelajaran dasar pemrograman, desain UI/UX, dan pengembangan kreativitas digital.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-kegiatan shadow-sm h-100 p-4 text-center bg-light">
                    <div class="d-flex justify-content-center"><div class="icon-bulat"><i class="fa-solid fa-campground"></i></div></div>
                    <h5 class="fw-bold" style="color: #0a1e46;">Pramuka &amp; PMR</h5>
                    <p class="text-muted small mb-0">Melatih kepemimpinan, kedisiplinan, kemandirian, serta rasa empati terhadap sesama.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-kegiatan shadow-sm h-100 p-4 text-center bg-light">
                    <div class="d-flex justify-content-center"><div class="icon-bulat"><i class="fa-solid fa-medal"></i></div></div>
                    <h5 class="fw-bold" style="color: #0a1e46;">Porseni Tahunan</h5>
                    <p class="text-muted small mb-0">Pekan olahraga dan seni sebagai ajang unjuk bakat serta sportivitas antar siswa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita & Informasi Terbaru -->
<section class="container my-5 py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <span class="text-primary fw-bold small text-uppercase">Kabar Sekolah</span>
            <h2 class="fw-bold mt-1 mb-0" style="color: #0a1e46;">Berita &amp; Informasi Terbaru</h2>
        </div>
        <a href="<?= e(base_url('berita.php')) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
            Lihat Semua Berita <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php if (empty($beritaTerbaru)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                    <p class="text-muted mb-0">Belum ada berita atau informasi terbaru saat ini.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($beritaTerbaru as $item): ?>
                <div class="col-md-4">
                    <div class="card berita-home-card shadow-sm h-100 bg-white">
                        <?php if (!empty($item['gambar'])): ?>
                            <img src="<?= e(base_url($item['gambar'])) ?>" class="w-100" style="height: 210px; object-fit: contain; background-color: #f1f5f9;" alt="<?= e($item['judul']) ?>">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center text-white" style="height: 190px; background: linear-gradient(135deg, #0a1e46, #2563eb);">
                                <i class="fa-regular fa-newspaper fs-1"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1"><?= e($item['kategori']) ?></span>
                                <small class="text-muted"><?= e(format_tanggal($item['created_at'])) ?></small>
                            </div>
                            <h5 class="fw-bold text-dark mb-2"><?= e($item['judul']) ?></h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?= e(excerpt($item['isi'], 105)) ?></p>
                            <a href="<?= e(base_url('berita.php?id=' . (int) $item['id'])) ?>" class="fw-semibold small text-decoration-none">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Informasi Kontak & Lokasi Sekolah -->
<section class="container my-5 py-3">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <span class="text-primary fw-bold small text-uppercase">Kontak</span>
            <h2 class="fw-bold mt-1 mb-2" style="color: #0a1e46;">Hubungi &amp; Kunjungi Kami</h2>
            <div class="section-divider mb-3"></div>
            <p class="text-muted mb-4">Punya pertanyaan seputar pendaftaran PPDB atau fasilitas sekolah? Silakan hubungi layanan informasi kami atau datang langsung ke sekolah.</p>

            <ul class="list-unstyled text-secondary d-grid gap-3">
                <li class="d-flex align-items-start">
                    <div class="me-3 text-primary fs-5"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <strong class="text-dark">Alamat Sekolah:</strong><br>
                        Perum Citra Kebun Mas, Kec. Majalaya, Kab. Karawang, Prov. Jawa Barat
                    </div>
                </li>
                <li class="d-flex align-items-start">
                    <div class="me-3 text-primary fs-5"><i class="fa-solid fa-phone-volume"></i></div>
                    <div>
                        <strong class="text-dark">Telepon:</strong><br>
                        0267-8402699
                    </div>
                </li>
                <li class="d-flex align-items-start">
                    <div class="me-3 text-primary fs-5"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <strong class="text-dark">Email Resmi:</strong><br>
                        smansatumajalaya.karawang@gmail.com
                    </div>
                </li>
            </ul>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow p-4 p-md-5 rounded-4" style="background: linear-gradient(135deg, #0a1e46 0%, #143678 100%); color: white;">
                <h4 class="fw-bold mb-2"><i class="fa-solid fa-clock me-2 text-info"></i> Jam Operasional Sekolah</h4>
                <p class="text-white-50 small mb-4">Layanan administrasi dan verifikasi berkas PPDB buka pada:</p>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom border-light border-opacity-10">
                        <span>Senin - Kamis</span>
                        <span class="fw-semibold">07:30 - 15:00 WIB</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom border-light border-opacity-10">
                        <span>Jumat</span>
                        <span class="fw-semibold">07:30 - 11:30 WIB</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span>Sabtu - Minggu</span>
                        <span class="text-warning fw-semibold">Libur / Tutup</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
