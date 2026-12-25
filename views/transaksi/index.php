<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
        <?php
/**
 * @var array $transaksi
 * @var float $totalPemasukan
 * @var float $totalPengeluaran
 * @var float $saldo
 * @var int $bulan
 * @var int $tahun
 */

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$formatRupiah = fn($nominal) =>
    'Rp ' . number_format((float) $nominal, 0, ',', '.');
?>

<body class="dengan-sidebar">

    <?php require __DIR__ . '/../layout/sidebar.php'; ?>

    <main class="container">

        <header class="page-header">
            <div>
                <h1>Transaksi</h1>
                <p>Kelola pemasukan dan pengeluaranmu.</p>
            </div>

            <a href="/transaksi/tambah" class="btn btn-primary">
                + Tambah Transaksi
            </a>
        </header>

        <!-- Ringkasan Keuangan -->
        <section class="summary">

            <div class="summary-card">
                <p>Total Pemasukan</p>
                <h2 class="text-success">
                    <?= $formatRupiah($totalPemasukan) ?>
                </h2>
            </div>

            <div class="summary-card">
                <p>Total Pengeluaran</p>
                <h2 class="text-danger">
                    <?= $formatRupiah($totalPengeluaran) ?>
                </h2>
            </div>

            <div class="summary-card">
                <p>Saldo Akhir</p>
                <h2 class="<?= $saldo < 0 ? 'text-danger' : 'text-success' ?>">
                    <?= $formatRupiah($saldo) ?>
                </h2>
            </div>

        </section>

        <!-- Daftar Transaksi -->
        <section class="content-card">

            <div class="section-header">
                <h2>Daftar Transaksi</h2>

                <form method="GET" action="/transaksi" class="filter-form">

                    <select name="bulan">
                        <?php foreach ($namaBulan as $nomor => $nama): ?>
                            <option
                                value="<?= $nomor ?>"
                                <?= $bulan == $nomor ? 'selected' : '' ?>
                            >
                                <?= $nama ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input
                        type="number"
                        name="tahun"
                        value="<?= htmlspecialchars((string) $tahun, ENT_QUOTES, 'UTF-8') ?>"
                        min="2000"
                        max="2100"
                    >

                    <button type="submit" class="btn btn-secondary">
                        Filter
                    </button>

                </form>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($transaksi)): ?>

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($transaksi as $index => $item): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= htmlspecialchars($item['tanggal'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['keterangan'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $item['jenis'] === 'pemasukan' ? 'badge-income' : 'badge-expense' ?>">
                                            <?= ucfirst($item['jenis']) ?>
                                        </span>
                                    </td>

                                    <td class="<?= $item['jenis'] === 'pemasukan' ? 'text-success' : 'text-danger' ?>">
                                        <?= $formatRupiah($item['nominal']) ?>
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a
                                                href="/transaksi/ubah?id=<?= (int) $item['id'] ?>"
                                                class="btn btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form method="POST" action="/transaksi/hapus">
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $item['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</body>

    </main>
</body>
</html>
