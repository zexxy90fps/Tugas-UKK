<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;
validateRequired(['id_siswa', 'id_jenis_pelanggaran', 'keterangan'], $data);

try {
    $pdo->beginTransaction();

    // Ambil poin pelanggaran dari master
    $stmtCek = $pdo->prepare("SELECT sanksi_poin FROM jenis_pelanggaran WHERE id = :id AND deleted_at IS NULL LIMIT 1");
    $stmtCek->execute(['id' => $data['id_jenis_pelanggaran']]);
    $jenis = $stmtCek->fetch();

    if (!$jenis) {
        throw new Exception("Jenis pelanggaran tidak ditemukan");
    }

    $poin = (int)$jenis['sanksi_poin'];

    // Insert Pelanggaran
    $stmtIns = $pdo->prepare("
        INSERT INTO pelanggaran (id_siswa, id_jenis_pelanggaran, poin, keterangan)
        VALUES (:id_siswa, :id_jenis_pelanggaran, :poin, :keterangan)
    ");
    $stmtIns->execute([
        'id_siswa' => $data['id_siswa'],
        'id_jenis_pelanggaran' => $data['id_jenis_pelanggaran'],
        'poin' => $poin,
        'keterangan' => trim($data['keterangan'])
    ]);

    $newId = $pdo->lastInsertId();

    // Tambah poin siswa
    $stmtUpd = $pdo->prepare("
        UPDATE siswa 
        SET poin = poin + :poin, total_poin = total_poin + :poin
        WHERE id = :id_siswa
    ");
    $stmtUpd->execute([
        'poin' => $poin,
        'id_siswa' => $data['id_siswa']
    ]);

    $pdo->commit();
    jsonResponse(true, 'Pelanggaran berhasil ditambahkan', ['id' => $newId], 201);
} catch (Exception $e) {
    $pdo->rollBack();
    jsonError(500, $e->getMessage());
}
