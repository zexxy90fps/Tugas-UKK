<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;

validateRequired(['id_siswa', 'nama', 'hubungan', 'telp', 'pekerjaan', 'alamat'], $data);
validateEnum('hubungan', $data['hubungan'], ['ayah', 'ibu']);

$id_siswa = (int)$data['id_siswa'];

// Cek apakah siswa ada
$chkSiswa = $pdo->prepare("SELECT id FROM siswa WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chkSiswa->execute(['id' => $id_siswa]);
if (!$chkSiswa->fetch()) {
    jsonError(404, 'Data siswa tidak ditemukan');
}

// Cek maks 2 orang tua (ayah & ibu) per siswa
$chkHubungan = $pdo->prepare("SELECT id FROM orang_tua WHERE id_siswa = :id_siswa AND hubungan = :hubungan AND deleted_at IS NULL LIMIT 1");
$chkHubungan->execute([
    'id_siswa' => $id_siswa,
    'hubungan' => $data['hubungan']
]);
if ($chkHubungan->fetch()) {
    jsonError(409, "Siswa ini sudah memiliki data {$data['hubungan']}");
}

$stmt = $pdo->prepare("
    INSERT INTO orang_tua (id_siswa, nama, hubungan, telp, pekerjaan, alamat)
    VALUES (:id_siswa, :nama, :hubungan, :telp, :pekerjaan, :alamat)
");
$stmt->execute([
    'id_siswa'  => $id_siswa,
    'nama'      => trim($data['nama']),
    'hubungan'  => $data['hubungan'],
    'telp'      => trim($data['telp']),
    'pekerjaan' => trim($data['pekerjaan']),
    'alamat'    => trim($data['alamat']),
]);

$newId = $pdo->lastInsertId();
jsonResponse(true, 'Data orang tua berhasil ditambahkan', ['id' => $newId], 201);
