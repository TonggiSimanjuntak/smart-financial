<?php
// =========================================================
// models/transaksi.php
// Aturan bisnis dan akses database untuk transaksi.
// Koneksi diambil lewat koneksiDatabase() di config/database.php
// =========================================================

require_once __DIR__ . '/riwayat.php';

// ================= AKSES DATABASE =================

function transaksiDbAmbilPerBulan($userId, $bulan, $tahun)
{
    $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
    $akhir = date('Y-m-t', strtotime($awal));   // tanggal terakhir bulan itu

    $stmt = koneksiDatabase()->prepare(
        'SELECT id, tanggal, keterangan, jenis, nominal FROM transaksi
         WHERE user_id = :user_id AND tanggal BETWEEN :awal AND :akhir
         ORDER BY tanggal DESC, id DESC'
    );
    $stmt->execute(['user_id' => $userId, 'awal' => $awal, 'akhir' => $akhir]);

    return $stmt->fetchAll();   // banyak baris
}

function transaksiDbAmbilSatu($id, $userId)
{
    $stmt = koneksiDatabase()->prepare(
        'SELECT id, tanggal, keterangan, jenis, nominal FROM transaksi
         WHERE id = :id AND user_id = :user_id'
    );
    $stmt->execute(['id' => $id, 'user_id' => $userId]);

    return $stmt->fetch();      // satu baris, atau false
}

function transaksiDbTambah($userId, $data)
{
    $stmt = koneksiDatabase()->prepare(
        'INSERT INTO transaksi (user_id, tanggal, keterangan, jenis, nominal)
         VALUES (:user_id, :tanggal, :keterangan, :jenis, :nominal)'
    );
    $stmt->execute(['user_id' => $userId] + $data);
    return (int) koneksiDatabase()->lastInsertId();
}

function transaksiDbUbah($id, $userId, $data)
{
    $stmt = koneksiDatabase()->prepare(
        'UPDATE transaksi SET tanggal = :tanggal, keterangan = :keterangan,
         jenis = :jenis, nominal = :nominal
         WHERE id = :id AND user_id = :user_id'
    );
    $stmt->execute(['id' => $id, 'user_id' => $userId] + $data);
}

function transaksiDbHapus($id, $userId)
{
    $stmt = koneksiDatabase()->prepare(
        'DELETE FROM transaksi WHERE id = :id AND user_id = :user_id'
    );
    $stmt->execute(['id' => $id, 'user_id' => $userId]);
}

// ================= ATURAN UMUM =================

// $data berisi: tanggal, keterangan, jenis, nominal
// [PROSEDURAL] Fungsi global. [OOP] Ini bisa jadi method private.
function transaksiValidasi($data)
{
    // 1. Semua wajib diisi
    if (in_array('', $data, true)) {
        return 'Semua kolom wajib diisi.';
    }

    // 2. Tanggal harus benar-benar ada
    $tanggal = DateTime::createFromFormat('Y-m-d', $data['tanggal']);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $data['tanggal']) {
        return 'Tanggal tidak valid.';
    }

    // 3. Panjang keterangan (kolomnya VARCHAR(100))
    if (mb_strlen($data['keterangan']) > 100) {
        return 'Keterangan maksimal 100 karakter.';
    }

    // 4. Jenis hanya dua pilihan
    if (!in_array($data['jenis'], ['pemasukan', 'pengeluaran'], true)) {
        return 'Jenis transaksi tidak valid.';
    }

    // 5. Nominal harus angka, lebih dari 0, muat di DECIMAL(15,2)
    if (!is_numeric($data['nominal']) || $data['nominal'] < 0.01
        || $data['nominal'] > 9999999999999.99) {
        return 'Nominal harus lebih dari 0 dan tidak melebihi batas.';
    }

    return '';
}


// ================= FITUR: GET /transaksi =================

