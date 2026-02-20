<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$stmt = $pdo->prepare("
    SELECT p.id, p.id_jenis_pelanggaran, p.id_siswa, p.poin, p.keterangan, p.created_at, 
           s.nama as nama_siswa, s.nis, s.kelas, 
           jp.nama_pelanggaran, jp.kode_pelanggaran
    FROM pelanggaran p
    JOIN siswa s ON p.id_siswa = s.id
    JOIN jenis_pelanggaran jp ON p.id_jenis_pelanggaran = jp.id
    WHERE p.deleted_at IS NULL
    ORDER BY p.created_at DESC
");
$stmt->execute();
$data = $stmt->fetchAll();

jsonResponse(true, 'Data riwayat pelanggaran berhasil diambil', $data);
