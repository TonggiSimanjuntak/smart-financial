<?php
// controllers/beranda.php
// Sementara: untuk menguji router.

function berandaIndex()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $pesanSukses = $_SESSION['pesan_sukses'] ?? '';
    unset($_SESSION['pesan_sukses']);

    require __DIR__ . '/../views/beranda/index.php';
}