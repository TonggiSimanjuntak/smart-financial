<?php
// =========================================================
// core/helpers.php
// Fungsi-fungsi bantu yang dipakai di banyak tempat.
// Diisi sedikit demi sedikit, saat kita menemukan kode yang berulang.
// =========================================================

function arahkanKe($alamat)
{
    header('Location: ' . $alamat);
    exit;
}

// Membuat token sekali per session
function tokenCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

// Input tersembunyi untuk ditaruh di form
function inputCsrf()
{
    return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
}

// Menolak POST yang tokennya tidak cocok
function cekCsrf()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $kiriman = $_POST['csrf'] ?? '';

    if (!is_string($kiriman) || !hash_equals(tokenCsrf(), $kiriman)) {
        http_response_code(403);
        exit('Permintaan ditolak. Muat ulang halaman lalu coba lagi.');
    }
}