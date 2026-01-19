<?php
// --- TAHAP 1: Konfigurasi Error & Debugging ---
// Nyalakan laporan error agar jika ada masalah, browser menampilkan pesannya (bukan layar putih)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- TAHAP 2: Menghubungkan ke Database ---
// Kita tentukan jalur ke file config
$path_to_db = '../config/database.php';

// Cek apakah file benar-benar ada di jalur tersebut
if (file_exists($path_to_db)) {
    require_once $path_to_db; // Gunakan require_once agar jika gagal, kode langsung berhenti
} else {
    // Jika file tidak ketemu, tampilkan lokasi folder saat ini untuk debugging
    die("<b>Error Fatal:</b> File database tidak ditemukan.<br>Sistem mencari di: " . realpath($path_to_db) . "<br>Posisi file ini ada di: " . getcwd());
}

// Cek apakah variabel $conn dari database.php berhasil dimuat
if (!isset($conn)) {
    die("<b>Error Fatal:</b> File database.php ditemukan, tapi variabel <code>\$conn</code> tidak ada. Pastikan isi file config/database.php sudah benar.");
}

// --- TAHAP 3: Memproses Data Form ---
// Pastikan skrip ini diakses lewat metode POST (dari tombol submit form)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dan bersihkan dari karakter berbahaya (SQL Injection prevention dasar)
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Password mentah
    $role = 'warga'; // Default role untuk pendaftar baru

    // --- TAHAP 4: Validasi Email Ganda ---
    // Cek dulu apakah email sudah pernah terdaftar
    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        // Jika email sudah ada, tolak registrasi
        echo "<script>
                alert('Email sudah terdaftar! Silakan gunakan email lain atau Login.');
                window.location.href='../pages/auth/register.php';
              </script>";
        exit; // Hentikan proses
    }

    // --- TAHAP 5: Simpan ke Database ---
    // Query INSERT data baru
    $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";

    if (mysqli_query($conn, $query)) {
        // JIKA SUKSES
        echo "<script>
                alert('Registrasi Berhasil! Silakan Login.');
                window.location.href='../pages/auth/login.php';
              </script>";
    } else {
        // JIKA GAGAL (Error Query)
        echo "Error saat menyimpan data: " . mysqli_error($conn);
    }

} else {
    // Jika file dibuka langsung tanpa lewat form
    echo "Akses dilarang. Silakan lewat form registrasi.";
}
?>