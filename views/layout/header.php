<?php
/**
 * @var string $judul
 * @var string $kelasBody
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?> - Smart Financial</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dengan-sidebar <?= htmlspecialchars($kelasBody ?? '', ENT_QUOTES, 'UTF-8') ?>">
<?php require __DIR__ . '/sidebar.php'; ?>
<main>