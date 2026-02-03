<?php
include "../config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM penilaian WHERE id_penilaian='$id'");

header("Location: data_penilaian.php");
exit;
