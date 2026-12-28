<?php
/**
 * @var string $pesanError
 * @var string $username
 */

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Masuk Akun</h1>

    <?php if ($pesanError !== ''): ?>
        <p class="pesan-error" role="alert"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="/login">
        <?= inputCsrf() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>
    <p>Sudah punya akun? <a href="/register">Daftar</a></p>
</body>
</html>