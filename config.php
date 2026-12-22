<?php
/**
 * Konfigurasi koneksi database MySQL untuk aplikasi Pendataan Mahasiswa.
 * Sesuaikan DB_USER dan DB_PASS jika konfigurasi lokal berbeda.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mahasiswa_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}

$conn->set_charset('utf8mb4');

/**
 * Escape string untuk mencegah XSS saat ditampilkan di HTML.
 */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
