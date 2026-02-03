<?php
include "../config.php";

if (!isset($_GET['id'])) {
    die("ID penilaian tidak ditemukan.");
}

$id = $_GET['id'];

$query = "SELECT m.nama, m.nip_enc, n.*
          FROM penilaian n
          JOIN mahasiswa m ON n.nip = m.nip_enc
          WHERE n.id_penilaian = '$id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data Tidak Ditemukan");
}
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

<p><strong>Nama:</strong> <?= $data['nama'] ?></p>
<p><strong>NIP:</strong> <?= decryptData($data['nip_enc']) ?></p>
<p><strong>Periode:</strong> <?= $data['periode'] ?></p>
<p><strong>Disiplin:</strong> <?= decryptData($data['disiplin']) ?></p>
<p><strong>Kinerja:</strong> <?= decryptData($data['kinerja']) ?></p>
<p><strong>Tanggung Jawab:</strong> <?= decryptData($data['tanggung_jawab']) ?></p>

<br>
<a href="data_penilaian.php" class="btn dashboard">← Kembali</a>
</div>

</body>
</html>
