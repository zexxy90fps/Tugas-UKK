<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$stmt = $pdo->prepare("
    SELECT ot.*, s.nama as nama_siswa, s.nis
    FROM orang_tua ot
    LEFT JOIN siswa s ON ot.id_siswa = s.id
    WHERE ot.id = :id AND ot.deleted_at IS NULL
    LIMIT 1
");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    jsonError(404, 'Data orang tua tidak ditemukan');
}

jsonResponse(true, 'Detail orang tua berhasil diambil', $data);
