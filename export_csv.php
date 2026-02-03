<?php
include "config.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="data_penilaian_pegawai.csv"');

$output = fopen("php://output", "w");

// 🔥 Tambahan biar Excel langsung baca UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Header kolom (pakai ; supaya Excel Indonesia rapi)
fputcsv($output, [
    'Nama Pegawai',
    'NIP',
    'Periode',
    'Disiplin',
    'Kinerja',
    'Tanggung Jawab'
], ';');

// Query data
$query = mysqli_query($conn, "SELECT m.nama, n.nip_enc, n.periode, n.disiplin, n.kinerja, n.tanggung_jawab
                              FROM penilaian n
                              JOIN mahasiswa m ON n.nip_hash = SHA2(m.nip,256)
                              ORDER BY n.id_penilaian DESC");

while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, [
        $row['nama'],
        decryptData($row['nip_enc']),
        $row['periode'],
        decryptData($row['disiplin']),
        decryptData($row['kinerja']),
        decryptData($row['tanggung_jawab'])
    ], ';'); // 🔥 pakai pemisah ;
}

fclose($output);
exit;
?>
