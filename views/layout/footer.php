    <footer class="kaki">&copy; <?= date('Y') ?> Smart Financial</footer>
</main>
<?php foreach ($skrip ?? [] as $src): ?>
    <script src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
</body>
</html>