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

$chk = $pdo->prepare("SELECT id FROM jenis_pelanggaran WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
if (!$chk->fetch()) {
    jsonError(404, 'Jenis pelanggaran tidak ditemukan');
}

// Opsional: Cek apakah jenis pelanggaran ini sedang dipakai di tabel pelanggaran
$chkP = $pdo->prepare("SELECT count(id) as total FROM pelanggaran WHERE id_jenis_pelanggaran = :id AND deleted_at IS NULL");
$chkP->execute(['id' => $id]);
$dipakai = $chkP->fetch()['total'] ?? 0;
if ($dipakai > 0) {
    jsonError(400, "Tidak dapat dihapus karena sudah digunakan pada $dipakai laporan pelanggaran siswa");
}

$stmt = $pdo->prepare("UPDATE jenis_pelanggaran SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id");
$stmt->execute(['id' => $id]);

jsonResponse(true, 'Jenis pelanggaran berhasil dihapus');
