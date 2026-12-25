<?php
// GET /transaksi  🖥️ SSR
// GET /transaksi  🖥️ SSR
function transaksiIndex()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    // Nilai sementara, nanti diambil dari Model
    $totalPemasukan = 0;
    $totalPengeluaran = 0;
    $saldo = 0;
    $bulan = (int) date('n');   // bulan sekarang, 1-12
    $tahun = (int) date('Y');   // tahun sekarang
    $transaksi = [];            // daftar masih kosong

    require __DIR__ . '/../views/transaksi/index.php';
}

// GET /transaksi/tambah  🖥️ SSR
function transaksiTambah()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $pesanError = '';
    $tanggal = '';
    $keterangan = '';
    $jenis = '';
    $nominal = '';

    require __DIR__ . '/../views/transaksi/tambah.php';
}

// GET /transaksi/ubah  🖥️ SSR
// GET /transaksi/ubah  🖥️ SSR
function transaksiUbah()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    // Nilai sementara, nanti diambil dari database
    $pesanError = '';
    $tanggal = '';
    $keterangan = '';
    $jenis = '';
    $nominal = '';

    require __DIR__ . '/../views/transaksi/ubah.php';
}