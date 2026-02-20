<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

$chk = $pdo->prepare("SELECT id, id_siswa FROM orang_tua WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
$ot = $chk->fetch();
if (!$ot) {
    jsonError(404, 'Data orang tua tidak ditemukan');
}

$data = $_POST;
validateRequired(['nama', 'hubungan', 'telp', 'pekerjaan', 'alamat'], $data);
validateEnum('hubungan', $data['hubungan'], ['ayah', 'ibu']);

// Cek apakah hubungan double (selain dirinya sendiri)
$chkHubungan = $pdo->prepare("
    SELECT id FROM orang_tua 
    WHERE id_siswa = :id_siswa 
      AND hubungan = :hubungan 
      AND id != :id 
      AND deleted_at IS NULL 
    LIMIT 1
");
$chkHubungan->execute([
    'id_siswa' => $ot['id_siswa'], // id_siswa tidak bisa diubah
    'hubungan' => $data['hubungan'],
    'id'       => $id
]);
if ($chkHubungan->fetch()) {
    jsonError(409, "Siswa ini sudah memiliki data {$data['hubungan']} lain");
}

$stmt = $pdo->prepare("
    UPDATE orang_tua 
    SET nama = :nama, 
        hubungan = :hubungan, 
        telp = :telp, 
        pekerjaan = :pekerjaan, 
        alamat = :alamat, 
        updated_at = NOW()
    WHERE id = :id
");

$stmt->execute([
    'nama'      => trim($data['nama']),
    'hubungan'  => $data['hubungan'],
    'telp'      => trim($data['telp']),
    'pekerjaan' => trim($data['pekerjaan']),
    'alamat'    => trim($data['alamat']),
    'id'        => $id,
]);

jsonResponse(true, 'Data orang tua berhasil diperbarui');
