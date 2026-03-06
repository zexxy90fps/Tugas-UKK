<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    jsonError(400, 'Parameter id tidak valid');
}

// Cek siswa ada
$chk = $pdo->prepare("SELECT id FROM siswa WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
if (!$chk->fetch()) {
    jsonError(404, 'Siswa tidak ditemukan');
}

$data = $_POST;
validateRequired(['nama','nis','kelas','jurusan','jenis_kelamin','alamat','no_telp','email'], $data);
validateEnum('jenis_kelamin', $data['jenis_kelamin'], ['L','P']);

// Pastikan NIS unik (exclude diri sendiri)
if (!empty($data['nis'])) {
    $chkNis = $pdo->prepare("SELECT id FROM siswa WHERE nis = :n AND id != :id AND deleted_at IS NULL LIMIT 1");
    $chkNis->execute(['n' => (int)$data['nis'], 'id' => $id]);
    if ($chkNis->fetch()) {
        jsonError(409, 'NIS sudah digunakan oleh siswa lain');
    }
}

// Build query — password opsional
$fields = "nama=:nama, nis=:nis, kelas=:kelas, jurusan=:jurusan, jenis_kelamin=:jenis_kelamin,
           alamat=:alamat, no_telp=:no_telp, email=:email, updated_at=NOW()";
$params = [
    'nama'          => trim($data['nama']),
    'nis'           => (int)$data['nis'],
    'kelas'         => trim($data['kelas']),
    'jurusan'       => trim($data['jurusan']),
    'jenis_kelamin' => $data['jenis_kelamin'],
    'alamat'        => trim($data['alamat']),
    'no_telp'       => trim($data['no_telp']),
    'email'         => trim($data['email']),
    'id'            => $id,
];

if (!empty($data['password'])) {
    $fields .= ', password=:password';
    $params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
}

if (!empty($data['username'])) {
    // Cek username unik (exclude diri sendiri)
    $chkU = $pdo->prepare("SELECT id FROM siswa WHERE username = :u AND id != :id AND deleted_at IS NULL LIMIT 1");
    $chkU->execute(['u' => $data['username'], 'id' => $id]);
    if ($chkU->fetch()) {
        jsonError(409, 'Username sudah digunakan');
    }
    $fields .= ', username=:username';
    $params['username'] = trim($data['username']);
}

$stmt = $pdo->prepare("UPDATE siswa SET $fields WHERE id = :id");
$stmt->execute($params);

jsonResponse(true, 'Data siswa berhasil diperbarui');
