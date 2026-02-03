<?php
include "../config.php";

$id = $_POST['id'];
$periode = $_POST['periode'];
$disiplin = encryptData($_POST['disiplin']);
$kinerja = encryptData($_POST['kinerja']);
$tanggung_jawab = encryptData($_POST['tanggung_jawab']);

mysqli_query($conn, "UPDATE penilaian SET
    periode='$periode',
    disiplin='$disiplin',
    kinerja='$kinerja',
    tanggung_jawab='$tanggung_jawab'
    WHERE id_penilaian='$id'");

header("Location: data_penilaian.php");
?>
