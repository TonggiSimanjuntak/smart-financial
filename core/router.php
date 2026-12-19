<?php
// =========================================================
// core/router.php
// Mesin yang membaca URL, mencarinya di daftar route,
// lalu memanggil fungsi Controller yang sesuai.
// =========================================================

function jalankanRoute($routes)
{
    // 1. Baca metode dan alamat permintaan
    $metode = $_SERVER['REQUEST_METHOD'];
    $alamat = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Hapus garis miring di akhir, supaya "/transaksi/" sama dengan "/transaksi"
    if ($alamat !== '/') {
        $alamat = rtrim($alamat, '/');
    }

    // 2. Susun kunci pencarian, misalnya "GET /transaksi"
    $kunci = $metode . ' ' . $alamat;

    // 3. Kalau tidak ada di daftar route: 404
    if (!isset($routes[$kunci])) {
        http_response_code(404);
        echo '<h1>404</h1><p>Halaman tidak ditemukan.</p>';
        return;
    }

    // 4. Ambil nama file Controller dan nama fungsinya
    [$namaController, $namaFungsi] = $routes[$kunci];

    // 5. Muat file Controller
    require_once __DIR__ . '/../controllers/' . $namaController . '.php';

    // 6. Pastikan fungsinya sudah dibuat
    if (!function_exists($namaFungsi)) {
        http_response_code(500);
        echo "<h1>500</h1><p>Fungsi <b>$namaFungsi</b> belum dibuat di controllers/$namaController.php</p>";
        return;
    }

    // 7. Panggil fungsinya
    $namaFungsi();
}