<?php
/**
 * @var bool $sudahTerdaftar
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="halaman-awal">
    <main class="intro">
        <div class="intro-logo">Rp</div>
        <h1>Selamat Datang di <span>Smart Financial</span></h1>

        <?php if ($sudahTerdaftar): ?>
            <p>Masuk dan lanjutkan mengelola keuanganmu.</p>
            <a class="tombol" href="/login">Login</a>
        <?php else: ?>
            <p>Buat akunmu dan mulai mengelola keuanganmu.</p>
            <a class="tombol" href="/register">Register</a>
        <?php endif; ?>

        <ul class="intro-fitur">
            <li>Catat transaksi</li>
            <li>Lihat grafik</li>
            <li>Telusuri riwayat</li>
        </ul>
    </main>
</body>
</html>