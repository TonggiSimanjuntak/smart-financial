<?php
// =========================================================
// controllers/auth.php
// Mengurus register, login, dan logout.
// =========================================================

// GET /register  🖥️ SSR
function authTampilRegister()
{
    require __DIR__ . '/../views/auth/register.php';
}