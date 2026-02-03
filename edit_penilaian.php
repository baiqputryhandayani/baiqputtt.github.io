<?php
include "../config.php";
$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM penilaian WHERE id_penilaian='$id'");
$d = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penilaian</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>Edit Penilaian</h2>

<form action="update_penilaian.php" method="POST">
<input type="hidden" name="id" value="<?= $id ?>">

<label>Periode</label>
<input type="text" name="periode" value="<?= $d['periode'] ?>" required>

<label>Disiplin</label>
<input type="number" name="disiplin" value="<?= decryptData($d['disiplin']) ?>" required>

<label>Kinerja</label>
<input type="number" name="kinerja" value="<?= decryptData($d['kinerja']) ?>" required>

<label>Tanggung Jawab</label>
<input type="number" name="tanggung_jawab" value="<?= decryptData($d['tanggung_jawab']) ?>" required>

<button type="submit" class="btn edit">Update</button>
</form>
</div>
</body>
</html>
