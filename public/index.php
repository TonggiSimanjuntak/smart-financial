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
// 2. Sementara: tampilkan permintaan yang masuk
//    (akan diganti router di langkah 6.3)
// ---------------------------------------------------------
$metode = $_SERVER['REQUEST_METHOD'];
$alamat = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo '<h1>Smart Financial</h1>';
echo '<p>Permintaan masuk: ' . htmlspecialchars($metode . ' ' . $alamat) . '</p>';