<?php
// GET /transaksi  🖥️ SSR
// GET /transaksi  🖥️ SSR

require_once __DIR__ . '/riwayat.php';
require_once __DIR__ . '/../models/transaksi.php';

function transaksiIndex()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $hasil = transaksiDaftar(
        $_SESSION['user_id'],
        (int) ($_GET['bulan'] ?? date('n')),
        (int) ($_GET['tahun'] ?? date('Y'))
    );

    $bulan = $hasil['bulan'];
    $tahun = $hasil['tahun'];
    $transaksi = $hasil['daftar'];
    $totalPemasukan = $hasil['ringkasan']['pemasukan'];
    $totalPengeluaran = $hasil['ringkasan']['pengeluaran'];
    $saldo = $hasil['ringkasan']['saldo'];

    require __DIR__ . '/../views/transaksi/index.php';
}


// POST /transaksi  🖥️ SSR
function transaksiSimpan()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $data = [
        'tanggal'    => trim($_POST['tanggal'] ?? ''),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
        'jenis'      => $_POST['jenis'] ?? '',
        'nominal'    => trim($_POST['nominal'] ?? ''),
    ];

    $hasil = transaksiBuat($_SESSION['user_id'], $data);

    if (!$hasil['status']) {
        $pesanError = $hasil['pesan'];
        $tanggal = $data['tanggal'];
        $keterangan = $data['keterangan'];
        $jenis = $data['jenis'];
        $nominal = $data['nominal'];

        require __DIR__ . '/../views/transaksi/tambah.php';
        return;
    }

    // Arahkan ke bulan milik transaksi yang baru disimpan
    [$tahun, $bulan] = explode('-', $data['tanggal']);
    arahkanKe('/transaksi?bulan=' . (int) $bulan . '&tahun=' . $tahun);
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

// GET /transaksi/ubah?id=7  🖥️ SSR
function transaksiUbah()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $id = (int) ($_GET['id'] ?? 0);
    $lama = transaksiCari($id, $_SESSION['user_id']);

    if (!$lama) {
        arahkanKe('/transaksi');
    }

    $pesanError = '';
    $tanggal = $lama['tanggal'];
    $keterangan = $lama['keterangan'];
    $jenis = $lama['jenis'];
    $nominal = $lama['nominal'];

    require __DIR__ . '/../views/transaksi/ubah.php';
}


// POST /transaksi/ubah  🖥️ SSR
function transaksiPerbarui()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'tanggal'    => trim($_POST['tanggal'] ?? ''),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
        'jenis'      => $_POST['jenis'] ?? '',
        'nominal'    => trim($_POST['nominal'] ?? ''),
    ];

    $hasil = transaksiEdit($id, $_SESSION['user_id'], $data);

    if (!$hasil['status']) {
        $pesanError = $hasil['pesan'];
        $tanggal = $data['tanggal'];
        $keterangan = $data['keterangan'];
        $jenis = $data['jenis'];
        $nominal = $data['nominal'];

        require __DIR__ . '/../views/transaksi/ubah.php';
        return;
    }

    [$tahun, $bulan] = explode('-', $data['tanggal']);
    arahkanKe('/transaksi?bulan=' . (int) $bulan . '&tahun=' . $tahun);
}

// POST /transaksi/hapus  🖥️ SSR
function transaksiHapus()
{
    if (!isset($_SESSION['user_id'])) {
        arahkanKe('/login');
    }

    transaksiBuang((int) ($_POST['id'] ?? 0), $_SESSION['user_id']);

    arahkanKe('/transaksi');
}