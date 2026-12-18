<?php
require __DIR__ . '/config/database.php';

$pdo = koneksiDatabase();
$hasil = $pdo->query('SELECT DATABASE() AS nama, CURRENT_USER() AS akun')->fetch();

echo 'Terhubung ke database: ' . $hasil['nama'] . PHP_EOL;
echo 'Sebagai akun: ' . $hasil['akun'] . PHP_EOL;