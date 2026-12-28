<?php
/**
 * @var string $pesanSukses
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dengan-sidebar halaman-beranda">
    <?php require __DIR__ . '/../layout/sidebar.php'; ?>

    <main>
        <header class="beranda-atas">
            <div>
                <h1>Beranda</h1>
                <p>Ringkasan keuanganmu per bulan.</p>
            </div>
            <div>
                <label for="periode">Bulan</label>
                <input type="month" id="periode">
            </div>
        </header>

        <?php if ($pesanSukses !== ''): ?>
            <p class="pesan-sukses" role="status"><?= htmlspecialchars($pesanSukses, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p id="pesan-beranda" class="pesan-error"></p>

        <div class="ringkasan">
            <div class="kartu kartu-masuk">Pemasukan<strong id="pemasukan">...</strong></div>
            <div class="kartu kartu-keluar">Pengeluaran<strong id="pengeluaran">...</strong></div>
            <div class="kartu kartu-saldo">Saldo<strong id="saldo">...</strong></div>
        </div>

        <section class="kotak-grafik">
            <h2>Pemasukan vs Pengeluaran</h2>
            <canvas id="grafik"></canvas>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script src="/js/beranda.js"></script>
</body>
</html>