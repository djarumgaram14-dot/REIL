<?php
session_start();
include "../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim'])) {
    $id_galeri = mysqli_real_escape_string($conn, $_POST['id_galeri']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    if (!empty($id_galeri) && !empty($nama) && !empty($komentar)) {
        $query = "INSERT INTO komentar (id_galeri, nama, komentar, tanggal) 
                  VALUES ('$id_galeri', '$nama', '$komentar', NOW())";
        
        if (mysqli_query($conn, $query)) {
            // Redirect kembali ke halaman sebelumnya
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Semua field harus diisi!";
    }
} else {
    echo "Akses tidak valid!";
}
?>