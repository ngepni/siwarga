<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: ../auth/login.php"); exit;
}
include '../../config/database.php';

// PROSES TAMBAH ACARA
if (isset($_POST['tambah_acara'])) {
    $nama = $_POST['nama_acara'];
    $deskripsi = $_POST['deskripsi'];
    $tempat = $_POST['tempat'];
    $tanggal = $_POST['tanggal'];
    
    // Asumsi tabel jadwal_acara sudah dibuat di Tahap 1
    $query = "INSERT INTO jadwal_acara (nama_acara, deskripsi, tempat, tanggal) VALUES ('$nama', '$deskripsi', '$tempat', '$tanggal')";
    mysqli_query($conn, $query);
    echo "<script>alert('Acara berhasil ditambahkan!'); window.location.href='kelola_jadwal.php';</script>";
}

// PROSES HAPUS ACARA
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM jadwal_acara WHERE id='$id'");
    echo "<script>window.location.href='kelola_jadwal.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Jadwal - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <div class="main-content">
            <h2>Kelola Jadwal Acara</h2>
            
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Tambah Acara Baru</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Acara</label>
                        <input type="text" name="nama_acara" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Waktu Pelaksanaan</label>
                        <input type="datetime-local" name="tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="tempat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div>
                    <button type="submit" name="tambah_acara" class="btn-primary">Publikasikan Acara</button>
                </form>
            </div>

            <div class="card">
                <h3>Daftar Acara Aktif</h3>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Acara</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM jadwal_acara ORDER BY tanggal DESC");
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>".date('d M Y, H:i', strtotime($row['tanggal']))."</td>";
                            echo "<td><b>".$row['nama_acara']."</b><br><small>".$row['deskripsi']."</small></td>";
                            echo "<td>".$row['tempat']."</td>";
                            echo "<td><a href='kelola_jadwal.php?hapus=".$row['id']."' onclick='return confirm(\"Hapus acara ini?\")' style='color:red;'>Hapus</a></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>