<?php
include "../config.php";

$id = $_POST['id'];
$periode = $_POST['periode'];
$disiplin = encryptData($_POST['disiplin']);
$kinerja = encryptData($_POST['kinerja']);
$tanggung_jawab = encryptData($_POST['tanggung_jawab']);

$query = "UPDATE penilaian SET
            periode='$periode',
            disiplin='$disiplin',
            kinerja='$kinerja',
            tanggung_jawab='$tanggung_jawab'
          WHERE id_penilaian='$id'";

if (!mysqli_query($conn, $query)) {
    die("Gagal update: " . mysqli_error($conn));
}

header("Location: data_penilaian.php");
exit;
?>
