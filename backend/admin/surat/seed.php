<?php
require_once __DIR__ . '/../../config/database.php';

try {
    // Clear existing data (optional, but good for resetting dummy data)
    $pdo->exec("TRUNCATE TABLE surat");

    // Insert dummy data
    $stmt = $pdo->prepare("
        INSERT INTO surat (jenis_surat, nomor_surat, tanggal_surat, id_siswa, keterangan, created_by, created_at)
        VALUES 
        ('Surat Panggilan Orang Tua', 'SP/001/2026', '2026-02-15', 12, 'Panggilan terkait akumulasi poin pelanggaran mencapai 50 poin', 'Admin', NOW()),
        ('Surat Peringatan 1', 'SP1/002/2026', '2026-02-16', 13, 'Peringatan pertama karena sering membolos', 'Admin', NOW()),
        ('Surat Peringatan 2', 'SP2/003/2026', '2026-02-20', 14, 'Peringatan kedua terkait seragam tidak rapi dan merokok', 'Admin', NOW()),
        ('Surat Panggilan Orang Tua', 'SP/004/2026', '2026-02-23', 15, 'Panggilan terakhir untuk wali murid', 'Admin', NOW()),
        ('Surat Peringatan Khusus', 'SPK/005/2026', '2026-02-25', 17, 'Peringatan keras karena berkelahi di sekolah', 'Admin', NOW())
    ");
    $stmt->execute();
    echo "Sedding success: Dummy data for tabel 'surat' inserted.\n";
} catch (PDOException $e) {
    echo "Seeding failed: " . $e->getMessage() . "\n";
}
