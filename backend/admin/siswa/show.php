<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$stmt = $pdo->prepare("
    SELECT id, username, nama, nis, kelas, jurusan, jenis_kelamin,
           alamat, no_telp, email, poin, total_poin, created_at, updated_at
    FROM siswa
    WHERE id = :id AND deleted_at IS NULL
    LIMIT 1
");
$stmt->execute(['id' => $id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    jsonError(404, 'Siswa tidak ditemukan');
}

// Ambil data orang tua
$stmtOt = $pdo->prepare("
    SELECT id, nama, hubungan, telp, pekerjaan, alamat
    FROM orang_tua
    WHERE id_siswa = :id AND deleted_at IS NULL
");
$stmtOt->execute(['id' => $id]);
$siswa['orang_tua'] = $stmtOt->fetchAll();

jsonResponse(true, 'Detail siswa berhasil diambil', $siswa);
