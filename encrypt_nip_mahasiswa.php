<?php
include "../config.php";

$data = mysqli_query($conn, "SELECT id, nip FROM mahasiswa");

while ($d = mysqli_fetch_assoc($data)) {

    $nip_asli = $d['nip'];

    $nip_encrypted = encryptData($nip_asli);
    $nip_hashed    = hashNIP($nip_asli);

    mysqli_query($conn, "UPDATE mahasiswa 
                         SET nip_enc='$nip_encrypted', nip_hash='$nip_hashed' 
                         WHERE id=".$d['id']);
}

echo "Semua NIP mahasiswa berhasil dienkripsi!";
?>
