<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;
validateRequired(['id', 'jenis_surat', 'nomor_surat', 'tanggal_surat', 'id_siswa', 'keterangan'], $data);

try {
    $stmtUpd = $pdo->prepare("
        UPDATE surat 
        SET jenis_surat = :jenis_surat,
            nomor_surat = :nomor_surat,
            tanggal_surat = :tanggal_surat,
            id_siswa = :id_siswa,
            keterangan = :keterangan,
            updated_at = NOW()
        WHERE id = :id AND deleted_at IS NULL
    ");
    $stmtUpd->execute([
        'id' => $data['id'],
        'jenis_surat' => trim($data['jenis_surat']),
        'nomor_surat' => trim($data['nomor_surat']),
        'tanggal_surat' => $data['tanggal_surat'],
        'id_siswa' => $data['id_siswa'],
        'keterangan' => trim($data['keterangan'])
    ]);

    if ($stmtUpd->rowCount() === 0) {
        jsonError(404, 'Data tidak ditemukan atau tidak ada perubahan');
    }

    jsonResponse(true, 'Data surat berhasil diupdate');
} catch (Exception $e) {
    jsonError(500, "Terjadi kesalahan: " . $e->getMessage());
}
