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
<body class="dengan-sidebar">
    <?php require __DIR__ . '/../layout/sidebar.php'; ?>

    <main>
        <h1>Beranda</h1>

        <?php if ($pesanSukses !== ''): ?>
            <p role="status"><?= htmlspecialchars($pesanSukses, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <label for="periode">Bulan</label>
        <input type="month" id="periode">
        <p id="pesan-beranda" class="pesan-error"></p>

        <div class="ringkasan">
            <div class="kartu">Pemasukan<br><strong id="pemasukan">Rp 0</strong></div>
            <div class="kartu">Pengeluaran<br><strong id="pengeluaran">Rp 0</strong></div>
            <div class="kartu">Saldo<br><strong id="saldo">Rp 0</strong></div>
        </div>
        <div style="max-width: 600px; margin-top: 24px;">
            <canvas id="grafik"></canvas>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script src="/js/beranda.js"></script>
</body>
</html>