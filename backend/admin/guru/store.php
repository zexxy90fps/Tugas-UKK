<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;

validateRequired(['username','password','nama','kode_guru','jenis_kelamin','email','role'], $data);
validateEnum('jenis_kelamin', $data['jenis_kelamin'], ['L','P']);
validateEnum('role', $data['role'], ['admin','guru','bk']);

// Cek username unik
$chk = $pdo->prepare("SELECT id FROM guru WHERE username = :u AND deleted_at IS NULL LIMIT 1");
$chk->execute(['u' => $data['username']]);
if ($chk->fetch()) {
    jsonError(409, 'Username sudah digunakan');
}

$stmt = $pdo->prepare("
    INSERT INTO guru (username, password, nama, kode_guru, jenis_kelamin, email, role)
    VALUES (:username, :password, :nama, :kode_guru, :jenis_kelamin, :email, :role)
");
$stmt->execute([
    'username'      => trim($data['username']),
    'password'      => password_hash($data['password'], PASSWORD_BCRYPT),
    'nama'          => trim($data['nama']),
    'kode_guru'     => trim($data['kode_guru']),
    'jenis_kelamin' => $data['jenis_kelamin'],
    'email'         => trim($data['email']),
    'role'          => $data['role'],
]);

$newId = $pdo->lastInsertId();
jsonResponse(true, 'Guru berhasil ditambahkan', ['id' => $newId], 201);
