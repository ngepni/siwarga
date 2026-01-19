<?php
session_start();
// Cek sesi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header("Location: ../auth/login.php"); 
    exit;
}
include '../../config/database.php';

// Ambil ID dari URL
$id_laporan = $_GET['id'];
$query = "SELECT laporan.*, users.nama 
          FROM laporan 
          JOIN users ON laporan.user_id = users.id 
          WHERE laporan.id = '$id_laporan'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses Laporan - SIWarga</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div>
                    <h2>Detail & Proses Laporan</h2>
                    <p class="text-muted">Tindak lanjuti laporan dari warga</p>
                </div>
                <a href="dashboard.php" style="background:#ddd; padding:8px 15px; border-radius:5px; font-size:14px;">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card-grid" style="grid-template-columns: 1fr;"> <div class="card">
                    <div style="border-bottom:1px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                        <h3>Informasi Pelapor</h3>
                        <p><i class="fas fa-user"></i> <b>Nama:</b> <?php echo $data['nama']; ?></p>
                        <p><i class="fas fa-calendar"></i> <b>Tanggal:</b> <?php echo $data['tanggal_lapor']; ?></p>
                        <p><i class="fas fa-info-circle"></i> <b>Status Saat Ini:</b> 
                            <span class="status-badge badge-<?php echo strtolower($data['status']); ?>">
                                <?php echo ucfirst($data['status']); ?>
                            </span>
                        </p>
                    </div>

                    <h3>Isi Laporan</h3>
                    <h4 style="margin-top:0; color:#0d6efd;"><?php echo $data['judul_laporan']; ?></h4>
                    <p style="background:#f9f9f9; padding:15px; border-radius:8px; line-height:1.6;">
                        <?php echo nl2br($data['isi_laporan']); ?>
                    </p>

                    <?php if (!empty($data['foto_bukti'])): ?>
                    <div style="margin-top:20px;">
                        <p><b>Bukti Foto:</b></p>
                        <img src="../../assets/images/<?php echo $data['foto_bukti']; ?>" 
                             style="max-width: 100%; height: auto; border-radius: 8px; border: 1px solid #ddd; max-height: 400px;">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card" style="background-color: #f8faff; border: 1px solid #cce5ff;">
                    <h3 style="color:#004085;"><i class="fas fa-edit"></i> Form Tindak Lanjut Admin</h3>
                    
                    <form action="../../process/update_laporan.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        
                        <div class="form-group">
                            <label><b>Update Status Laporan:</b></label>
                            <select name="status" class="form-control" style="font-weight:bold;">
                                <option value="menunggu" <?php if($data['status']=='menunggu') echo 'selected'; ?>>⏳ Menunggu</option>
                                <option value="diproses" <?php if($data['status']=='diproses') echo 'selected'; ?>>⚙️ Diproses</option>
                                <option value="selesai" <?php if($data['status']=='selesai') echo 'selected'; ?>>✅ Selesai</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label><b>Berikan Tanggapan / Balasan:</b></label>
                            <textarea name="balasan" class="form-control" rows="4" placeholder="Tulis pesan untuk warga pelapor (Misal: Laporan sudah kami terima dan petugas sedang menuju lokasi...)"></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width: auto; padding: 12px 25px;">
                            <i class="fas fa-save"></i> Simpan Perubahan & Kirim Balasan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</body>
</html>