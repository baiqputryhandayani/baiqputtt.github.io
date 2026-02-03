<?php
// Save as: crypto.php


function encryptData($plaintext, $key) {
// generate IV 16 bytes
$iv = openssl_random_pseudo_bytes(16);
$ciphertext_raw = openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
// store iv + ciphertext and base64-encode the result
return base64_encode($iv . $ciphertext_raw);
}


function decryptData($ciphertext_base64, $key) {
if (empty($ciphertext_base64)) return '';
$ciphertext = base64_decode($ciphertext_base64);
$iv = substr($ciphertext, 0, 16);
$cipher_raw = substr($ciphertext, 16);
return openssl_decrypt($cipher_raw, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
}
?>