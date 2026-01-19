<?php
include '../config/database.php';
$id = $_POST['id'];
$status = $_POST['status'];
$balasan = $_POST['balasan']; // Ambil data balasan

// Update status
$query_status = "UPDATE laporan SET status = '$status' WHERE id = '$id'";
mysqli_query($conn, $query_status);

// Simpan balasan jika ada isinya
if(!empty($balasan)) {
    // Asumsi session admin id = 1 atau ambil dari session
    $admin_id = 1; 
    $query_balas = "INSERT INTO balasan_laporan (laporan_id, admin_id, isi_balasan) VALUES ('$id', '$admin_id', '$balasan')";
    mysqli_query($conn, $query_balas);
}

echo "<script>alert('Laporan berhasil diproses!'); window.location.href='../pages/admin/dashboard.php';</script>";
?>