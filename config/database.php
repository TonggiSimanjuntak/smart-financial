<?php
// =========================================================
// config/database.php
// Membaca pengaturan dari .env, lalu membuat koneksi ke MySQL.
// =========================================================

// Membaca isi file .env dan mengembalikannya sebagai array
function bacaEnv()
{
    $lokasi = __DIR__ . '/../.env';

    if (!file_exists($lokasi)) {
        die('File .env tidak ditemukan. Salin .env.example menjadi .env, lalu isi pengaturannya.');
    }

    return parse_ini_file($lokasi);
}

// Membuat koneksi ke database, lalu mengembalikannya
function koneksiDatabase()
{
    static $pdo = null;

    // Kalau koneksi sudah pernah dibuat, pakai yang sudah ada
    if ($pdo !== null) {
        return $pdo;
    }

    $env = bacaEnv();

    $dsn = 'mysql:host=' . $env['DB_HOST']
         . ';port=' . $env['DB_PORT']
         . ';dbname=' . $env['DB_NAME']
         . ';charset=utf8mb4';

    $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}