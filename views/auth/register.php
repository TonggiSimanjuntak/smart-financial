<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Daftar Akun</h1>

    <form method="POST" action="/register">
        <?= inputCsrf() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="/login">Masuk</a></p>
</body>
</html>