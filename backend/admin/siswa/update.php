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
$fieldsArr = [
    "nama=:nama", "nis=:nis", "kelas=:kelas", "jurusan=:jurusan", 
    "jenis_kelamin=:jenis_kelamin", "alamat=:alamat", "no_telp=:no_telp", "email=:email", "updated_at=NOW()"
];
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
    $fieldsArr[] = 'password=:password';
    $params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
}

if (!empty($data['username'])) {
    // Cek username unik (exclude diri sendiri)
    $chkU = $pdo->prepare("SELECT id FROM siswa WHERE username = :u AND id != :id AND deleted_at IS NULL LIMIT 1");
    $chkU->execute(['u' => $data['username'], 'id' => $id]);
    if ($chkU->fetch()) {
        jsonError(409, 'Username sudah digunakan');
    }
    $fieldsArr[] = 'username=:username';
    $params['username'] = trim($data['username']);
}

$fieldsStr = implode(', ', $fieldsArr);
$stmt = $pdo->prepare("UPDATE siswa SET $fieldsStr WHERE id = :id");
$stmt->execute($params);

// Helper function untuk update atau insert orang tua
function saveOrtu($pdo, $id_siswa, $nama, $hubungan, $telp, $pekerjaan, $alamat) {
    if (empty($nama)) return;

    $chkOt = $pdo->prepare("SELECT id FROM orang_tua WHERE id_siswa = :id_siswa AND hubungan = :hubungan AND deleted_at IS NULL LIMIT 1");
    $chkOt->execute(['id_siswa' => $id_siswa, 'hubungan' => $hubungan]);
    $ot = $chkOt->fetch();
    
    if ($ot) {
        $stmtOt = $pdo->prepare("
            UPDATE orang_tua 
            SET nama = :nama, telp = :telp, pekerjaan = :pekerjaan, alamat = :alamat, updated_at = NOW()
            WHERE id = :id
        ");
        $stmtOt->execute([
            'nama'      => trim($nama),
            'telp'      => trim($telp),
            'pekerjaan' => trim($pekerjaan),
            'alamat'    => trim($alamat),
            'id'        => $ot['id']
        ]);
    } else {
        $stmtOt = $pdo->prepare("
            INSERT INTO orang_tua (id_siswa, nama, hubungan, telp, pekerjaan, alamat)
            VALUES (:id_siswa, :nama, :hubungan, :telp, :pekerjaan, :alamat)
        ");
        $stmtOt->execute([
            'id_siswa'  => $id_siswa,
            'nama'      => trim($nama),
            'hubungan'  => $hubungan,
            'telp'      => trim($telp),
            'pekerjaan' => trim($pekerjaan),
            'alamat'    => trim($alamat)
        ]);
    }
}

// Simpan data Ayah
saveOrtu(
    $pdo, 
    $id, 
    $_POST['ayah_nama'] ?? '', 
    'Ayah',
    $_POST['ayah_telp'] ?? '', 
    $_POST['ayah_pekerjaan'] ?? '', 
    $_POST['ayah_alamat'] ?? ''
);

// Simpan data Ibu
saveOrtu(
    $pdo, 
    $id, 
    $_POST['ibu_nama'] ?? '', 
    'Ibu',
    $_POST['ibu_telp'] ?? '', 
    $_POST['ibu_pekerjaan'] ?? '', 
    $_POST['ibu_alamat'] ?? ''
);

jsonResponse(true, 'Data siswa berhasil diperbarui');
