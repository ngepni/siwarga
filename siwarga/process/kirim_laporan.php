<?php
session_start();
include '../config/database.php';

$user_id = $_SESSION['id'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];
$tanggal = date('Y-m-d');

// Upload Foto
$foto = $_FILES['foto']['name'];
$target_dir = "../assets/images/";
// Pastikan folder assets/images sudah dibuat
$target_file = $target_dir . basename($foto);

if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
    $query = "INSERT INTO laporan (user_id, judul_laporan, isi_laporan, foto_bukti, tanggal_lapor, status) 
              VALUES ('$user_id', '$judul', '$isi', '$foto', '$tanggal', 'menunggu')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Laporan Terkirim!'); window.location.href='../pages/warga/riwayat.php';</script>";
    } else {
        echo "Error DB: " . mysqli_error($conn);
    }
} else {
    echo "Gagal upload gambar.";
}
?>