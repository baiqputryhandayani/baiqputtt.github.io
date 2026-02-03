<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_keamanan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// KEY & IV global (bisa dipakai semua file)
$key = "1234567890abcdef1234567890abcdef"; // 32 char
$iv  = "1234567890abcdef"; // 16 char

function encryptAES($plaintext, $key, $iv) {
    return base64_encode(
        openssl_encrypt($plaintext, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv)
    );
}

function decryptAES($cipher, $key, $iv) {
    if ($cipher == "" || $cipher == null) return "";
    return openssl_decrypt(base64_decode($cipher), "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
}
