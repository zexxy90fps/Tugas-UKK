<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;

validateRequired(['kode_pelanggaran', 'nama_pelanggaran', 'sanksi_poin', 'deskripsi_sanksi'], $data);

// Cek kode unik
$chk = $pdo->prepare("SELECT id FROM jenis_pelanggaran WHERE kode_pelanggaran = :k AND deleted_at IS NULL LIMIT 1");
$chk->execute(['k' => $data['kode_pelanggaran']]);
if ($chk->fetch()) {
    jsonError(409, 'Kode pelanggaran sudah ada');
}

$stmt = $pdo->prepare("
    INSERT INTO jenis_pelanggaran (kode_pelanggaran, nama_pelanggaran, sanksi_poin, deskripsi_sanksi)
    VALUES (:kode_pelanggaran, :nama_pelanggaran, :sanksi_poin, :deskripsi_sanksi)
");
$stmt->execute([
    'kode_pelanggaran' => trim($data['kode_pelanggaran']),
    'nama_pelanggaran' => trim($data['nama_pelanggaran']),
    'sanksi_poin'      => (int)$data['sanksi_poin'],
    'deskripsi_sanksi' => trim($data['deskripsi_sanksi']),
]);

$newId = $pdo->lastInsertId();
jsonResponse(true, 'Jenis pelanggaran berhasil ditambahkan', ['id' => $newId], 201);
