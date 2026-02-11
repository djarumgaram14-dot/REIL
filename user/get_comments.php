<?php
include "../config.php";

if (isset($_GET['id'])) {
    $id_galeri = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "SELECT * FROM komentar 
              WHERE id_galeri = '$id_galeri' 
              ORDER BY tanggal DESC";
    
    $result = mysqli_query($conn, $query);
    
    $comments = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $comments[] = array(
            'nama' => htmlspecialchars($row['nama']),
            'komentar' => htmlspecialchars($row['komentar']),
            'tanggal' => date('d/m/Y H:i', strtotime($row['tanggal']))
        );
    }
    
    header('Content-Type: application/json');
    echo json_encode($comments);
}
?>