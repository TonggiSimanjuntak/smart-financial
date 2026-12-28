<?php
/**
 * @var array $transaksi
 * @var float $totalPemasukan
 * @var float $totalPengeluaran
 * @var float $saldo
 * @var int $bulan
 * @var int $tahun
 */

$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$formatRupiah = fn($nominal) => 'Rp ' . number_format((float) $nominal, 0, ',', '.');

$judul = 'Transaksi';
$kelasBody = 'halaman-transaksi';
require __DIR__ . '/../layout/header.php';
?>

<header class="page-header">
    <div>
        <h1>Transaksi</h1>
        <p>Kelola pemasukan dan pengeluaranmu.</p>
    </div>
    <a href="/transaksi/tambah" class="btn btn-primary">+ Tambah Transaksi</a>
</header>

<section class="summary">
    <div class="summary-card">
        <p>Total Pemasukan</p>
        <h2 class="text-success"><?= $formatRupiah($totalPemasukan) ?></h2>
    </div>
    <div class="summary-card">
        <p>Total Pengeluaran</p>
        <h2 class="text-danger"><?= $formatRupiah($totalPengeluaran) ?></h2>
    </div>
    <div class="summary-card">
        <p>Saldo Akhir</p>
        <h2 class="<?= $saldo < 0 ? 'text-danger' : 'text-success' ?>"><?= $formatRupiah($saldo) ?></h2>
    </div>
</section>

<section class="content-card">
    <div class="section-header">
        <h2>Daftar Transaksi</h2>

        <form method="GET" action="/transaksi" class="filter-form">
            <select name="bulan">
                <?php foreach ($namaBulan as $nomor => $nama): ?>
                    <option value="<?= $nomor ?>" <?= $bulan == $nomor ? 'selected' : '' ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="tahun" value="<?= (int) $tahun ?>" min="2000" max="2100">
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Tanggal</th><th>Keterangan</th>
                    <th>Jenis</th><th>Nominal</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="6" class="empty-data">Belum ada transaksi pada periode ini.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($transaksi as $index => $item): ?>
                    <?php $masuk = $item['jenis'] === 'pemasukan'; ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['tanggal'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['keterangan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge <?= $masuk ? 'badge-income' : 'badge-expense' ?>">
                                <?= $masuk ? 'Pemasukan' : 'Pengeluaran' ?>
                            </span>
                        </td>
                        <td class="<?= $masuk ? 'text-success' : 'text-danger' ?>"><?= $formatRupiah($item['nominal']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="/transaksi/ubah?id=<?= (int) $item['id'] ?>" class="btn btn-edit">Edit</a>

                                <form method="POST" action="/transaksi/hapus"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    <?= inputCsrf() ?>
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>