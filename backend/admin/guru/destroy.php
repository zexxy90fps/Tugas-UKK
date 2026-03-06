<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

// Jangan izinkan hapus diri sendiri
if ($id === (int)$currentUser['user_id']) {
    jsonError(403, 'Tidak dapat menghapus akun yang sedang aktif');
}

$chk = $pdo->prepare("SELECT id FROM guru WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
if (!$chk->fetch()) {
    jsonError(404, 'Guru tidak ditemukan');
}

$stmt = $pdo->prepare("UPDATE guru SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id");
$stmt->execute(['id' => $id]);

jsonResponse(true, 'Guru berhasil dihapus');
