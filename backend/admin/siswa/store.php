<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;

validateRequired(['username','password','nama','nis','kelas','jurusan','jenis_kelamin','alamat','no_telp','email'], $data);
validateEnum('jenis_kelamin', $data['jenis_kelamin'], ['L','P']);

// Cek username unik
$chk = $pdo->prepare("SELECT id FROM siswa WHERE username = :u AND deleted_at IS NULL LIMIT 1");
$chk->execute(['u' => $data['username']]);
if ($chk->fetch()) {
    jsonError(409, 'Username sudah digunakan');
}

// Cek NIS unik
$chkNis = $pdo->prepare("SELECT id FROM siswa WHERE nis = :n AND deleted_at IS NULL LIMIT 1");
$chkNis->execute(['n' => (int)$data['nis']]);
if ($chkNis->fetch()) {
    jsonError(409, 'NIS sudah digunakan');
}

$stmt = $pdo->prepare("
    INSERT INTO siswa (username, password, nama, nis, kelas, jurusan, jenis_kelamin, alamat, no_telp, email)
    VALUES (:username, :password, :nama, :nis, :kelas, :jurusan, :jenis_kelamin, :alamat, :no_telp, :email)
");
$stmt->execute([
    'username'      => trim($data['username']),
    'password'      => password_hash($data['password'], PASSWORD_BCRYPT),
    'nama'          => trim($data['nama']),
    'nis'           => (int)$data['nis'],
    'kelas'         => trim($data['kelas']),
    'jurusan'       => trim($data['jurusan']),
    'jenis_kelamin' => $data['jenis_kelamin'],
    'alamat'        => trim($data['alamat']),
    'no_telp'       => trim($data['no_telp']),
    'email'         => trim($data['email']),
]);

$newId = $pdo->lastInsertId();

// Simpan data orang tua (Ayah)
if (!empty($_POST['ayah_nama'])) {
    $stmtAyah = $pdo->prepare("
        INSERT INTO orang_tua (id_siswa, nama, hubungan, telp, pekerjaan, alamat)
        VALUES (:id_siswa, :nama, 'Ayah', :telp, :pekerjaan, :alamat)
    ");
    $stmtAyah->execute([
        'id_siswa'  => $newId,
        'nama'      => trim($_POST['ayah_nama']),
        'telp'      => trim($_POST['ayah_telp'] ?? ''),
        'pekerjaan' => trim($_POST['ayah_pekerjaan'] ?? ''),
        'alamat'    => trim($_POST['ayah_alamat'] ?? '')
    ]);
}

// Simpan data orang tua (Ibu)
if (!empty($_POST['ibu_nama'])) {
    $stmtIbu = $pdo->prepare("
        INSERT INTO orang_tua (id_siswa, nama, hubungan, telp, pekerjaan, alamat)
        VALUES (:id_siswa, :nama, 'Ibu', :telp, :pekerjaan, :alamat)
    ");
    $stmtIbu->execute([
        'id_siswa'  => $newId,
        'nama'      => trim($_POST['ibu_nama']),
        'telp'      => trim($_POST['ibu_telp'] ?? ''),
        'pekerjaan' => trim($_POST['ibu_pekerjaan'] ?? ''),
        'alamat'    => trim($_POST['ibu_alamat'] ?? '')
    ]);
}

jsonResponse(true, 'Siswa berhasil ditambahkan', ['id' => $newId], 201);
