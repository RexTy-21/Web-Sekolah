# Sistem Informasi Profil Sekolah & PPDB Online (PHP Native)

Aplikasi web **SMAN 1 MAJALAYA** yang dibangun menggunakan **PHP Native** (PDO MySQL) dan **Bootstrap 5** untuk manajemen profil sekolah, berita & informasi, galeri kegiatan, serta Pendaftaran Peserta Didik Baru (PPDB) Online.

## Fitur Utama

- **Beranda**: Profil sekolah, sejarah singkat, kegiatan unggulan, berita terbaru, kontak, dan jam operasional.
- **Berita & Informasi**: Daftar berita, pengumuman, dan prestasi sekolah dengan filter kategori, pencarian, serta halaman detail.
- **Galeri Sekolah**: Dokumentasi foto kegiatan sekolah.
- **PPDB Online**: Formulir pendaftaran calon siswa baru dengan validasi data & keunikan NISN.
- **Panel Admin (`admin/dashboard.php`)**:
  - Manajemen data pendaftar PPDB (lihat daftar, hubungi via WhatsApp, hapus data).
  - Manajemen Berita & Informasi (tambah & hapus berita/pengumuman/prestasi).
  - Manajemen Galeri (upload & hapus foto kegiatan).

## Cara Menjalankan di Lokal (Laragon / XAMPP)

1. Simpan folder project di direktori web server (misal `C:\laragon\www\websekolah-porto`).
2. Import file `database.sql` ke MySQL / phpMyAdmin untuk membuat database `db_sekolah` beserta tabel dan akun admin default.
3. Sesuaikan konfigurasi koneksi database di `config/database.php` jika diperlukan.
4. Buka di browser: `http://localhost/websekolah-porto/`
   - Login Admin: `http://localhost/websekolah-porto/login.php`
   - Email default: `admin@sekolah.com` | Password default: `admin123`
