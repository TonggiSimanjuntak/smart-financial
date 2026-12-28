<nav class="sidebar">
    <h2>Smart Financial</h2>
    <a href="/beranda">Beranda</a>
    <a href="/transaksi">Transaksi</a>
    <a href="/riwayat">History</a>
    <form  method="POST" action="/logout" onsubmit="return confirm('Yakin ingin logout?')">
        <?= inputCsrf() ?>
        <button type="submit" class="tombol-logout">Logout</button>
    </form>
</nav>