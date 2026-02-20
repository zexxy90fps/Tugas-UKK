<?php
require_once __DIR__ . '/../../auth/authorize.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/validation.php';

$currentUser = authorize(['admin', 'guru', 'bk']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method tidak diizinkan');
}

$data = $_POST;
validateRequired(['id', 'id_siswa', 'id_jenis_pelanggaran', 'keterangan'], $data);

try {
    $pdo->beginTransaction();

    // 1. Ambil data pelanggaran lama untuk mengetahui poin sebelumnya
    $stmtOld = $pdo->prepare("SELECT poin, id_siswa FROM pelanggaran WHERE id = :id AND deleted_at IS NULL LIMIT 1");
    $stmtOld->execute(['id' => $data['id']]);
    $oldPelanggaran = $stmtOld->fetch();

    if (!$oldPelanggaran) {
        throw new Exception("Data pelanggaran tidak ditemukan");
    }
    
    // Pastikan siswa yang diedit sama (opsional: bisa jadi mereka salah pilih siswa)
    if ($oldPelanggaran['id_siswa'] != $data['id_siswa']) {
        throw new Exception("ID Siswa tidak boleh diubah pada mode update ini, harap hapus dan buat ulang jika salah siswa.");
    }
    
    $oldPoin = (int)$oldPelanggaran['poin'];

    // 2. Ambil poin dari jenis pelanggaran yang baru dipilih
    $stmtKategori = $pdo->prepare("SELECT sanksi_poin FROM jenis_pelanggaran WHERE id = :id AND deleted_at IS NULL LIMIT 1");
    $stmtKategori->execute(['id' => $data['id_jenis_pelanggaran']]);
    $jenis = $stmtKategori->fetch();

    if (!$jenis) {
        throw new Exception("Jenis pelanggaran tidak ditemukan");
    }

    $newPoin = (int)$jenis['sanksi_poin'];

    // 3. Hitung selisih poin (Poin Baru - Poin Lama)
    $selisihPoin = $newPoin - $oldPoin;

    // 4. Update data pelanggaran
    $stmtUpd = $pdo->prepare("
        UPDATE pelanggaran
        SET id_jenis_pelanggaran = :id_jenis_pelanggaran,
            poin = :poin,
            keterangan = :keterangan,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = :id
    ");
    $stmtUpd->execute([
        'id_jenis_pelanggaran' => $data['id_jenis_pelanggaran'],
        'poin' => $newPoin,
        'keterangan' => trim($data['keterangan']),
        'id' => $data['id']
    ]);

    // 5. Update poin akumulasi siswa menggunakan selisih
    // Jika selisih positif (poin bertambah berat), poin siswa akan naik.
    // Jika selisih negatif (poin berkurang/pengurangan hukuman), poin siswa akan turun.
    if ($selisihPoin != 0) {
        $stmtUpdSiswa = $pdo->prepare("
            UPDATE siswa 
            SET poin = poin + :selisih, total_poin = total_poin + :selisih
            WHERE id = :id_siswa
        ");
        $stmtUpdSiswa->execute([
            'selisih' => $selisihPoin,
            'id_siswa' => $data['id_siswa']
        ]);
    }

    $pdo->commit();
    jsonResponse(true, 'Data pelanggaran berhasil diupdate', null);

} catch (Exception $e) {
    $pdo->rollBack();
    jsonError(500, $e->getMessage());
}
