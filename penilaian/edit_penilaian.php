<?php
include "../config.php";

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
    <title>Edit Penilaian Pegawai</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Edit Penilaian Pegawai</h2>

<form action="update_penilaian.php" method="POST">
<input type="hidden" name="id" value="<?= $id ?>">

<label>Nama Pegawai</label>
<input type="text" value="<?= $data['nama'] ?>" readonly>

<label>NIP</label>
<input type="text" value="<?= decryptData($data['nip_enc']) ?>" readonly>

<label>Periode</label>
<input type="text" name="periode" value="<?= $data['periode'] ?>" required>

<label>Disiplin</label>
<input type="number" name="disiplin" value="<?= decryptData($data['disiplin']) ?>" required>

<label>Kinerja</label>
<input type="number" name="kinerja" value="<?= decryptData($data['kinerja']) ?>" required>

<label>Tanggung Jawab</label>
<input type="number" name="tanggung_jawab" value="<?= decryptData($data['tanggung_jawab']) ?>" required>

<button type="submit" class="btn edit">Update</button>
<a href="data_penilaian.php" class="btn dashboard">Kembali</a>
</form>

</div>
</body>
</html>
