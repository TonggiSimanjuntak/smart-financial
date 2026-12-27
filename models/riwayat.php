<?php
// ================= AKSES DATABASE =================
// Hanya menjalankan SQL, tidak memutuskan apa pun

function riwayatDbAmbilRentang($awal, $batas)
{
    $stmt = koneksiDatabase()->prepare(
        'SELECT dibuat_pada, aksi, keterangan_transaksi, kolom_diubah, nilai_lama, nilai_baru
         FROM riwayat
         WHERE dibuat_pada >= :awal AND dibuat_pada < :batas
         ORDER BY dibuat_pada DESC, id DESC'
    );
    $stmt->execute(['awal' => $awal, 'batas' => $batas]);

    return $stmt->fetchAll();
}

function riwayatDbTambah($transaksiId, $keterangan, $aksi, $kolom = null, $lama = null, $baru = null)
{
    $stmt = koneksiDatabase()->prepare(
        'INSERT INTO riwayat
            (transaksi_id, keterangan_transaksi, aksi, kolom_diubah, nilai_lama, nilai_baru)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$transaksiId, $keterangan, $aksi, $kolom, $lama, $baru]);
}

// ================= ATURAN BISNIS =================

function riwayatPeriodeValid($bulan, $tahun)
{
    return $bulan >= 1 && $bulan <= 12 && $tahun >= 2000 && $tahun <= 2100;
}


// ================= LOGIKA FITUR =================

function riwayatPerBulan($bulan, $tahun)
{
    if (!riwayatPeriodeValid($bulan, $tahun)) {
        return ['status' => false, 'pesan' => 'Periode tidak valid.', 'data' => []];
    }

    $awal = sprintf('%04d-%02d-01', $tahun, $bulan);
    $batas = date('Y-m-d', strtotime($awal . ' +1 month'));

    return ['status' => true, 'pesan' => '', 'data' => riwayatDbAmbilRentang($awal, $batas)];
}

