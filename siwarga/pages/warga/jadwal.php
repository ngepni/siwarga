<?php
session_start();
if ($_SESSION['role'] != 'warga') { header("Location: ../auth/login.php"); }
include '../../config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Acara</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <h2>Jadwal Acara di Lingkungan</h2>
            
            <div class="card-grid">
                <div class="card">
                    <div style="background:#e3f2fd; color:#0d6efd; padding:5px 10px; border-radius:5px; display:inline-block; margin-bottom:10px; font-size:12px; font-weight:bold;">
                        Minggu Depan
                    </div>
                    <h3>Kerja Bakti Lingkungan</h3>
                    <p><i class="fas fa-clock"></i> Minggu, 25 Jan 2026 - 08:00 WIB</p>
                    <p><i class="fas fa-map-marker-alt"></i> Lapangan Utama</p>
                    <p style="margin-top:10px;">Diharapkan seluruh warga membawa peralatan kebersihan masing-masing.</p>
                </div>

                <div class="card">
                    <div style="background:#e3f2fd; color:#0d6efd; padding:5px 10px; border-radius:5px; display:inline-block; margin-bottom:10px; font-size:12px; font-weight:bold;">
                        Bulan Ini
                    </div>
                    <h3>Rapat Rutin RT 05</h3>
                    <p><i class="fas fa-clock"></i> Sabtu, 31 Jan 2026 - 19:30 WIB</p>
                    <p><i class="fas fa-map-marker-alt"></i> Balai Warga</p>
                    <p style="margin-top:10px;">Membahas keamanan lingkungan dan iuran bulanan.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>