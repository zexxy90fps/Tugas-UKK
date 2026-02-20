<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;
validateRequired(['id'], $data);

try {
    $pdo->beginTransaction();

    // 1. Ambil data pelanggaran untuk mengambil poinnya
    $stmt = $pdo->prepare("SELECT id_siswa, poin FROM pelanggaran WHERE id = :id AND deleted_at IS NULL LIMIT 1");
    $stmt->execute(['id' => $data['id']]);
    $pelanggaran = $stmt->fetch();

    if (!$pelanggaran) {
        throw new Exception("Pelanggaran tidak ditemukan atau sudah dihapus");
    }

    $poin = (int)$pelanggaran['poin'];
    $idSiswa = $pelanggaran['id_siswa'];

    // 2. Soft delete pelanggaran
    $stmtDel = $pdo->prepare("UPDATE pelanggaran SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id");
    $stmtDel->execute(['id' => $data['id']]);

    // 3. Kurangi poin siswa karena pelanggaran dibatalkan/dihapus
    $stmtUpd = $pdo->prepare("
        UPDATE siswa 
        SET poin = poin - :poin, total_poin = total_poin - :poin
        WHERE id = :id_siswa
    ");
    $stmtUpd->execute([
        'poin' => $poin,
        'id_siswa' => $idSiswa
    ]);

    $pdo->commit();
    jsonResponse(true, 'Data pelanggaran berhasil dihapus', null);

} catch (Exception $e) {
    $pdo->rollBack();
    jsonError(500, $e->getMessage());
}
