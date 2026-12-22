<?php
// =========================================================
// controllers/auth.php
// Mengurus register, login, dan logout.
// =========================================================

require_once __DIR__ . '/../models/user.php';

// GET /register  🖥️ SSR
function authTampilRegister()
{
    if (userSudahTerdaftar()) {
        arahkanke('/login');
    }

    $pesanError = '';
    $username = '';
    require __DIR__ . '/../views/auth/register.php';
}

// POST /register  🖥️ SSR
function authProsesRegister()
{
    if (userSudahTerdaftar()) {
        arahkanke('/login');
    }

    // 1. Terima data dari form
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Serahkan ke Model
    $pesanError = userDaftar($username, $password);

    // 3. Pilih tanggapan
    if ($pesanError !== '') {
        require __DIR__ . '/../views/auth/register.php';
        return;
    }

    arahkanke('/login');
}