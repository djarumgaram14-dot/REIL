<?php 
session_start();
include "../config.php";

// Cek login dan role
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Foto - REIL Admin Panel</title>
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
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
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

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 212, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 212, 255, 0.03) 0%, transparent 50%);
            z-index: -1;
        }

        /* ==================== TYPOGRAPHY ==================== */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }

        h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #00d4ff, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        .sidebar-footer {
            padding: 1.5rem;
            text-align: center;
            border-top: 1px solid var(--border-color);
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

        .top-navbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-btn {
            position: relative;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .notification-btn:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            font-size: 0.75rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--card-bg);
        }

        .logout-btn-top {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: transparent;
            color: #ef4444;
            border: 2px solid #ef4444;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn-top:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        /* ==================== FORM CONTAINER ==================== */
        .form-container {
            background: var(--gradient-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 2.5rem;
            box-shadow: var(--shadow-xl);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary);
        }

        .form-title {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-subtitle {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* ==================== FORM STYLES ==================== */
        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: 0.75rem;
            display: block;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
            color: var(--text-primary);
            outline: none;
        }

        .form-control::placeholder, .form-select::placeholder {
            color: var(--text-muted);
        }

        .form-text {
            color: var(--text-muted);
            font-size: 0.75rem;
            margin-top: 0.5rem;
        }

        .char-counter {
            text-align: right;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        /* ==================== FILE UPLOAD ==================== */
        .file-upload-container {
            background: rgba(255, 255, 255, 0.05);
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 3rem 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .file-upload-container:hover {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.05);
            transform: translateY(-2px);
        }

        .file-upload-icon {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .file-upload-text {
            font-size: 1.125rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .file-upload-info {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        #fileInput {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        #fileName {
            margin-top: 1rem;
            color: var(--accent);
            font-weight: 500;
        }

        #imagePreview {
            display: none;
            max-width: 300px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: var(--border-radius-md);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
        }

        /* ==================== LOADING ==================== */
        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
            margin: 2rem 0;
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius-lg);
            border: 1px solid var(--border-color);
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--border-color);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading p {
            color: var(--text-secondary);
            margin-bottom: 0;
        }

        /* ==================== FORM BUTTONS ==================== */
        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
        }

        .btn-submit {
            flex: 1;
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.4);
        }

        .btn-reset {
            flex: 0 0 auto;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 1rem 2rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-reset:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        /* ==================== ALERTS ==================== */
        .alert {
            border: 1px solid transparent;
            border-radius: var(--border-radius-md);
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.3);
            color: #10b981;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .btn-close {
            filter: invert(1);
        }

        /* ==================== INVALID FEEDBACK ==================== */
        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: #ef4444 !important;
        }

        /* ==================== BACK BUTTON ==================== */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: var(--border-radius-md);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 212, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.2);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar-REIL {
                width: 250px;
            }
            
            .main-content {
                margin-left: 250px;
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
                max-height: 300px;
                overflow-y: auto;
            }
            
            .nav-item {
                margin-bottom: 0;
            }
            
            .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }
            
            .logout-btn-sidebar {
                margin-top: 1rem;
                padding: 0.5rem 0.75rem;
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
            
            .top-navbar-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .form-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .admin-avatar {
                width: 50px;
                height: 50px;
            }
            
            h1 {
                font-size: 1.75rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
            
            .file-upload-container {
                padding: 2rem 1rem;
            }
            
            .btn-submit, .btn-reset {
                padding: 0.875rem 1rem;
                font-size: 0.875rem;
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
                    <a class="nav-link active" href="tambah_galeri.php">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Karya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kategori.php">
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
        
        <div class="sidebar-footer">
            <small class="text-muted">REIL ADMIN v2.0</small>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Foto Baru
                </h1>
                <p class="page-subtitle">Tambahkan karya visual baru ke galeri REIL</p>
            </div>
            
            <div class="top-navbar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">2</span>
                </button>
                <div class="user-info">
                    <span class="text-muted me-2">Hi, <?= htmlspecialchars($username) ?></span>
                    <a href="galeri.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Galeri
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h2 class="form-title">Upload Foto Baru</h2>
                <p class="form-subtitle">Isi form berikut untuk menambahkan foto ke galeri</p>
            </div>
            
            <?php
            // Proses form submission
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                $judul = mysqli_real_escape_string($conn, $_POST['judul']);
                $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
                $kategori = intval($_POST['kategori']);
                $tags = mysqli_real_escape_string($conn, $_POST['tags']);
                
                // Validasi
                $errors = [];
                
                if(empty($judul)) {
                    $errors['judul'] = 'Judul wajib diisi';
                } elseif(strlen($judul) > 200) {
                    $errors['judul'] = 'Judul maksimal 200 karakter';
                }
                
                if(strlen($deskripsi) > 1000) {
                    $errors['deskripsi'] = 'Deskripsi maksimal 1000 karakter';
                }
                
                if($kategori <= 0) {
                    $errors['kategori'] = 'Pilih kategori';
                }
                
                // Cek file upload
                if(!isset($_FILES['foto']) || $_FILES['foto']['error'] == 4) {
                    $errors['foto'] = 'File foto wajib diupload';
                } else {
                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    $file_type = $_FILES['foto']['type'];
                    $file_size = $_FILES['foto']['size'];
                    
                    if(!in_array($file_type, $allowed_types)) {
                        $errors['foto'] = 'Hanya file gambar (JPG, PNG, GIF, WebP) yang diizinkan';
                    } elseif($file_size > 5 * 1024 * 1024) { // 5MB
                        $errors['foto'] = 'Ukuran file maksimal 5MB';
                    }
                }
                
                // Jika tidak ada error, proses upload
                if(empty($errors)) {
                    $namaFile = uniqid() . '-' . str_replace(' ', '-', basename($_FILES['foto']['name']));
                    $target_path = "../uploads/" . $namaFile;
                    
                    if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)) {
                        // Insert ke database
                        $query = "INSERT INTO galeri (judul, deskripsi, id_kategori, foto, tags, created_at) 
                                VALUES (?, ?, ?, ?, ?, NOW())";
                        
                        $stmt = mysqli_prepare($conn, $query);
                        mysqli_stmt_bind_param($stmt, "ssiss", $judul, $deskripsi, $kategori, $namaFile, $tags);
                        
                        if(mysqli_stmt_execute($stmt)) {
                            $success = true;
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Berhasil!</strong> Foto berhasil ditambahkan ke galeri.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>';
                        } else {
                            $errors['database'] = 'Gagal menyimpan data ke database';
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        $errors['upload'] = 'Gagal mengupload file';
                    }
                }
                
                // Tampilkan error jika ada
                if(!empty($errors) && !isset($success)) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Error!</strong> ' . implode('<br>', $errors) . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>';
                }
            }
            ?>
            
            <form method="post" enctype="multipart/form-data" id="uploadForm">
                <!-- Judul -->
                <div class="mb-4">
                    <label class="form-label">Judul Foto *</label>
                    <input type="text" 
                        name="judul" 
                        class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>" 
                        placeholder="Contoh: Karya Visual Futuristik 2024"
                        value="<?= isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : '' ?>"
                        maxlength="200"
                        required>
                    <?php if(isset($errors['judul'])): ?>
                        <div class="invalid-feedback"><?= $errors['judul'] ?></div>
                    <?php endif; ?>
                    <div class="char-counter">
                        <span id="judulCounter">0</span>/200 karakter
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="form-label">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" 
                            class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>" 
                            rows="4"
                            placeholder="Tambahkan deskripsi tentang foto ini..."
                            maxlength="1000"><?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '' ?></textarea>
                    <?php if(isset($errors['deskripsi'])): ?>
                        <div class="invalid-feedback"><?= $errors['deskripsi'] ?></div>
                    <?php endif; ?>
                    <div class="char-counter">
                        <span id="deskripsiCounter">0</span>/1000 karakter
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="mb-4">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori" 
                            class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>" 
                            required>
                        <option value="">Pilih Kategori</option>
                        <?php
                        $kat = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                        while($k = mysqli_fetch_assoc($kat)):
                            $selected = (isset($_POST['kategori']) && $_POST['kategori'] == $k['id_kategori']) ? 'selected' : '';
                        ?>
                        <option value="<?= $k['id_kategori'] ?>" <?= $selected ?>>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if(isset($errors['kategori'])): ?>
                        <div class="invalid-feedback"><?= $errors['kategori'] ?></div>
                    <?php endif; ?>
                </div>
                
                <!-- Tags -->
                <div class="mb-4">
                    <label class="form-label">Tags (Opsional)</label>
                    <input type="text" 
                        name="tags" 
                        class="form-control" 
                        placeholder="Contoh: digital art, 3d, futuristic, cyberpunk"
                        value="<?= isset($_POST['tags']) ? htmlspecialchars($_POST['tags']) : '' ?>">
                    <div class="form-text">Pisahkan dengan koma untuk multiple tags</div>
                </div>
                
                <!-- File Upload -->
                <div class="mb-4">
                    <label class="form-label">Upload Foto *</label>
                    <div class="file-upload-container" onclick="document.getElementById('fileInput').click()">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">Klik untuk upload foto</div>
                        <div class="file-upload-info">
                            Format: JPG, PNG, GIF, WebP | Maks: 5MB
                        </div>
                        <input type="file" 
                            name="foto" 
                            id="fileInput" 
                            accept="image/*"
                            required>
                        <div id="fileName"></div>
                    </div>
                    <img id="imagePreview" src="#" alt="Preview">
                    <?php if(isset($errors['foto'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['foto'] ?></div>
                    <?php endif; ?>
                </div>
                
                <!-- Loading -->
                <div class="loading" id="loading">
                    <div class="loading-spinner"></div>
                    <p>Mengupload foto...</p>
                </div>
                
                <!-- Buttons -->
                <div class="form-buttons">
                    <button type="submit" name="simpan" class="btn-submit">
                        <i class="fas fa-save me-2"></i>Simpan Foto
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-redo me-2"></i>Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Character counter
        const judulInput = document.querySelector('input[name="judul"]');
        const deskripsiInput = document.querySelector('textarea[name="deskripsi"]');
        const judulCounter = document.getElementById('judulCounter');
        const deskripsiCounter = document.getElementById('deskripsiCounter');

        judulInput.addEventListener('input', function() {
            judulCounter.textContent = this.value.length;
        });

        deskripsiInput.addEventListener('input', function() {
            deskripsiCounter.textContent = this.value.length;
        });

        // Set initial counts
        judulCounter.textContent = judulInput.value.length;
        deskripsiCounter.textContent = deskripsiInput.value.length;

        // File upload preview
        const fileInput = document.getElementById('fileInput');
        const fileName = document.getElementById('fileName');
        const imagePreview = document.getElementById('imagePreview');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                fileName.textContent = `File dipilih: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                
                // Show image preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Form submission loading
        const uploadForm = document.getElementById('uploadForm');
        const loading = document.getElementById('loading');

        uploadForm.addEventListener('submit', function() {
            loading.style.display = 'block';
        });

        // Form reset
        document.querySelector('.btn-reset').addEventListener('click', function() {
            fileName.textContent = '';
            imagePreview.style.display = 'none';
            loading.style.display = 'none';
            judulCounter.textContent = '0';
            deskripsiCounter.textContent = '0';
        });

        // Notification bell animation
        document.querySelector('.notification-btn').addEventListener('click', function() {
            this.style.transform = 'scale(1.1)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
            
            // Update badge count (simulated)
            const badge = this.querySelector('.notification-badge');
            if(badge.textContent > 0) {
                badge.textContent = '0';
                badge.style.backgroundColor = '#10b981';
            }
        });

        // Hover effects for sidebar
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('mouseenter', function() {
                const icon = this.querySelector('i');
                icon.style.transform = 'scale(1.2)';
            });
            
            link.addEventListener('mouseleave', function() {
                const icon = this.querySelector('i');
                icon.style.transform = 'scale(1)';
            });
        });

        // Real-time clock update
        function updateClock() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.querySelector('.page-subtitle').textContent = 
                'Tambah karya baru • ' + now.toLocaleDateString('id-ID', options);
        }

        // Update clock every second
        setInterval(updateClock, 1000);
        updateClock(); // Initial call

        // Floating particles effect
        function createParticle() {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: fixed;
                width: ${Math.random() * 2 + 1}px;
                height: ${Math.random() * 2 + 1}px;
                background: linear-gradient(45deg, #00d4ff, #0099cc);
                border-radius: 50%;
                top: -10px;
                left: ${Math.random() * 100}vw;
                opacity: ${Math.random() * 0.2 + 0.05};
                z-index: -1;
                pointer-events: none;
            `;
            
            document.body.appendChild(particle);
            
            const speed = Math.random() * 1 + 0.5;
            let y = -10;
            
            function animate() {
                y += speed;
                particle.style.top = y + 'px';
                
                if (y < window.innerHeight) {
                    requestAnimationFrame(animate);
                } else {
                    particle.remove();
                }
            }
            
            animate();
        }

        // Create particles occasionally
        setInterval(createParticle, 300);

        // Auto-focus on title field
        window.addEventListener('DOMContentLoaded', (event) => {
            if (!judulInput.value) {
                judulInput.focus();
            }
        });
    </script>
</body>
</html>