function transaksiRingkasan($daftar)
{
    $masuk = 0;
    $keluar = 0;

    foreach ($daftar as $baris) {
        if ($baris['jenis'] === 'pemasukan') {
            $masuk += $baris['nominal'];
        } else {
            $keluar += $baris['nominal'];
        }
    }

    return ['pemasukan' => $masuk, 'pengeluaran' => $keluar, 'saldo' => $masuk - $keluar];
}

function transaksiDaftar($userId, $bulan, $tahun)
{
    // Nilai yang tidak masuk akal diganti bulan/tahun sekarang
    if ($bulan < 1 || $bulan > 12) {
        $bulan = (int) date('n');
    }
    if ($tahun < 2000 || $tahun > 2100) {
        $tahun = (int) date('Y');
    }

    $daftar = transaksiDbAmbilPerBulan($userId, $bulan, $tahun);

    return [
        'bulan'     => $bulan,
        'tahun'     => $tahun,
        'daftar'    => $daftar,
        'ringkasan' => transaksiRingkasan($daftar),
    ];
}


// ================= FITUR: POST /transaksi =================

function transaksiBuat($userId, $data)
{
    $pesan = transaksiValidasi($data);
    if ($pesan !== '') {
        return ['status' => false, 'pesan' => $pesan];
    }

    $pdo = koneksiDatabase();
    $pdo->beginTransaction();

    $id = transaksiDbTambah($userId, $data);
    riwayatDbTambah($id, $data['keterangan'], 'tambah');

    $pdo->commit();
    return ['status' => true, 'pesan' => 'Transaksi berhasil disimpan.'];
}

// ================= FITUR: GET /transaksi/ubah =================

// Mengembalikan data transaksi, atau false kalau tidak ditemukan
function transaksiCari($id, $userId)
{
    if ($id < 1) {
        return false;
    }

    return transaksiDbAmbilSatu($id, $userId);
}


// ================= FITUR: POST /transaksi/ubah =================

function transaksiEdit($id, $userId, $data)
{
    $lama = transaksiCari($id, $userId);
    if (!$lama) {
        return ['status' => false, 'pesan' => 'Transaksi tidak ditemukan.'];
    }

    $pesan = transaksiValidasi($data);
    if ($pesan !== '') {
        return ['status' => false, 'pesan' => $pesan];
    }

    $pdo = koneksiDatabase();
    $pdo->beginTransaction();

    transaksiDbUbah($id, $userId, $data);

    foreach (['tanggal', 'keterangan', 'jenis', 'nominal'] as $kolom) {
        $nilaiBaru = $data[$kolom];
        if ($kolom === 'nominal') {
            $nilaiBaru = number_format((float) $nilaiBaru, 2, '.', '');  // samakan dengan "50000.00"
        }

        if ($lama[$kolom] !== $nilaiBaru) {
            riwayatDbTambah($id, $lama['keterangan'], 'ubah', $kolom, $lama[$kolom], $nilaiBaru);
        }
    }

    $pdo->commit();
    return ['status' => true, 'pesan' => 'Transaksi berhasil diubah.'];
}


// ================= FITUR: POST /transaksi/hapus =================

function transaksiBuang($id, $userId)
{
    $lama = transaksiCari($id, $userId);
    if (!$lama) {
        return ['status' => false, 'pesan' => 'Transaksi tidak ditemukan.'];
    }

    $pdo = koneksiDatabase();
    $pdo->beginTransaction();

    riwayatDbTambah($id, $lama['keterangan'], 'hapus');   // catat dulu
    transaksiDbHapus($id, $userId);                       // baru hapus

    $pdo->commit();
    return ['status' => true, 'pesan' => 'Transaksi berhasil dihapus.'];
}

// ================= FITUR: GET /api/beranda =================

// controller beranda minta data dari model ini

// Hanya ringkasan, daftar transaksi tidak ikut dikirim
function transaksiRingkasanPerBulan($userId, $bulan, $tahun)
{
    $hasil = transaksiDaftar($userId, $bulan, $tahun);

    return [
        'bulan'     => $hasil['bulan'],
        'tahun'     => $hasil['tahun'],
        'ringkasan' => $hasil['ringkasan'],
    ];
}