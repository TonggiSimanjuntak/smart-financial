<?php
$judul = 'History';
$kelasBody = 'halaman-riwayat';
$skrip = ['/js/riwayat.js'];
require __DIR__ . '/../layout/header.php';
?>

<header class="page-header">
    <div>
        <h1>History</h1>
        <p>Jejak tambah, ubah, dan hapus transaksi.</p>
    </div>
</header>

<section class="content-card">
    <label for="periode">Bulan</label>
    <input type="month" id="periode">

    <div class="gulir-tabel">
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
                    <td colspan="6">Memuat...</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>