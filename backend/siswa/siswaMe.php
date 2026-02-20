<?php
require_once __DIR__ . '/../auth/authorize.php';
require_once __DIR__ . '/../config/database.php';

// Pastikan hanya siswa yang bisa akses
$currentUser = authorize(['siswa']);
$id_siswa = $currentUser['user_id'];

// Ambil data detail siswa
$stmt = $pdo->prepare("
    SELECT id, username, nama, nis as nisn, kelas, jurusan, jenis_kelamin, 
           alamat, no_telp as telepon, email, poin as total_poin, total_poin as poin_history
    FROM siswa
    WHERE id = :id AND deleted_at IS NULL
    LIMIT 1
");
$stmt->execute(['id' => $id_siswa]);
$siswa = $stmt->fetch();

if (!$siswa) {
    jsonError(404, 'Data siswa tidak ditemukan');
}

// Ambil statistik total pelanggaran dari tabel pelanggaran
$stmtStats = $pdo->prepare("
    SELECT COUNT(id) as total_pelanggaran, MAX(created_at) as pelanggaran_terakhir
    FROM pelanggaran
    WHERE id_siswa = :id_siswa AND deleted_at IS NULL
");
$stmtStats->execute(['id_siswa' => $id_siswa]);
$stats = $stmtStats->fetch();

// Format response agar sesuai dengan kebutuhan frontend
$responseData = [
    'nama'                 => $siswa['nama'],
    'kelas'                => $siswa['kelas'],
    'nisn'                 => $siswa['nisn'],
    'email'                => $siswa['email'],
    'telepon'              => $siswa['telepon'],
    'alamat'               => $siswa['alamat'],
    'total_poin'           => (int)$siswa['total_poin'], // Sisa poin aktif
    'total_pelanggaran'    => (int)($stats['total_pelanggaran'] ?? 0),
    'pelanggaran_terakhir' => $stats['pelanggaran_terakhir']
];

jsonResponse(true, 'Profil siswa berhasil diambil', $responseData);
