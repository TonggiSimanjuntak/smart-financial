<?php
// =========================================================
// controllers/auth.php
// Mengurus register, login, dan logout.
// =========================================================

// GET /  🖥️ SSR
function authHalamanAwal()
{
    if (isset($_SESSION['user_id'])) {
        arahkanKe('/beranda');
    }

    $sudahTerdaftar = userSudahTerdaftar();
    require __DIR__ . '/../views/auth/intro.php';
}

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


// funsi ini untuk menampilakan halaman login
function authTampilLogin()
{
    if (!userSudahTerdaftar()) {
        arahkanKe('/register');
    }

    if (isset($_SESSION['user_id'])) {
        arahkanKe('/beranda');
    }

    $pesanError = '';
    $username = '';
    require __DIR__ . '/../views/auth/login.php';
}

// POST /login  🖥️ SSR
function authProsesLogin()
{
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $hasil = userLogin($username, $password);

    if (!$hasil['status']) {
        $pesanError = $hasil['pesan'];
        require __DIR__ . '/../views/auth/login.php';
        return;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $hasil['data']['id'];
    $_SESSION['pesan_sukses'] = $hasil['pesan'];

    arahkanKe('/beranda');
}