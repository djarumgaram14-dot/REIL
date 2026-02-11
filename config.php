<?php
// Informasi database
$host     = "localhost";
$user     = "root";
$pass     = "";
$db       = "db_galeri";

// Koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("❌ Koneksi database gagal: " . mysqli_connect_error());
}

// Set karakter agar mendukung emoji & huruf internasional
mysqli_set_charset($conn, "utf8mb4");

// ===== FUNGSI UNTUK KOMENTAR SAJA =====
// Like dipindah ke file terpisah (like_action.php)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Hanya handle komentar, tidak handle like
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'kirim') === 0) {
            $id_galeri = substr($key, 5); // Ambil ID dari nama tombol (kirim1, kirim2, dst)
            $nama = mysqli_real_escape_string($conn, $_POST['nama']);
            $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
            
            // Insert komentar
            mysqli_query($conn, 
                "INSERT INTO komentar (id_galeri, nama, komentar) 
                 VALUES ('$id_galeri', '$nama', '$komentar')"
            );
            
            // Refresh halaman
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        }
    }
}
?>