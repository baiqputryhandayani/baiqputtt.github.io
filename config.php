<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_keamanan";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* ================= ENKRIPSI AES-256 ================= */

/* 🔐 KUNCI RAHASIA GLOBAL (JANGAN DIUBAH-UBAH) */
define('SECRET_KEY', 'kuncirahasia123456789'); 
define('CIPHER_METHOD', 'AES-256-CBC');


/* ===== FUNGSI ENKRIPSI ===== */
function encryptData($data) {
    if ($data === null || $data === '') {
        return null;
    }

    $iv_length = openssl_cipher_iv_length(CIPHER_METHOD);
    $iv = openssl_random_pseudo_bytes($iv_length);

    $encrypted = openssl_encrypt($data, CIPHER_METHOD, SECRET_KEY, 0, $iv);

    if ($encrypted === false) {
        die("Gagal mengenkripsi data.");
    }

    // Simpan: hasil_enkripsi::IV
    return base64_encode($encrypted . '::' . $iv);
}


/* ===== FUNGSI DEKRIPSI ===== */
function decryptData($data) {
    if (empty($data)) {
        return '';
    }

    $decoded = base64_decode($data, true);
    if ($decoded === false || !str_contains($decoded, '::')) {
        // Jika bukan data terenkripsi → tampilkan apa adanya
        return $data;
    }

    list($encrypted_data, $iv) = explode('::', $decoded, 2);

    $decrypted = openssl_decrypt($encrypted_data, CIPHER_METHOD, SECRET_KEY, 0, $iv);

    return $decrypted !== false ? $decrypted : $data;
}


/* ===== FUNGSI HASH UNTUK NIP (TIDAK BISA DIBALIK) ===== */
function hashNIP($nip) {
    return hash('sha256', $nip);
}
?>
