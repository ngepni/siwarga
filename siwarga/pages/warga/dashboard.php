<?php
session_start();
if ($_SESSION['role'] != 'warga') { header("Location: ../auth/login.php"); }
include '../../config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Warga</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div>
                    <h2>SIWarga</h2>
                    <p class="text-muted">Sistem Informasi Warga</p>
                </div>
            </div>

            <div class="filter-bar" style="margin-bottom: 20px;">
                <button style="padding: 8px 15px; border: 1px solid #ddd; background: white; border-radius: 20px; cursor: pointer; margin-right: 10px;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button style="padding: 8px 15px; border: 1px solid #ddd; background: white; border-radius: 20px; cursor: pointer;">
                    <i class="fas fa-calendar-day"></i> Today
                </button>
            </div>

            <h3>Informasi & Pengumuman Terbaru</h3>
            <div class="card-grid">
                <?php
                // Mengambil data laporan publik atau pengumuman (simulasi)
                $query = "SELECT * FROM laporan ORDER BY id DESC LIMIT 6";
                $result = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:12px; color:#999;"><?php echo $row['tanggal_lapor']; ?></span>
                        <span class="status-badge badge-<?php echo strtolower($row['status']); ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </div>
                    <h3><?php echo $row['judul_laporan']; ?></h3>
                    <p><?php echo substr($row['isi_laporan'], 0, 100) . '...'; ?></p>
                    <?php if($row['foto_bukti']): ?>
                        <img src="../../assets/images/<?php echo $row['foto_bukti']; ?>" style="width:100%; height:150px; object-fit:cover; border-radius:8px; margin-top:10px;">
                    <?php endif; ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>