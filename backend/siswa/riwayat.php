<?php
require_once __DIR__ . '/../auth/authorize.php';
require_once __DIR__ . '/../config/database.php';

// Pastikan hanya siswa yang bisa akses
$currentUser = authorize(['siswa']);
$id_siswa = $currentUser['user_id'];

// Ambil riwayat pelanggaran siswa
$stmt = $pdo->prepare("
    SELECT p.id, p.id_jenis_pelanggaran, p.poin, p.keterangan, p.created_at, 
           jp.nama_pelanggaran, jp.kode_pelanggaran
    FROM pelanggaran p
    JOIN jenis_pelanggaran jp ON p.id_jenis_pelanggaran = jp.id
    WHERE p.id_siswa = :id_siswa AND p.deleted_at IS NULL
    ORDER BY p.created_at DESC
");
$stmt->execute(['id_siswa' => $id_siswa]);
$data = $stmt->fetchAll();

jsonResponse(true, 'Data riwayat pelanggaran berhasil diambil', $data);
