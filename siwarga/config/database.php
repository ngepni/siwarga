<?php
$host = "localhost";
$user = "root";
$pass = "";         // Password kosong untuk XAMPP default
$db   = "db_siwarga"; // Pastikan nama DB ini sama persis dengan di phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>