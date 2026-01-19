<?php
session_start();
include '../config/database.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Cek user di database
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
    // Verifikasi Password (gunakan password_verify jika hash)
    if ($password == $user['password']) { 
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];

        // Redirect sesuai Role
        if ($user['role'] == 'admin') {
            header("Location: ../pages/admin/dashboard.php");
        } else {
            header("Location: ../pages/warga/dashboard.php");
        }
    } else {
        echo "<script>alert('Password salah!'); window.location.href='../pages/auth/login.php';</script>";
    }
} else {
    echo "<script>alert('Email tidak ditemukan!'); window.location.href='../pages/auth/login.php';</script>";
}
?>