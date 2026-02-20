<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin']);

$stmt = $pdo->prepare("
    SELECT id, username, nama, kode_guru, jenis_kelamin, email, role, created_at, updated_at
    FROM guru
    WHERE deleted_at IS NULL
    ORDER BY nama ASC
");
$stmt->execute();
$guru = $stmt->fetchAll();

jsonResponse(true, 'Data guru berhasil diambil', $guru);
