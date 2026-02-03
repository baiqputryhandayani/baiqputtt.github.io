<?php
include "../config.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT m.nama, m.nip, n.* 
                              FROM penilaian n
                              JOIN mahasiswa m ON n.nip = m.nip
                              WHERE n.id_penilaian='$id'");

$d = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Penilaian</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>Detail Penilaian Pegawai</h2>

<p><b>Nama:</b> <?= $d['nama'] ?></p>
<p><b>NIP:</b> <?= $d['nip'] ?></p>
<p><b>Periode:</b> <?= $d['periode'] ?></p>
<p><b>Disiplin:</b> <?= decryptData($d['disiplin']) ?></p>
<p><b>Kinerja:</b> <?= decryptData($d['kinerja']) ?></p>
<p><b>Tanggung Jawab:</b> <?= decryptData($d['tanggung_jawab']) ?></p>

<br>
<a href="data_penilaian.php" class="btn dashboard">Kembali</a>
</div>
</body>
</html>
