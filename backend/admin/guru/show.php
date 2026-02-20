<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$stmt = $pdo->prepare("
    SELECT id, username, nama, kode_guru, jenis_kelamin, email, role, created_at, updated_at
    FROM guru
    WHERE id = :id AND deleted_at IS NULL
    LIMIT 1
");
$stmt->execute(['id' => $id]);
$guru = $stmt->fetch();

if (!$guru) {
    jsonError(404, 'Guru tidak ditemukan');
}

jsonResponse(true, 'Detail guru berhasil diambil', $guru);
