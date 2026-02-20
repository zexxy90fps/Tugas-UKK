<?php
session_start();

require_once __DIR__ . '/../helpers/response.php';

header('Content-Type: application/json');

// Hanya izinkan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
    jsonError(401, 'Belum login');
}

// ─── Hancurkan session ───────────────────────────────────────────────────────
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

jsonResponse(true, 'Logout berhasil', null, 200);
