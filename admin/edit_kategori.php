<?php 
session_start();
include "../config.php";

// Cek login dan role
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

$username = $_SESSION['username'];

// Check if gambar column exists
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM kategori LIKE 'gambar'");
$gambar_column_exists = mysqli_num_rows($check_column) > 0;

// Check if warna column exists
$check_warna = mysqli_query($conn, "SHOW COLUMNS FROM kategori LIKE 'warna'");
$warna_column_exists = mysqli_num_rows($check_warna) > 0;

// Check if deskripsi column exists
$check_deskripsi = mysqli_query($conn, "SHOW COLUMNS FROM kategori LIKE 'deskripsi'");
$deskripsi_column_exists = mysqli_num_rows($check_deskripsi) > 0;

// Get category ID from URL
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location:kategori.php");
    exit;
}

$id = intval($_GET['id']);

// Get category data - INI YANG DIPERBAIKI
$query = "SELECT * FROM kategori WHERE id_kategori = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt); // Ini harus disimpan dulu
$category = mysqli_fetch_assoc($result); // Ini ambil dari $result, bukan $stmt

if(!$category) {
    header("location:kategori.php");
    exit;
}
mysqli_stmt_close($stmt); // Tutup statement setelah digunakan

// Create kategori folder if not exists
$uploadDir = "../uploads/kategori/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ================== HANDLE UPDATE CATEGORY ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, trim($_POST['deskripsi'])) : '';
    $warna = isset($_POST['warna']) ? mysqli_real_escape_string($conn, $_POST['warna']) : '#00d4ff';
    
    // Validation
    $errors = [];
    
    if(empty($nama)) {
        $errors['nama'] = 'Nama kategori wajib diisi';
    } elseif(strlen($nama) > 100) {
        $errors['nama'] = 'Nama maksimal 100 karakter';
    }
    
    if(strlen($deskripsi) > 500) {
        $errors['deskripsi'] = 'Deskripsi maksimal 500 karakter';
    }
    
    // Check if category name already exists (excluding current category)
    $check_query = "SELECT COUNT(*) as count FROM kategori WHERE nama_kategori = ? AND id_kategori != ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "si", $nama, $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    if($row['count'] > 0) {
        $errors['nama'] = 'Nama kategori sudah ada';
    }
    mysqli_stmt_close($stmt);
    
    // Handle file upload (only if gambar column exists)
    $gambar = $category['gambar'] ?? '';
    if($gambar_column_exists && isset($_FILES['gambar']) && $_FILES['gambar']['error'] != 4) {
        $file = $_FILES['gambar'];
        
        // Check upload error
        if($file['error'] != UPLOAD_ERR_OK) {
            $errors['gambar'] = 'Error upload file';
        } else {
            // Validate file type
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if(!in_array($mime, $allowed_types)) {
                $errors['gambar'] = 'Hanya file gambar (JPG, PNG, GIF, WebP) yang diizinkan';
            } elseif($file['size'] > 2 * 1024 * 1024) { // 2MB
                $errors['gambar'] = 'Ukuran file maksimal 2MB';
            } else {
                // Delete old image if exists
                if($gambar && file_exists($uploadDir . $gambar)) {
                    unlink($uploadDir . $gambar);
                }
                
                // Generate safe filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $gambar = uniqid() . '_' . time() . '.' . $ext;
                $target = $uploadDir . $gambar;
                
                if(!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors['gambar'] = 'Gagal mengupload file';
                }
            }
        }
    }
    
    // Update database if no errors
    if(empty($errors)) {
        // Build dynamic query based on available columns
        $updates = ['nama_kategori = ?'];
        $values = [$nama];
        $types = 's';
        
        if($deskripsi_column_exists) {
            $updates[] = 'deskripsi = ?';
            $values[] = $deskripsi;
            $types .= 's';
        }
        
        if($gambar_column_exists) {
            $updates[] = 'gambar = ?';
            $values[] = $gambar;
            $types .= 's';
        }
        
        if($warna_column_exists) {
            $updates[] = 'warna = ?';
            $values[] = $warna;
            $types .= 's';
        }
        
        // Add updated_at if exists
        $check_updated = mysqli_query($conn, "SHOW COLUMNS FROM kategori LIKE 'updated_at'");
        if(mysqli_num_rows($check_updated) > 0) {
            $updates[] = 'updated_at = ?';
            $values[] = date('Y-m-d H:i:s');
            $types .= 's';
        }
        
        // Add category ID to values
        $values[] = $id;
        $types .= 'i';
        
        // Prepare and execute query
        $query = "UPDATE kategori SET " . implode(', ', $updates) . " WHERE id_kategori = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, $types, ...$values);
        
        if(mysqli_stmt_execute($stmt)) {
            $success_message = "✅ Kategori <strong>'$nama'</strong> berhasil diperbarui!";
            // Update category data for display
            $category['nama_kategori'] = $nama;
            $category['deskripsi'] = $deskripsi;
            $category['warna'] = $warna;
            $category['gambar'] = $gambar;
            
            // Redirect after successful update
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'kategori.php';
                }, 1500);
            </script>";
        } else {
            $errors['database'] = 'Gagal memperbarui database: ' . mysqli_error($conn);
            // Delete uploaded file if database error
            if($gambar && $gambar != ($category['gambar'] ?? '') && file_exists($target)) {
                unlink($target);
            }
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== HANDLE DELETE IMAGE ==================
if(isset($_GET['hapus_gambar']) && $gambar_column_exists) {
    if($category['gambar'] && file_exists($uploadDir . $category['gambar'])) {
        unlink($uploadDir . $category['gambar']);
    }
    
    $query = "UPDATE kategori SET gambar = NULL WHERE id_kategori = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    $category['gambar'] = '';
    $success_message = "✅ Ikon kategori berhasil dihapus!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | REIL Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ==================== VARIABLES & RESET ==================== */
        :root {
            --primary: #0a0e17;
            --secondary: #1a1f2e;
            --accent: #00d4ff;
            --accent-dark: #0099cc;
            --accent-light: #66e6ff;
            --text-primary: #ffffff;
            --text-secondary: #a0aec0;
            --text-muted: #718096;
            --card-bg: #151a2d;
            --card-hover: #1e2538;
            --border-color: rgba(0, 212, 255, 0.1);
            --gradient-primary: linear-gradient(135deg, #0a0e17 0%, #1a1f2e 100%);
            --gradient-accent: linear-gradient(90deg, #00d4ff, #0099cc);
            --gradient-card: linear-gradient(145deg, #151a2d, #1e2538);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 25px rgba(0, 0, 0, 0.2);
            --shadow-lg: 0 20px 50px rgba(0, 0, 0, 0.3);
            --shadow-xl: 0 30px 60px rgba(0, 0, 0, 0.4);
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            --border-radius-sm: 8px;
            --border-radius-md: 12px;
            --border-radius-lg: 16px;
            --border-radius-xl: 24px;
            --border-radius-full: 9999px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--gradient-primary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar-REIL {
            width: 280px;
            background: rgba(10, 14, 23, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
            padding: 3px;
            margin-bottom: 1rem;
            transition: var(--transition-normal);
        }

        .admin-avatar:hover {
            transform: scale(1.05);
            border-color: var(--accent-light);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        .admin-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            background: linear-gradient(45deg, #00d4ff, #66e6ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .admin-role {
            color: var(--accent);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.25rem 1rem;
            background: rgba(0, 212, 255, 0.1);
            border-radius: var(--border-radius-full);
            display: inline-block;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        .sidebar-menu {
            flex: 1;
            padding: 2rem 1.5rem;
            overflow-y: auto;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 2px;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.875rem 1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            transform: translateX(5px);
            border-color: rgba(0, 212, 255, 0.2);
        }

        .nav-link.active {
            background: var(--gradient-accent);
            color: var(--primary);
            border-color: transparent;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .logout-btn-sidebar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: #ef4444;
            text-decoration: none;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            margin-top: 2rem;
        }

        .logout-btn-sidebar:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            transform: translateX(5px);
        }

        /* ==================== MAIN CONTENT ==================== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* ==================== TOP NAVBAR ==================== */
        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0 2rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .page-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #00d4ff, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-weight: 300;
        }

        /* ==================== FORM CARD ==================== */
        .form-card-REIL {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
        }

        .section-title i {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-label-REIL {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control-REIL {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control-REIL:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
            outline: none;
        }

        .form-control-REIL::placeholder {
            color: var(--text-muted);
        }

        .form-control-REIL.is-invalid {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .char-counter {
            text-align: right;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* Color Picker */
        .color-picker-REIL {
            width: 50px;
            height: 50px;
            border: none;
            border-radius: var(--border-radius-md);
            cursor: pointer;
            background: transparent;
        }

        .color-picker-REIL::-webkit-color-swatch {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-md);
        }

        .color-picker-REIL::-moz-color-swatch {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-md);
        }

        /* Current Image */
        .current-image-container {
            margin: 1rem 0;
            text-align: center;
        }

        .current-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: var(--border-radius-md);
            border: 2px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .btn-delete-image {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-md);
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-delete-image:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: translateY(-2px);
        }

        /* File Upload */
        .file-upload-container-REIL {
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.02);
            position: relative;
        }

        .file-upload-container-REIL:hover {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.05);
            transform: translateY(-2px);
        }

        .file-upload-icon-REIL {
            font-size: 2rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .file-upload-container-REIL input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            top: 0;
            left: 0;
        }

        #imagePreview {
            max-width: 200px;
            max-height: 150px;
            margin-top: 1rem;
            border-radius: var(--border-radius-md);
            border: 2px solid var(--border-color);
            display: none;
        }

        /* Form Buttons */
        .form-buttons-REIL {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-submit-REIL {
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-submit-REIL:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.3);
        }

        .btn-reset-REIL {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.875rem 2rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-reset-REIL:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--accent);
            border-color: var(--accent);
        }

        .btn-back-REIL {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.875rem 2rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-back-REIL:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--accent);
            border-color: var(--accent);
        }

        /* ==================== STATS BADGE ==================== */
        .stats-badge-REIL {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(0, 212, 255, 0.1);
            border-radius: var(--border-radius-full);
            color: var(--accent);
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        /* ==================== ALERTS ==================== */
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #10b981;
            border-radius: var(--border-radius-md);
            padding: 1rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-success .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar-REIL {
                width: 250px;
            }
            
            .main-content {
                margin-left: 250px;
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar-REIL {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }
            
            .sidebar-header {
                padding: 1rem;
            }
            
            .admin-avatar {
                width: 60px;
                height: 60px;
            }
            
            .sidebar-menu {
                padding: 1rem;
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            
            .nav-item {
                margin-bottom: 0;
            }
            
            .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .top-navbar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .form-buttons-REIL {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 1.5rem;
            }
            
            .current-image {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar REIL -->
    <div class="sidebar-REIL">
        <div class="sidebar-header">
            <img src="../png/logo.gif" alt="Admin Avatar" class="admin-avatar">
            <div class="admin-name"><?= htmlspecialchars($username) ?></div>
            <div class="admin-role">Admin REIL</div>
        </div>
        
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-dashboard"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="galeri.php">
                        <i class="fas fa-images"></i>
                        <span>Koleksi Visual</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tambah_galeri.php">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Karya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="kategori.php">
                        <i class="fas fa-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="users.php">
                        <i class="fas fa-users-cog"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="komentar.php">
                        <i class="fas fa-comment-dots"></i>
                        <span>Diskusi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Portal Publik</span>
                    </a>
                </li>
            </ul>
            
            <a href="../logout.php" class="logout-btn-sidebar">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar Sistem</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-edit me-2"></i>Edit Kategori
                </h1>
                <p class="page-subtitle">Perbarui informasi kategori "<?= htmlspecialchars($category['nama_kategori']) ?>"</p>
            </div>
            
            <span class="stats-badge-REIL">
                <i class="fas fa-tag me-2"></i>
                ID: <?= $id ?>
            </span>
        </div>
        
        <!-- Success/Error Messages -->
        <?php if(isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Edit Category Form -->
        <div class="form-card-REIL">
            <h3 class="section-title">
                <i class="fas fa-edit me-2"></i>Form Edit Kategori
            </h3>
            
            <form method="post" enctype="multipart/form-data" id="editCategoryForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-REIL">Nama Kategori *</label>
                        <input type="text" 
                               name="nama" 
                               class="form-control-REIL <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" 
                               placeholder="Contoh: Roblox Avatar, Game Screenshot, dll."
                               value="<?= htmlspecialchars($category['nama_kategori']) ?>"
                               maxlength="100"
                               required>
                        <?php if(isset($errors['nama'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['nama'] ?></div>
                        <?php endif; ?>
                        <div class="char-counter">
                            <span id="namaCounter"><?= strlen($category['nama_kategori']) ?></span>/100 karakter
                        </div>
                    </div>
                    
                    <?php if($warna_column_exists): ?>
                    <div class="col-md-6 mb-3">
                        <label class="form-label-REIL">Warna Identitas</label>
                        <div class="d-flex align-items-center gap-3">
                            <input type="color" 
                                   name="warna" 
                                   class="color-picker-REIL" 
                                   value="<?= htmlspecialchars($category['warna'] ?? '#00d4ff') ?>"
                                   title="Pilih warna untuk kategori">
                            <div>
                                <small class="text-muted">Warna untuk identitas visual kategori</small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if($deskripsi_column_exists): ?>
                <div class="mb-3">
                    <label class="form-label-REIL">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" 
                              class="form-control-REIL <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>" 
                              rows="3"
                              placeholder="Deskripsi singkat tentang kategori..."
                              maxlength="500"><?= htmlspecialchars($category['deskripsi'] ?? '') ?></textarea>
                    <?php if(isset($errors['deskripsi'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['deskripsi'] ?></div>
                    <?php endif; ?>
                    <div class="char-counter">
                        <span id="deskripsiCounter"><?= strlen($category['deskripsi'] ?? '') ?></span>/500 karakter
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($gambar_column_exists): ?>
                <div class="mb-3">
                    <label class="form-label-REIL">Ikon Visual (Opsional)</label>
                    
                    <?php if(isset($category['gambar']) && !empty($category['gambar']) && file_exists($uploadDir . $category['gambar'])): ?>
                    <div class="current-image-container">
                        <img src="../uploads/kategori/<?= htmlspecialchars($category['gambar']) ?>" 
                             alt="Current Icon" 
                             class="current-image">
                        <br>
                        <a href="edit_kategori.php?id=<?= $id ?>&hapus_gambar=1" 
                           class="btn-delete-image"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus ikon ini?')">
                            <i class="fas fa-trash"></i> Hapus Ikon Saat Ini
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <div class="file-upload-container-REIL" onclick="document.getElementById('fileInput').click()">
                        <div class="file-upload-icon-REIL">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="mb-2">Klik untuk upload ikon baru</div>
                        <small class="text-muted d-block">
                            Format: JPG, PNG, GIF, WebP | Maks: 2MB
                        </small>
                        <input type="file" 
                               name="gambar" 
                               id="fileInput" 
                               accept="image/*">
                        <img id="imagePreview" src="#" alt="Preview">
                        <?php if(isset($errors['gambar'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['gambar'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-buttons-REIL">
                    <button type="submit" name="update" class="btn-submit-REIL">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                    <button type="button" id="resetButton" class="btn-reset-REIL">
                        <i class="fas fa-redo me-2"></i>Reset Form
                    </button>
                    <a href="kategori.php" class="btn-back-REIL">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Character counters
        document.addEventListener('DOMContentLoaded', function() {
            const namaInput = document.querySelector('input[name="nama"]');
            const deskripsiInput = document.querySelector('textarea[name="deskripsi"]');
            const namaCounter = document.getElementById('namaCounter');
            const deskripsiCounter = document.getElementById('deskripsiCounter');
            
            if (namaInput && namaCounter) {
                namaCounter.textContent = namaInput.value.length;
                namaInput.addEventListener('input', function() {
                    namaCounter.textContent = this.value.length;
                });
            }
            
            if (deskripsiInput && deskripsiCounter) {
                deskripsiCounter.textContent = deskripsiInput.value.length;
                deskripsiInput.addEventListener('input', function() {
                    deskripsiCounter.textContent = this.value.length;
                });
            }
            
            // Image preview
            const fileInput = document.getElementById('fileInput');
            const imagePreview = document.getElementById('imagePreview');
            
            if (fileInput && imagePreview) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            imagePreview.style.display = 'block';
                        }
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
            
            // Reset form button
            const resetButton = document.getElementById('resetButton');
            if (resetButton) {
                resetButton.addEventListener('click', function() {
                    // Reset form to original values
                    namaInput.value = '<?= addslashes($category['nama_kategori']) ?>';
                    if (deskripsiInput) {
                        deskripsiInput.value = '<?= addslashes($category['deskripsi'] ?? '') ?>';
                    }
                    
                    const colorPicker = document.querySelector('input[name="warna"]');
                    if (colorPicker) {
                        colorPicker.value = '<?= addslashes($category['warna'] ?? '#00d4ff') ?>';
                    }
                    
                    // Reset character counters
                    if (namaCounter) namaCounter.textContent = '<?= strlen($category['nama_kategori']) ?>';
                    if (deskripsiCounter) deskripsiCounter.textContent = '<?= strlen($category['deskripsi'] ?? '') ?>';
                    
                    // Hide new image preview
                    if (imagePreview) {
                        imagePreview.style.display = 'none';
                        imagePreview.src = '#';
                    }
                    
                    // Clear file input
                    if (fileInput) {
                        fileInput.value = '';
                    }
                    
                    // Remove validation classes
                    const invalidFields = document.querySelectorAll('.is-invalid');
                    invalidFields.forEach(field => {
                        field.classList.remove('is-invalid');
                    });
                    
                    const feedbacks = document.querySelectorAll('.invalid-feedback');
                    feedbacks.forEach(feedback => {
                        feedback.style.display = 'none';
                    });
                    
                    // Show success message
                    showToast('Form telah direset ke nilai awal!', 'info');
                });
            }
        });
        
        // Form validation
        document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
            const namaInput = this.querySelector('input[name="nama"]');
            if (!namaInput.value.trim()) {
                e.preventDefault();
                namaInput.focus();
                namaInput.classList.add('is-invalid');
                return false;
            }
        });
        
        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast-notification ${type}`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} me-2"></i>
                    <span>${message}</span>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            // Style for toast
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'rgba(16, 185, 129, 0.9)' : 'rgba(59, 130, 246, 0.9)'};
                color: white;
                padding: 12px 16px;
                border-radius: var(--border-radius-md);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                z-index: 10000;
                animation: slideIn 0.3s ease;
                max-width: 350px;
                backdrop-filter: blur(10px);
                border: 1px solid ${type === 'success' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(59, 130, 246, 0.3)'};
            `;
            
            document.body.appendChild(toast);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => {
                        if (toast.parentElement) {
                            toast.remove();
                        }
                    }, 300);
                }
            }, 3000);
        }
        
        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
            
            .toast-notification .toast-close {
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                opacity: 0.7;
                transition: opacity 0.2s;
            }
            
            .toast-notification .toast-close:hover {
                opacity: 1;
            }
        `;
        document.head.appendChild(style);
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl + S untuk save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.querySelector('.btn-submit-REIL').click();
            }
            
            // Escape untuk reset
            if (e.key === 'Escape') {
                document.getElementById('resetButton').click();
            }
        });
    </script>
</body>
</html>