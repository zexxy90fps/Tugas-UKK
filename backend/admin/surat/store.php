<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;
validateRequired(['jenis_surat', 'nomor_surat', 'tanggal_surat', 'id_siswa', 'keterangan'], $data);

try {
    $stmtIns = $pdo->prepare("
        INSERT INTO surat (jenis_surat, nomor_surat, tanggal_surat, id_siswa, keterangan, created_by, created_at)
        VALUES (:jenis_surat, :nomor_surat, :tanggal_surat, :id_siswa, :keterangan, :created_by, NOW())
    ");
    $stmtIns->execute([
        'jenis_surat' => trim($data['jenis_surat']),
        'nomor_surat' => trim($data['nomor_surat']),
        'tanggal_surat' => $data['tanggal_surat'],
        'id_siswa' => $data['id_siswa'],
        'keterangan' => trim($data['keterangan']),
        'created_by' => $currentUser['nama'] ?? 'Admin' // Adjust depending on user auth payload
    ]);

    $newId = $pdo->lastInsertId();

    jsonResponse(true, 'Data surat berhasil ditambahkan', ['id' => $newId], 201);
} catch (Exception $e) {
    jsonError(500, "Terjadi kesalahan: " . $e->getMessage());
}
