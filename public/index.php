<?php
// =========================================================
// public/index.php
// Pintu masuk tunggal aplikasi Smart Financial.
// =========================================================

// ---------------------------------------------------------
// 1. Pemeriksa file statis (pengganti server.php di Laravel)
//    Hanya berlaku saat memakai server bawaan PHP (php -S).
// ---------------------------------------------------------
if (PHP_SAPI === 'cli-server') {
    $alamatFile = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $lokasiFile = realpath(__DIR__ . $alamatFile);

    $fileAdaDiPublic = $lokasiFile !== false
        && is_file($lokasiFile)
        && str_starts_with($lokasiFile, __DIR__ . DIRECTORY_SEPARATOR);

    if ($fileAdaDiPublic) {
        return false;   // biarkan server bawaan PHP mengirim file itu langsung
    }
}

// ---------------------------------------------------------
// 2. Muat bagian-bagian dasar aplikasi
// ---------------------------------------------------------
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/router.php';
require_once __DIR__ . '/../core/helpers.php';

// 3. mulai  dari sesi dulu karna agar nanti sesi nya tercatat dan bsia digunakan agar bisa masuk ke halaman beranda
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);
cekCsrf();

// ---------------------------------------------------------
// 4. Jalankan router
// ---------------------------------------------------------
$routes = require __DIR__ . '/../routes.php';
jalankanRoute($routes);

