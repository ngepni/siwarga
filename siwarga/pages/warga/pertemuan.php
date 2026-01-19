<?php
session_start();
if ($_SESSION['role'] != 'warga') { header("Location: ../auth/login.php"); }
include '../../config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Pertemuan</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <h2>Jadwal Pertemuan</h2>
            
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Ajukan Jadwal Pertemuan</h3>
                <form action="" method="POST"> <div class="form-group">
                        <label>Nama Pertemuan / Keperluan</label>
                        <input type="text" class="form-control" placeholder="Misal: Diskusi Keamanan RT 01">
                    </div>
                    <div class="form-group">
                        <label>Waktu & Tanggal</label>
                        <input type="datetime-local" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Peserta (Warga/RT/RW)</label>
                        <input type="text" class="form-control" placeholder="Siapa saja yang diundang?">
                    </div>
                    <button type="submit" class="btn-primary" onclick="alert('Fitur Simulasi: Pengajuan terkirim!')">
                        Kirim Pengajuan
                    </button>
                </form>
            </div>

            <h3 style="margin-top:30px;">Pertemuan Akan Datang</h3>
            <div class="card-grid">
                <div class="card">
                    <div class="page-header" style="margin-bottom:10px;">
                        <span class="status-badge badge-diproses">Rapat Bulanan</span>
                        <i class="fas fa-ellipsis-h"></i>
                    </div>
                    <h4>Evaluasi Kinerja Satpam</h4>
                    <p class="text-muted"><i class="far fa-clock"></i> 20 Jan 2026, 19:00</p>
                    <div style="margin-top:15px; display:flex; align-items:center;">
                        <img src="https://ui-avatars.com/api/?name=Pak+RT" class="avatar-small">
                        <span style="font-size:12px; margin-left:10px;">Pak RT (Host)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>