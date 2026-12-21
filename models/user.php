<?php
// =========================================================
// models/user.php
// Semua perintah SQL untuk tabel user.
// =========================================================

// Menghitung jumlah akun yang sudah terdaftar
function userHitungJumlah()
{
    $pdo = koneksiDatabase();
    $hasil = $pdo->query('SELECT COUNT(*) FROM user');

    return (int) $hasil->fetchColumn();
}

// Menyimpan akun baru
function userTambah($username, $passwordHash)
{
    $pdo = koneksiDatabase();
    $perintah = $pdo->prepare(
        'INSERT INTO user (username, password) VALUES (:username, :password)'
    );
    $perintah->execute([
        'username' => $username,
        'password' => $passwordHash,
    ]);
}
// ---------- Aturan bisnis ----------

// Aturan: aplikasi hanya punya satu akun
function userSudahTerdaftar()
{
    return userHitungJumlah() > 0;
}

// Mendaftarkan akun baru.
// Mengembalikan pesan error, atau '' (teks kosong) kalau berhasil.
function userDaftar($username, $password)
{
    if (userSudahTerdaftar()) {
        return 'Akun sudah terdaftar. Silakan masuk.';
    }

    if ($username === '' || $password === '') {
        return 'Username dan password wajib diisi.';
    }

    if (mb_strlen($username) > 50) {
        return 'Username maksimal 50 karakter.';
    }

    if (mb_strlen($password) < 8) {
        return 'Password minimal 8 karakter.';
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    userTambah($username, $passwordHash);

    return '';
}