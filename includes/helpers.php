<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menghasilkan URL berbasis root aplikasi secara otomatis
 * (mendukung virtual host maupun subfolder seperti /websekolah-porto).
 */
function base_url(string $path = ''): string
{
    static $base = null;

    if ($base === null) {
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
        $appRoot = realpath(__DIR__ . '/..');

        if ($docRoot && $appRoot) {
            $docRootNorm = rtrim(str_replace('\\', '/', $docRoot), '/');
            $appRootNorm = rtrim(str_replace('\\', '/', $appRoot), '/');

            if (str_starts_with($appRootNorm, $docRootNorm)) {
                $base = substr($appRootNorm, strlen($docRootNorm));
            } else {
                $base = '';
            }
        } else {
            $base = '';
        }
    }

    $cleanPath = ltrim($path, '/');
    return $base . ($cleanPath !== '' ? '/' . $cleanPath : '/');
}

/**
 * Redirect ke path internal aplikasi dan hentikan eksekusi.
 */
function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Ambil atau buat CSRF token pada session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

/**
 * Render input hidden CSRF token untuk form HTML.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/**
 * Validasi CSRF token pada request POST.
 */
function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    $sessionToken = $_SESSION['_csrf_token'] ?? '';

    if (!is_string($token) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
        http_response_code(419);
        exit('Sesi kedaluwarsa atau token CSRF tidak valid. Silakan muat ulang halaman.');
    }
}

/**
 * Simpan pesan flash sementara di session.
 */
function set_flash(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

/**
 * Ambil dan hapus pesan flash dari session.
 */
function get_flash(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['_flash'][$key])) {
        return $default;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/**
 * Cek apakah admin sudah login.
 */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']['id']);
}

/**
 * Paksa autentikasi admin sebelum mengakses halaman terproteksi.
 */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses dashboard admin.');
        redirect('login.php');
    }
}

/**
 * Pastikan tabel beritas tersedia di database.
 */
function ensure_beritas_table(PDO $pdo): void
{
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `beritas` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `judul` VARCHAR(255) NOT NULL,
            `kategori` VARCHAR(50) NOT NULL DEFAULT 'Berita',
            `isi` TEXT NOT NULL,
            `gambar` VARCHAR(255) NULL DEFAULT NULL,
            `created_at` TIMESTAMP NULL DEFAULT NULL,
            `updated_at` TIMESTAMP NULL DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

/**
 * Format tanggal Indonesia sederhana dari timestamp database.
 */
function format_tanggal(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Potong teks panjang menjadi ringkasan singkat.
 */
function excerpt(string $text, int $limit = 140): string
{
    $clean = trim(strip_tags($text));
    if (mb_strlen($clean) <= $limit) {
        return $clean;
    }
    return mb_substr($clean, 0, $limit) . '...';
}
