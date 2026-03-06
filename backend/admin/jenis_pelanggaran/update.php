<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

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

$data = $_POST;
validateRequired(['kode_pelanggaran', 'nama_pelanggaran', 'sanksi_poin', 'deskripsi_sanksi'], $data);

// Cek kode unik (exclude diri sendiri)
$chkK = $pdo->prepare("SELECT id FROM jenis_pelanggaran WHERE kode_pelanggaran = :k AND id != :id AND deleted_at IS NULL LIMIT 1");
$chkK->execute(['k' => $data['kode_pelanggaran'], 'id' => $id]);
if ($chkK->fetch()) {
    jsonError(409, 'Kode pelanggaran sudah digunakan');
}

$stmt = $pdo->prepare("
    UPDATE jenis_pelanggaran 
    SET kode_pelanggaran = :kode_pelanggaran, 
        nama_pelanggaran = :nama_pelanggaran, 
        sanksi_poin = :sanksi_poin, 
        deskripsi_sanksi = :deskripsi_sanksi, 
        updated_at = NOW()
    WHERE id = :id
");

$stmt->execute([
    'kode_pelanggaran' => trim($data['kode_pelanggaran']),
    'nama_pelanggaran' => trim($data['nama_pelanggaran']),
    'sanksi_poin'      => (int)$data['sanksi_poin'],
    'deskripsi_sanksi' => trim($data['deskripsi_sanksi']),
    'id'               => $id,
]);

jsonResponse(true, 'Data jenis pelanggaran berhasil diperbarui');
