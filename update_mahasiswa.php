<?php
include "config.php";

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$nip    = $_POST['nip'];
$alamat = $_POST['alamat'];
$nohp   = $_POST['nohp'];

/* Enkripsi ulang data */
$nip_enc     = encryptData($nip);
$alamat_enc  = encryptData($alamat);
$nohp_enc    = encryptData($nohp);

/* Update data */
$query = "UPDATE mahasiswa SET 
            nama = '$nama',
            nip_enc = '$nip_enc',
            alamat_enkripsi = '$alamat_enc',
            nohp_enkripsi = '$nohp_enc'
          WHERE id = '$id'";

mysqli_query($conn, $query);

/* Kembali ke halaman data */
header("Location: lihat_mahasiswa.php");
exit;
?>
