<?php
// =========================================================
// core/helpers.php
// Fungsi-fungsi bantu yang dipakai di banyak tempat.
// Diisi sedikit demi sedikit, saat kita menemukan kode yang berulang.
// =========================================================

function arahkanKe($alamat)
{
    header('Location: ' . $alamat);
    exit;
}