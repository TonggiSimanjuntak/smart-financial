
<?php
/**
 * @var string $tanggal
 * @var string $keterangan
 * @var string $jenis
 * @var string $nominal
 * @var string $pesanError
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dengan-sidebar">

<?php require __DIR__ . '/../layout/sidebar.php'; ?>

<main class="container">
    
    <header class="page-header">
        <div>
            <h1>Tambah Transaksi</h1>
            <p>Catat pemasukan atau pengeluaran baru.</p>
        </div>

        <a href="/transaksi" class="btn btn-secondary">
            Kembali
        </a>
    </header>

    <section class="content-card form-card">

        <?php if ($pesanError !== ''): ?>
            <p class="pesan-error" role="alert">
                <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="/transaksi">
            <?= inputCsrf() ?>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="<?= htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    maxlength="100"
                    placeholder="Contoh: Gaji bulanan"
                    value="<?= htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Transaksi</label>
                <select id="jenis" name="jenis" required>
                    <option value="">Pilih jenis transaksi</option>

                    <option value="pemasukan"
                        <?= $jenis === 'pemasukan' ? 'selected' : '' ?>>
                        Pemasukan
                    </option>

                    <option value="pengeluaran"
                        <?= $jenis === 'pengeluaran' ? 'selected' : '' ?>>
                        Pengeluaran
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="nominal">Nominal (Rp)</label>
                <input
                    type="number"
                    id="nominal"
                    name="nominal"
                    min="0.01"
                    step="0.01"
                    placeholder="Contoh: 500000"
                    value="<?= htmlspecialchars($nominal, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-actions">
                <a href="/transaksi" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
