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

$chk = $pdo->prepare("SELECT id FROM guru WHERE id = :id AND deleted_at IS NULL LIMIT 1");
$chk->execute(['id' => $id]);
if (!$chk->fetch()) {
    jsonError(404, 'Guru tidak ditemukan');
}

$data = $_POST;
validateRequired(['nama','kode_guru','jenis_kelamin','email','role'], $data);
validateEnum('jenis_kelamin', $data['jenis_kelamin'], ['L','P']);
validateEnum('role', $data['role'], ['admin','guru','bk']);

$fields = "nama=:nama, kode_guru=:kode_guru, jenis_kelamin=:jenis_kelamin, email=:email, role=:role, updated_at=NOW()";
$params = [
    'nama'          => trim($data['nama']),
    'kode_guru'     => trim($data['kode_guru']),
    'jenis_kelamin' => $data['jenis_kelamin'],
    'email'         => trim($data['email']),
    'role'          => $data['role'],
    'id'            => $id,
];

if (!empty($data['password'])) {
    $fields .= ', password=:password';
    $params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
}

if (!empty($data['username'])) {
    $chkU = $pdo->prepare("SELECT id FROM guru WHERE username = :u AND id != :id AND deleted_at IS NULL LIMIT 1");
    $chkU->execute(['u' => $data['username'], 'id' => $id]);
    if ($chkU->fetch()) {
        jsonError(409, 'Username sudah digunakan');
    }
    $fields .= ', username=:username';
    $params['username'] = trim($data['username']);
}

$stmt = $pdo->prepare("UPDATE guru SET $fields WHERE id = :id");
$stmt->execute($params);

jsonResponse(true, 'Data guru berhasil diperbarui');
