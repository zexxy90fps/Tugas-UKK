<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

$stmt = $pdo->prepare("
    SELECT id, username, nama, nis, kelas, jurusan, jenis_kelamin,
           alamat, no_telp, email, poin, total_poin, created_at, updated_at
    FROM siswa
    WHERE deleted_at IS NULL
    ORDER BY nama ASC
");
$stmt->execute();
$siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil data orang tua
if (!empty($siswa)) {
    $ids = array_column($siswa, 'id');
    $in = str_repeat('?,', count($ids) - 1) . '?';
    
    $stmtOt = $pdo->prepare("SELECT id, id_siswa, nama, hubungan, telp, pekerjaan, alamat FROM orang_tua WHERE deleted_at IS NULL AND id_siswa IN ($in)");
    $stmtOt->execute($ids);
    $allOrtu = $stmtOt->fetchAll(PDO::FETCH_ASSOC);
    
    $ortuBySiswa = [];
    foreach ($allOrtu as $ot) {
        $ortuBySiswa[$ot['id_siswa']][] = $ot;
    }
    
    foreach ($siswa as &$s) {
        $s['orang_tua'] = $ortuBySiswa[$s['id']] ?? [];
    }
}

jsonResponse(true, 'Data siswa berhasil diambil', $siswa);
