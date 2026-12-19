<?php
// =========================================================
// routes.php
// Daftar semua URL aplikasi.
// Format: 'METODE /alamat' => ['nama file controller', 'nama fungsi']
// =========================================================

return [
    // ---------------- Auth: 🖥️ SSR ----------------
    'GET /'                 => ['auth', 'authHalamanAwal'],
    'GET /login'            => ['auth', 'authTampilLogin'],
    'POST /login'           => ['auth', 'authProsesLogin'],
    'GET /register'         => ['auth', 'authTampilRegister'],
    'POST /register'        => ['auth', 'authProsesRegister'],
    'POST /logout'          => ['auth', 'authLogout'],

    // ---------------- Beranda ----------------
    'GET /beranda'          => ['beranda', 'berandaIndex'],      // 🖥️ SSR: kerangka halaman
    'GET /api/beranda'      => ['beranda', 'berandaData'],       // 🌐 CSR: JSON

    // ---------------- Transaksi: 🖥️ SSR ----------------
    'GET /transaksi'        => ['transaksi', 'transaksiIndex'],
    'GET /transaksi/tambah' => ['transaksi', 'transaksiTambah'],
    'POST /transaksi'       => ['transaksi', 'transaksiSimpan'],
    'GET /transaksi/ubah'   => ['transaksi', 'transaksiUbah'],
    'POST /transaksi/ubah'  => ['transaksi', 'transaksiPerbarui'],
    'POST /transaksi/hapus' => ['transaksi', 'transaksiHapus'],

    // ---------------- Riwayat ----------------
    'GET /riwayat'          => ['riwayat', 'riwayatIndex'],      // 🖥️ SSR: kerangka halaman
    'GET /api/riwayat'      => ['riwayat', 'riwayatData'],       // 🌐 CSR: JSON
];