<?php
include "../config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penilaian Pegawai</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Form Penilaian Pegawai</h2>

<a href="data_penilaian.php" class="btn dashboard">← Kembali ke Data Penilaian</a>
<br><br>

<form action="proses_penilaian.php" method="POST">

    <label>Pilih Pegawai</label>
    <select name="nip" required>
<option value="">-- Pilih Pegawai --</option>
<?php
$pegawai = mysqli_query($conn, "SELECT nama, nip_enc FROM mahasiswa ORDER BY nama ASC");
while($p = mysqli_fetch_assoc($pegawai)){
    $nip_asli = decryptData($p['nip_enc']);
    echo "<option value='".$p['nip_enc']."'>".$p['nama']." (".$nip_asli.")</option>";
}
?>
</select>

    <label>Periode Penilaian</label>
    <input type="text" name="periode" placeholder="Contoh: 2026 - Semester 1" required>

    <label>Nilai Disiplin</label>
    <input type="number" name="disiplin" required>

    <label>Nilai Kinerja</label>
    <input type="number" name="kinerja" required>

    <label>Nilai Tanggung Jawab</label>
    <input type="number" name="tanggung_jawab" required>

    <button type="submit" class="btn dashboard">Simpan Penilaian</button>

</form>

</div>

</body>
</html>
