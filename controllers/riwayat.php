<?php
// GET /riwayat  🖥️ SSR kerangka


require_once __DIR__ . '/../models/riwayat.php';

function riwayatIndex()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    require __DIR__ . '/../views/riwayat/index.php';
}

// GET /api/riwayat?bulan=12&tahun=2026  🌐 CSR
function riwayatData()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['pesan' => 'Belum login.']);
        return;
    }

        $hasil = riwayatPerBulan(
        (int) ($_GET['bulan'] ?? date('n')),
        (int) ($_GET['tahun'] ?? date('Y'))
    );

    if (!$hasil['status']) {
        http_response_code(400);
        echo json_encode(['pesan' => $hasil['pesan']]);
        return;
    }

    echo json_encode(['data' => $hasil['data']]);
}