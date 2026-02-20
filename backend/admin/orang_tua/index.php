<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

// Support filter by id_siswa
$id_siswa = isset($_GET['id_siswa']) ? (int)$_GET['id_siswa'] : 0;

$sql = "
    SELECT ot.id, ot.id_siswa, ot.nama as nama_ortu, ot.hubungan, ot.telp, ot.pekerjaan, ot.alamat,
           s.nama as nama_siswa, s.nis, s.kelas
    FROM orang_tua ot
    LEFT JOIN siswa s ON ot.id_siswa = s.id
    WHERE ot.deleted_at IS NULL
";

$params = [];
if ($id_siswa > 0) {
    $sql .= " AND ot.id_siswa = :id_siswa";
    $params['id_siswa'] = $id_siswa;
}
$sql .= " ORDER BY s.nama ASC, ot.hubungan ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

jsonResponse(true, 'Data orang tua berhasil diambil', $data);
