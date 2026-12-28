<?php $alamat = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<nav class="sidebar">
    <h2>Smart Financial</h2>
    <?php foreach (['/beranda' => 'Beranda', '/transaksi' => 'Transaksi', '/riwayat' => 'History'] as $url => $nama): ?>
        <a href="<?= $url ?>" class="<?= str_starts_with($alamat, $url) ? 'aktif' : '' ?>"><?= $nama ?></a>
    <?php endforeach; ?>

    <form method="POST" action="/logout" onsubmit="return confirm('Yakin ingin logout?')">
        <?= inputCsrf() ?>
        <button type="submit" class="tombol-logout">Logout</button>
    </form>
</nav>