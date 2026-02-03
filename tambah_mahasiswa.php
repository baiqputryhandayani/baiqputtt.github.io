<?php
include "config.php";

if (isset($_POST["simpan"])) {
    $nama = $_POST["nama"];
    $nip  = encryptData($_POST["nip"]);
    $alamat = encryptData($_POST["alamat"]);
    $nohp   = encryptData($_POST["nohp"]);

    mysqli_query($conn, "INSERT INTO mahasiswa (nama, nip_enc, alamat_enkripsi, nohp_enkripsi)
                         VALUES ('$nama', '$nip', '$alamat', '$nohp')");

    echo "<script>alert('Data berhasil disimpan');window.location='lihat_mahasiswa.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Tambah Data Pegawai</h2>

<form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>NIP</label>
    <input type="text" name="nip" required>

    <label>Alamat</label>
    <textarea name="alamat" required></textarea>

    <label>No HP</label>
    <input type="text" name="nohp" required>

    <button type="submit" name="simpan" class="btn edit">Simpan</button>
    <a href="lihat_mahasiswa.php" class="btn dashboard">Kembali</a>
</form>
</div>

</body>
</html>
