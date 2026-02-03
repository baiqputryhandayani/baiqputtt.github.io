<?php
include "../config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penilaian Pegawai</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Data Penilaian Pegawai</h2>

<a href="tambah_penilaian.php" class="btn add">+ Tambah Penilaian</a>
<br><br>

<!-- ✅ WRAPPER BENAR -->
<div class="table-wrapper">
<table>
<tr>
    <th>No</th>
    <th>Nama Pegawai</th>
    <th>NIP</th>
    <th>Periode</th>
    <th>Disiplin</th>
    <th>Kinerja</th>
    <th>Tanggung Jawab</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

$query = "SELECT m.nama, m.nip_enc, n.* 
          FROM penilaian n
          JOIN mahasiswa m ON n.nip = m.nip_enc
          ORDER BY n.id_penilaian DESC";


$data = mysqli_query($conn, $query);

if (!$data) {
    die("Query Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($data) > 0) {
    while($d = mysqli_fetch_assoc($data)){
        echo "<tr>
            <td>".$no++."</td>
            <td>".$d['nama']."</td>
            <td>".decryptData($d['nip_enc'])."</td>
            <td>".$d['periode']."</td>
            <td>".decryptData($d['disiplin'])."</td>
            <td>".decryptData($d['kinerja'])."</td>
            <td>".decryptData($d['tanggung_jawab'])."</td>
            <td class='aksi'>
                <a href='detail_penilaian.php?id=".$d['id_penilaian']."' class='btn detail'>Detail</a>
                <a href='edit_penilaian.php?id=".$d['id_penilaian']."' class='btn edit'>Edit</a>
                <a href='hapus_penilaian.php?id=".$d['id_penilaian']."' 
                   class='btn delete' 
                   onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='8'>Belum ada data penilaian</td></tr>";
}
?>

</table>
</div> <!-- END table-wrapper -->

<br>
<a href="../lihat_mahasiswa.php" class="btn dashboard">← Kembali</a>
</div>

</body>
</html>
