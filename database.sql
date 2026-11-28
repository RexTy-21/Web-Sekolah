-- Skema database untuk SMAN 1 MAJALAYA (PHP Native)
-- Kompatibel dengan tabel yang sudah ada di db_sekolah

CREATE DATABASE IF NOT EXISTS `db_sekolah` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_sekolah`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `calon_siswas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_lengkap` VARCHAR(255) NOT NULL,
    `nisn` VARCHAR(255) NOT NULL,
    `asal_sekolah` VARCHAR(255) NOT NULL,
    `nomor_hp` VARCHAR(255) NOT NULL,
    `alamat` TEXT NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `calon_siswas_nisn_unique` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `galeris` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `judul` VARCHAR(255) NOT NULL,
    `deskripsi` TEXT NOT NULL,
    `foto` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `beritas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `judul` VARCHAR(255) NOT NULL,
    `kategori` VARCHAR(50) NOT NULL DEFAULT 'Berita',
    `isi` TEXT NOT NULL,
    `gambar` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin default (email: admin@sekolah.com | password: admin123)
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`)
VALUES (
    'Admin SMAN 1 Majalaya',
    'admin@sekolah.com',
    '$2y$10$J8JXivymCMpLzpiiDCuVF.NeC/aDsXK3aYxAnYee6OZ.pODUAS9oC',
    NOW(),
    NOW()
);
