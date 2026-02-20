<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$stmt = $pdo->prepare("
    SELECT id, username, nama, nis, kelas, jurusan, jenis_kelamin,
           alamat, no_telp, email, poin, total_poin, created_at, updated_at
    FROM siswa
    WHERE deleted_at IS NULL
    ORDER BY nama ASC
");
$stmt->execute();
$siswa = $stmt->fetchAll();

jsonResponse(true, 'Data siswa berhasil diambil', $siswa);
