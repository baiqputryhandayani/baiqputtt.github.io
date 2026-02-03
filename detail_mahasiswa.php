<?php
include "config.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Detail Pegawai</h2>

<p><b>Nama:</b> <?= $data['nama'] ?></p>
<p><b>NIP:</b> <?= decryptData($data['nip_enc']) ?></p>
<p><b>Alamat:</b> <?= decryptData($data['alamat_enkripsi']) ?></p>
<p><b>No HP:</b> <?= decryptData($data['nohp_enkripsi']) ?></p>

<br>
<a href="lihat_mahasiswa.php" class="btn dashboard">← Kembali</a>
</div>

</body>
</html>
