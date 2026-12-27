<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dengan-sidebar">

<?php require __DIR__ . '/../layout/sidebar.php'; ?>

<main class="container">
    <header class="page-header">
        <div>
            <h1>History</h1>
            <p>Jejak tambah, ubah, dan hapus transaksi.</p>
        </div>
    </header>

    <section class="content-card">
        <label for="periode">Bulan</label>
        <input type="month" id="periode">

        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aksi</th>
                    <th>Transaksi</th>
                    <th>Kolom</th>
                    <th>Nilai Lama</th>
                    <th>Nilai Baru</th>
                </tr>
            </thead>
            <tbody id="isi-riwayat">
                <tr>
                    <td colspan="6">Belum ada riwayat.</td>
                </tr>
            </tbody>
        </table>
    </section>
</main>

<script src="/js/riwayat.js"></script>

</body>
</html>