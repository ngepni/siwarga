<div class="sidebar">
    <div class="brand">
        <i class="fas fa-building"></i> SIWarga
    </div>
    <nav>
        <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Home
        </a>

        <a href="buat_laporan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'buat_laporan.php' ? 'active' : ''; ?>">
            <i class="fas fa-edit"></i> Laporan Warga
        </a>

        <a href="jadwal.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'jadwal.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i> Jadwal Acara
        </a>

        <a href="pertemuan.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pertemuan.php' ? 'active' : ''; ?>">
            <i class="fas fa-handshake"></i> Jadwal Pertemuan
        </a>

        <a href="riwayat.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : ''; ?>">
            <i class="fas fa-history"></i> Riwayat Laporan
        </a>
        
        <a href="../auth/logout.php" class="nav-link" style="margin-top: 50px; color: #dc3545;">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </nav>
</div>