<?php
include "config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

header("Location: lihat_mahasiswa.php");
exit;
