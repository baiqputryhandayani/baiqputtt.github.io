<?php
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST['nip'])) {
        die("Pegawai belum dipilih.");
    }

    // 🔐 Samakan dengan sistem mahasiswa (terenkripsi)
    $nip = $_POST['nip'];
    $periode = $_POST['periode'];

    $disiplin = encryptData($_POST['disiplin']);
    $kinerja = encryptData($_POST['kinerja']);
    $tanggung_jawab = encryptData($_POST['tanggung_jawab']);

    $query = "INSERT INTO penilaian 
              (nip, periode, disiplin, kinerja, tanggung_jawab)
              VALUES 
              ('$nip', '$periode', '$disiplin', '$kinerja', '$tanggung_jawab')";

    if (!mysqli_query($conn, $query)) {
        die("Gagal menyimpan: " . mysqli_error($conn));
    }

    header("Location: data_penilaian.php");
    exit;
}
?>
