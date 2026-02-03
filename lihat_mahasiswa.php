<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config.php"; // koneksi + fungsi decrypt

$result = mysqli_query($conn, "SELECT * FROM mahasiswa");

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Data Pegawai</h2>

<a href="tambah_mahasiswa.php" class="btn add">+ Tambah Pegawai</a>
<a href="dashboard.php" class="btn dashboard">Dashboard</a>
<a href="penilaian/data_penilaian.php" class="btn penilaian">Data Penilaian</a>
<a href="export_csv.php" class="btn csv">Export CSV</a>
<a href="logout.php" class="btn logout">Logout</a>

<br><br>

<!-- 🔽 WRAPPER SUPAYA TABEL RAPI DAN TIDAK MERUSAK LAYOUT -->
<div class="table-wrapper">
<table>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>NIP</th>
    <th>Alamat (Dekripsi)</th>
    <th>No HP (Dekripsi)</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= decryptData($row['nip_enc']) ?></td>
<td><?= decryptData($row['alamat_enkripsi']) ?></td>
<td><?= decryptData($row['nohp_enkripsi']) ?></td>


    <td class="aksi">
        <a href="detail_mahasiswa.php?id=<?= $row['id'] ?>" class="btn detail">Detail</a>
        <a href="edit_mahasiswa.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
        <a href="hapus_mahasiswa.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
</div> <!-- END TABLE WRAPPER -->

</div>

</body>
</html>
