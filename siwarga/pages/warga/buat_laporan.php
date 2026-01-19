<?php
session_start();
if ($_SESSION['role'] != 'warga') { header("Location: ../auth/login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Laporan</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <h2>Buat Laporan Baru</h2>
            <div class="card" style="max-width: 800px;">
                <form action="../../process/kirim_laporan.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Laporan</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Lampu jalan mati" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Deskripsi Permasalahan</label>
                        <textarea name="isi" class="form-control" rows="5" placeholder="Jelaskan detail permasalahan..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Bukti Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn-primary" style="width: auto; padding: 12px 30px;">
                        <i class="fas fa-paper-plane"></i> Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>