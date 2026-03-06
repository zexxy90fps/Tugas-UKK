<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$stmt = $pdo->prepare("
    SELECT s.id, s.jenis_surat, s.nomor_surat, s.tanggal_surat, s.id_siswa, s.keterangan, s.created_by, s.created_at, 
           siswa.nama as nama_siswa, siswa.nis, siswa.kelas
    FROM surat s
    JOIN siswa ON s.id_siswa = siswa.id
    WHERE s.deleted_at IS NULL
    ORDER BY s.created_at DESC
");
$stmt->execute();
$data = $stmt->fetchAll();

jsonResponse(true, 'Data surat berhasil diambil', $data);
