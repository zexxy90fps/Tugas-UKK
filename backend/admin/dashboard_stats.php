<?php
require_once __DIR__ . '/../auth/authorize.php';
require_once __DIR__ . '/../config/database.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

try {
    // 1. Total Siswa Aktif
    $stmtSiswa = $pdo->query("SELECT COUNT(id) as total FROM siswa WHERE deleted_at IS NULL");
    $totalSiswa = $stmtSiswa->fetch()['total'] ?? 0;

    // 2. Total Guru & Admin Aktif
    $stmtGuru = $pdo->query("SELECT COUNT(id) as total FROM guru WHERE deleted_at IS NULL");
    $totalGuru = $stmtGuru->fetch()['total'] ?? 0;

    // 3. Total Pelanggaran (Transaksi)
    $stmtPel = $pdo->query("SELECT COUNT(id) as total FROM pelanggaran WHERE deleted_at IS NULL");
    $totalPelanggaran = $stmtPel->fetch()['total'] ?? 0;

    // 4. 5 Pelanggaran Terakhir
    $stmtLatest = $pdo->prepare("
        SELECT p.id, p.keterangan, p.poin, p.created_at, s.nama as nama_siswa, s.nis, s.kelas, jp.nama_pelanggaran
        FROM pelanggaran p
        JOIN siswa s ON p.id_siswa = s.id
        JOIN jenis_pelanggaran jp ON p.id_jenis_pelanggaran = jp.id
        WHERE p.deleted_at IS NULL
        ORDER BY p.created_at DESC
        LIMIT 5
    ");
    $stmtLatest->execute();
    $latestPelanggaran = $stmtLatest->fetchAll();

    jsonResponse(true, 'Data dashboard berhasil diambil', [
        'stats' => [
            'total_siswa' => $totalSiswa,
            'total_guru' => $totalGuru,
            'total_pelanggaran' => $totalPelanggaran
        ],
        'recent_pelanggaran' => $latestPelanggaran
    ]);

} catch (Exception $e) {
    jsonError(500, 'Gagal mengambil data statistik: ' . $e->getMessage());
}
