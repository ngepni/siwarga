<?php
session_start();
include '../../config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Laporan</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <h2>Riwayat Laporan Saya</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Judul Laporan</th>
                            <th>Foto Bukti</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $id = $_SESSION['id'];
                        $query = "SELECT * FROM laporan WHERE user_id = '$id' ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?php echo $row['tanggal_lapor']; ?></td>
                            <td><strong><?php echo $row['judul_laporan']; ?></strong></td>
                            <td>
                                <?php if($row['foto_bukti']) { ?>
                                <a href="../../assets/images/<?php echo $row['foto_bukti']; ?>" target="_blank" style="color:blue; text-decoration:underline;">Lihat Foto</a>
                                <?php } else { echo "-"; } ?>
                            </td>
                            <td>
                                <span class="status-badge badge-<?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>