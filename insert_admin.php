<?php
include "config.php"; // koneksi database

$username = "admin";
$password_plain = "admin123";
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES ('$username','$password_hash')";

if (mysqli_query($conn, $sql)) {
    echo "User admin berhasil dibuat!";
} else {
    echo "Error: " . mysqli_error($conn);
}
