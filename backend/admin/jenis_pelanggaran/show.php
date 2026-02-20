<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$stmt = $pdo->prepare("
    SELECT id, kode_pelanggaran, nama_pelanggaran, sanksi_poin, deskripsi_sanksi, created_at, updated_at
    FROM jenis_pelanggaran
    WHERE id = :id AND deleted_at IS NULL
    LIMIT 1
");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    jsonError(404, 'Jenis pelanggaran tidak ditemukan');
}

jsonResponse(true, 'Detail jenis pelanggaran berhasil diambil', $data);
