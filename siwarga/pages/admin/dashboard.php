<?php
session_start();
// Cek apakah yang login adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: ../auth/login.php"); 
    exit;
}
include '../../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SIWarga</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include __DIR__ . '/sidebar.php'; ?>

        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h2>Dashboard Admin</h2>
                    <p class="text-muted">Kelola laporan masuk dari warga</p>
                </div>
                <div class="user-profile" style="display:flex; align-items:center; gap:10px;">
                    <span>Halo, <b>Admin</b></span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" style="border-radius: 50%; width: 40px;">
                </div>
            </div>

            <div class="card">
                <h3>Daftar Laporan Masuk</h3>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Pelapor</th>
                                <th>Judul Laporan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Join table users untuk dapat nama pelapor
                            $query = "SELECT laporan.*, users.nama 
                                      FROM laporan 
                                      JOIN users ON laporan.user_id = users.id 
                                      ORDER BY id DESC";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)){
                            ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['nama']); ?>&background=random" style="width:30px; border-radius:50%;">
                                        <?php echo $row['nama']; ?>
                                    </div>
                                </td>
                                <td><?php echo $row['judul_laporan']; ?></td>
                                <td><?php echo $row['tanggal_lapor']; ?></td>
                                <td>
                                    <span class="status-badge badge-<?php echo strtolower($row['status']); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="kelola_laporan.php?id=<?php echo $row['id']; ?>" class="btn-primary" style="padding: 5px 15px; font-size: 12px; text-decoration: none;">
                                        <i class="fas fa-edit"></i> Proses
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center;'>Belum ada laporan masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</body>
</html>