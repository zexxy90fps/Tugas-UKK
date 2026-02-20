<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$stmt = $pdo->prepare("
    SELECT id, kode_pelanggaran, nama_pelanggaran, sanksi_poin, deskripsi_sanksi, created_at, updated_at
    FROM jenis_pelanggaran
    WHERE deleted_at IS NULL
    ORDER BY sanksi_poin ASC
");
$stmt->execute();
$data = $stmt->fetchAll();

jsonResponse(true, 'Data jenis pelanggaran berhasil diambil', $data);
