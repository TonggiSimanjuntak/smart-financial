<?php
// controllers/beranda.php
// Sementara: untuk menguji router.

require_once __DIR__ . '/../models/transaksi.php';

function berandaIndex()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $pesanSukses = $_SESSION['pesan_sukses'] ?? '';
    unset($_SESSION['pesan_sukses']);

    require __DIR__ . '/../views/beranda/index.php';
}



// GET /api/beranda?bulan=12&tahun=2026  🌐 CSR
function berandaData()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['pesan' => 'Belum login.']);
        return;
    }

    echo json_encode(transaksiRingkasanPerBulan(
        $_SESSION['user_id'],
        (int) ($_GET['bulan'] ?? date('n')),
        (int) ($_GET['tahun'] ?? date('Y'))
    ));
}