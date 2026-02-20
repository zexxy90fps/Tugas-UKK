<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$chk = $pdo->prepare("SELECT id FROM orang_tua WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
if (!$chk->fetch()) {
    jsonError(404, 'Data orang tua tidak ditemukan');
}

$stmt = $pdo->prepare("UPDATE orang_tua SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id");
$stmt->execute(['id' => $id]);

jsonResponse(true, 'Data orang tua berhasil dihapus');
