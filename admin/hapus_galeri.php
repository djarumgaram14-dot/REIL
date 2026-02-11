<?php
session_start();
include "../config.php";

// Cek login dan role
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get data galeri untuk delete file
$query = "SELECT foto FROM galeri WHERE id_galeri = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$galeri = mysqli_fetch_assoc($result);

if($galeri && $galeri['foto'] && file_exists("../uploads/" . $galeri['foto'])) {
    unlink("../uploads/" . $galeri['foto']);
}

// Delete from database
$delete_query = "DELETE FROM galeri WHERE id_galeri = ?";
$delete_stmt = mysqli_prepare($conn, $delete_query);
mysqli_stmt_bind_param($delete_stmt, "i", $id);
mysqli_stmt_execute($delete_stmt);

// Also delete related likes and comments
$delete_likes = mysqli_prepare($conn, "DELETE FROM like_galeri WHERE id_galeri = ?");
mysqli_stmt_bind_param($delete_likes, "i", $id);
mysqli_stmt_execute($delete_likes);

$delete_comments = mysqli_prepare($conn, "DELETE FROM komentar WHERE id_galeri = ?");
mysqli_stmt_bind_param($delete_comments, "i", $id);
mysqli_stmt_execute($delete_comments);

header("location:galeri.php?deleted=1");
exit;
?>