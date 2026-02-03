<?php
include "config.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Edit Pegawai</h2>

<form action="update_mahasiswa.php" method="POST">
<input type="hidden" name="id" value="<?= $id ?>">

<label>Nama</label>
<input type="text" name="nama" value="<?= $data['nama'] ?>" required>

<label>NIP</label>
<input type="text" name="nip" value="<?= decryptData($data['nip_enc']) ?>" required>

<label>Alamat</label>
<input type="text" name="alamat" value="<?= decryptData($data['alamat_enkripsi']) ?>" required>

<label>No HP</label>
<input type="text" name="nohp" value="<?= decryptData($data['nohp_enkripsi']) ?>" required>

<button type="submit" class="btn edit">Update</button>
</form>

</div>
</body>
</html>
