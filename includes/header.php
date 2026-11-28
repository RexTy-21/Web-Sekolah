<?php
$pageTitle = $pageTitle ?? 'SMAN 1 MAJALAYA';
$extraStyles = $extraStyles ?? '';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(base_url('images/logo.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --biru-tua: #0a1e46;
            --biru-utama: #143678;
            --biru-muda: #2563eb;
            --aksen-cyan: #0ea5e9;
            --latar: #f8fafc;
        }
        body {
            background-color: var(--latar);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main { flex: 1; }
        .navbar-custom {
            background: rgba(10, 30, 70, 0.97);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-custom .navbar-brand {
            color: #ffffff !important;
            letter-spacing: 0.3px;
        }
        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.12);
        }
        .btn-custom {
            background: linear-gradient(135deg, var(--biru-muda), var(--aksen-cyan));
            border: none;
            color: white;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
            color: white;
        }
        .page-banner {
            background: linear-gradient(135deg, #0a1e46 0%, #163b82 100%);
            color: white;
            padding: 3.5rem 0;
        }
        .section-divider {
            width: 56px;
            height: 4px;
            background: linear-gradient(90deg, var(--biru-muda), var(--aksen-cyan));
            border-radius: 99px;
        }
        footer {
            background-color: var(--biru-tua);
            color: rgba(255, 255, 255, 0.85);
        }
        footer a {
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            transition: color 0.2s;
        }
        footer a:hover { color: #ffffff; }
    </style>
    <?= $extraStyles ?>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-3 shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-inline-flex align-items-center" href="<?= e(base_url('index.php')) ?>">
                <img src="<?= e(base_url('images/logo.png')) ?>" alt="Logo SMAN 1 MAJALAYA" width="40" height="40" class="rounded-circle bg-white p-1 me-2">
                <div class="lh-sm">
                    <span class="d-block fs-6 fw-bold">SMAN 1 MAJALAYA</span>
                    <small class="d-block fw-normal text-white-50" style="font-size: 0.72rem;">Kabupaten Karawang</small>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $currentPage === 'berita.php' ? 'active' : '' ?>" href="<?= e(base_url('berita.php')) ?>">Berita &amp; Informasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $currentPage === 'galeri.php' ? 'active' : '' ?>" href="<?= e(base_url('galeri.php')) ?>">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= $currentPage === 'ppdb.php' ? 'active' : '' ?>" href="<?= e(base_url('ppdb.php')) ?>">PPDB Online</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-outline-light btn-sm px-3 py-2 fw-semibold rounded-pill" href="<?= e(base_url('login.php')) ?>">
                            <i class="fa-solid fa-user-shield me-1"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
