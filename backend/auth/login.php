<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

header('Content-Type: application/json');

// Hanya izinkan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

// Ambil input
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi input
if ($username === '' || $password === '') {
    jsonError(400, 'Username dan password wajib diisi');
}

// ─── Cek tabel GURU terlebih dahulu 
$stmtGuru = $pdo->prepare("
    SELECT id, username, password, nama, role
    FROM guru
    WHERE username = :username
      AND deleted_at IS NULL
    LIMIT 1
");
$stmtGuru->execute(['username' => $username]);
$user     = $stmtGuru->fetch(PDO::FETCH_ASSOC);
$userType = null;

if ($user) {
    $userType = 'guru';
} else {
    // ─── Cek tabel SISWA ─────────────────────────────────────────────────────
    $stmtSiswa = $pdo->prepare("
        SELECT id, username, password, nama, kelas, jurusan, nis, poin
        FROM siswa
        WHERE username = :username
          AND deleted_at IS NULL
        LIMIT 1
    ");
    $stmtSiswa->execute(['username' => $username]);
    $user = $stmtSiswa->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $userType     = 'siswa';
        $user['role'] = 'siswa'; // role manual untuk siswa
    }
}

// User tidak ditemukan
if (!$user) {
    jsonError(401, 'Username atau password salah');
}

// ─── Verifikasi password (bcrypt) ────────────────────────────────────────────
if (!password_verify($password, $user['password'])) {
    jsonError(401, 'Username atau password salah');
}

// ─── Simpan session ──────────────────────────────────────────────────────────
$_SESSION['login']     = true;
$_SESSION['user_id']   = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['nama']      = $user['nama'];
$_SESSION['role']      = $user['role'];
$_SESSION['user_type'] = $userType;

// ─── Susun data user untuk response (tanpa password) ─────────────────────────
$userData = [
    'id'        => $user['id'],
    'username'  => $user['username'],
    'nama'      => $user['nama'],
    'role'      => $user['role'],
    'user_type' => $userType,
];

// Tambah field ekstra untuk siswa
if ($userType === 'siswa') {
    $userData['kelas']   = $user['kelas']   ?? null;
    $userData['jurusan'] = $user['jurusan'] ?? null;
    $userData['nis']     = $user['nis']     ?? null;
    $userData['poin']    = $user['poin']    ?? 0;
}

jsonResponse(true, 'Login berhasil', $userData, 200);
