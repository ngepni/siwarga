<div class="sidebar">
    <div class="brand">
        <i class="fas fa-user-shield"></i> Admin Panel
    </div>
    <nav>
        <a href="dashboard.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' || basename($_SERVER['PHP_SELF']) == 'kelola_laporan.php') ? 'active' : ''; ?>">
            <i class="fas fa-tasks"></i> Kelola Laporan
        </a>

        <a href="kelola_jadwal.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kelola_jadwal.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-plus"></i> Kelola Jadwal
        </a>
        
        <a href="../auth/logout.php" class="nav-link" style="margin-top: 50px; color: #dc3545;">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </nav>
</div>