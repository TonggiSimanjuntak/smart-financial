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

        <div class="ringkasan">
            <div class="kartu">Pemasukan<br><strong>Rp 0</strong></div>
            <div class="kartu">Pengeluaran<br><strong>Rp 0</strong></div>
            <div class="kartu">Saldo<br><strong>Rp 0</strong></div>
        </div>
    </main>
</body>
</html>