<?php
session_start();
include "../config.php";

// Cek login dan role
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

$username = $_SESSION['username'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get data galeri
$query = "SELECT * FROM galeri WHERE id_galeri = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$galeri = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$galeri) {
    header("location:galeri.php");
    exit;
}

// Proses update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori = intval($_POST['kategori']);
    $tags = mysqli_real_escape_string($conn, $_POST['tags']);
    
    $errors = [];
    
    if(empty($judul)) $errors['judul'] = 'Judul wajib diisi';
    if($kategori <= 0) $errors['kategori'] = 'Pilih kategori';
    
    // Handle file upload jika ada
    $namaFile = $galeri['foto']; // Default ke file lama
    
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {
        $file = $_FILES['foto'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        if(!in_array($file['type'], $allowed_types)) {
            $errors['foto'] = 'Hanya file gambar yang diizinkan';
        } elseif($file['size'] > 5 * 1024 * 1024) {
            $errors['foto'] = 'Ukuran file maksimal 5MB';
        } else {
            $namaFile = uniqid() . '-' . str_replace(' ', '-', basename($file['name']));
            $target_path = "../uploads/" . $namaFile;
            
            if(move_uploaded_file($file['tmp_name'], $target_path)) {
                // Delete old file
                if(file_exists("../uploads/" . $galeri['foto'])) {
                    unlink("../uploads/" . $galeri['foto']);
                }
            } else {
                $errors['upload'] = 'Gagal mengupload file';
            }
        }
    }
    
    if(empty($errors)) {
        $query = "UPDATE galeri SET judul = ?, deskripsi = ?, id_kategori = ?, foto = ?, tags = ? WHERE id_galeri = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssissi", $judul, $deskripsi, $kategori, $namaFile, $tags, $id);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = true;
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karya | REIL Admin</title>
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
        .sidebar-REIL
 {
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

        .btn-back {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        /* ==================== FORM CONTAINER ==================== */
        .form-container {
            background: var(--gradient-card);
            border-radius: var(--border-radius-xl);
            padding: 3rem;
            border: 1px solid var(--border-color);
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-accent);
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--accent);
            margin: 0 auto 1.5rem;
            border: 2px solid var(--accent);
        }

        .form-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-subtitle {
            color: var(--text-secondary);
            font-weight: 300;
        }

        /* ==================== FORM STYLES ==================== */
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-label.required::after {
            content: ' *';
            color: #ef4444;
        }

        .form-control-REIL
 {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius-md);
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control-REIL
:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
            color: var(--text-primary);
            outline: none;
        }

        .form-control-REIL
::placeholder {
            color: var(--text-muted);
        }

        .form-control-REIL
.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .char-counter.accent {
            color: var(--accent);
        }

        .char-counter.warning {
            color: #eab308;
        }

        .char-counter.danger {
            color: #ef4444;
        }

        /* ==================== FILE UPLOAD ==================== */
        .file-upload-container {
            border: 2px dashed rgba(0, 212, 255, 0.3);
            border-radius: var(--border-radius-lg);
            padding: 3rem 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(0, 212, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .file-upload-container:hover {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.1);
            transform: translateY(-2px);
        }

        .file-upload-container.drag-over {
            border-color: var(--accent);
            background: rgba(0, 212, 255, 0.15);
        }

        .file-upload-icon {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .file-upload-text {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .file-upload-info {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        #fileInput {
            display: none;
        }

        #fileName {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--accent);
            font-weight: 500;
        }

        /* Image Preview */
        .image-preview-container {
            margin-top: 1.5rem;
            display: none;
        }

        .image-preview-container.show {
            display: block;
        }

        .image-preview-title {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        #imagePreview {
            max-width: 100%;
            max-height: 300px;
            border-radius: var(--border-radius-md);
            border: 1px solid var(--border-color);
            display: block;
            margin: 0 auto;
        }

        .current-image {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(0, 212, 255, 0.05);
            border-radius: var(--border-radius-md);
            border: 1px solid var(--border-color);
        }

        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: var(--border-radius-md);
            display: block;
            margin: 0 auto;
        }

        /* ==================== FORM BUTTONS ==================== */
        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-submit {
            flex: 1;
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-reset {
            flex: 1;
            background: transparent;
            color: var(--text-secondary);
            border: 2px solid var(--border-color);
            padding: 1rem 2rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-reset:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--accent);
            border-color: var(--accent);
        }

        /* ==================== ALERTS ==================== */
        .alert-REIL
 {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-md);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border-color: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        /* ==================== LOADING ==================== */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 14, 23, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 3px solid transparent;
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-spinner::after {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            right: 5px;
            bottom: 5px;
            border: 3px solid transparent;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 2s linear infinite reverse;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar-REIL
     {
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
            
            .sidebar-REIL
     {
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
            
            .form-container {
                padding: 2rem 1.5rem;
            }
            
            .form-buttons {
                flex-direction: column;
            }
            
            .top-navbar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 1.5rem 1rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Nexus -->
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
                    <a class="nav-link active" href="edit_galeri.php?id=<?= $id ?>">
                        <i class="fas fa-edit"></i>
                        <span>Edit Karya</span>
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
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-edit me-2"></i>Edit Karya Visual
                </h1>
                <p class="page-subtitle">Perbarui informasi karya visual REIL</p>
            </div>
            
            <a href="galeri.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Koleksi
            </a>
        </div>
        
        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h2 class="form-title">Edit Karya</h2>
                <p class="form-subtitle">Perbarui informasi karya visual Anda</p>
            </div>
            
            <?php if(isset($success)): ?>
                <div class="alert-REIL
         alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Berhasil!</strong> Karya berhasil diperbarui.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if(!empty($errors)): ?>
                <div class="alert-REIL
         alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <?php foreach($errors as $error): ?>
                            <div><?= $error ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="post" enctype="multipart/form-data" id="editForm">
                <!-- Judul -->
                <div class="mb-4">
                    <label class="form-label required">Judul Karya</label>
                    <input type="text" 
                           name="judul" 
                           class="form-control-REIL
                     <?= isset($errors['judul']) ? 'is-invalid' : '' ?>" 
                           placeholder="Masukkan judul karya visual"
                           value="<?= htmlspecialchars($galeri['judul']) ?>"
                           maxlength="200"
                           required
                           oninput="updateCharCounter(this, 'judulCounter')">
                    <?php if(isset($errors['judul'])): ?>
                        <div class="invalid-feedback"><?= $errors['judul'] ?></div>
                    <?php endif; ?>
                    <div class="char-counter" id="judulCounterContainer">
                        <span id="judulCounter"><?= strlen($galeri['judul']) ?></span>/200 karakter
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="form-label">Deskripsi Karya</label>
                    <textarea name="deskripsi" 
                              class="form-control-REIL
                         <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>" 
                              rows="5"
                              placeholder="Tambahkan deskripsi detail tentang karya ini..."
                              maxlength="1000"
                              oninput="updateCharCounter(this, 'deskripsiCounter')"><?= htmlspecialchars($galeri['deskripsi']) ?></textarea>
                    <?php if(isset($errors['deskripsi'])): ?>
                        <div class="invalid-feedback"><?= $errors['deskripsi'] ?></div>
                    <?php endif; ?>
                    <div class="char-counter" id="deskripsiCounterContainer">
                        <span id="deskripsiCounter"><?= strlen($galeri['deskripsi']) ?></span>/1000 karakter
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="mb-4">
                    <label class="form-label required">Kategori Visual</label>
                    <select name="kategori" 
                            class="form-control-REIL
                     <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>" 
                            required>
                        <option value="">Pilih Kategori</option>
                        <?php
                        $kat = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                        while($k = mysqli_fetch_assoc($kat)):
                            $selected = ($galeri['id_kategori'] == $k['id_kategori']) ? 'selected' : '';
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
                    <label class="form-label">Tags (Metadata)</label>
                    <input type="text" 
                           name="tags" 
                           class="form-control-REIL
                    " 
                           placeholder="Contoh: digital-art, 3d, concept, illustration"
                           value="<?= htmlspecialchars($galeri['tags']) ?>">
                    <div class="form-text">Pisahkan dengan koma untuk multiple tags</div>
                </div>
                
                <!-- Current Image -->
                <div class="mb-4 current-image">
                    <div class="text-center mb-2">
                        <span class="form-label">Gambar Saat Ini</span>
                    </div>
                    <img src="../uploads/<?= $galeri['foto'] ?>" 
                         alt="Current Image" 
                         onerror="this.style.display='none'">
                    <div class="text-center mt-2 text-muted">
                        <small><?= $galeri['foto'] ?></small>
                    </div>
                </div>
                
                <!-- File Upload (Optional) -->
                <div class="mb-4">
                    <label class="form-label">Perbarui Gambar (Opsional)</label>
                    <div class="file-upload-container" id="fileUploadContainer">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">Klik atau drag untuk upload gambar baru</div>
                        <div class="file-upload-info">
                            Format: JPG, PNG, GIF, WebP | Maks: 5MB
                        </div>
                        <input type="file" 
                               name="foto" 
                               id="fileInput" 
                               accept="image/*">
                        <div id="fileName"></div>
                    </div>
                    
                    <div class="image-preview-container" id="imagePreviewContainer">
                        <div class="image-preview-title">Preview Gambar Baru:</div>
                        <img id="imagePreview" src="#" alt="Preview">
                    </div>
                    
                    <?php if(isset($errors['foto'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['foto'] ?></div>
                    <?php endif; ?>
                </div>
                
                <!-- Loading Overlay -->
                <div class="loading-overlay" id="loadingOverlay">
                    <div class="loading-spinner"></div>
                </div>
                
                <!-- Form Buttons -->
                <div class="form-buttons">
                    <button type="submit" name="update" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                    <button type="button" class="btn-reset" onclick="resetForm()">
                        <i class="fas fa-redo me-2"></i>Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Character Counter
        function updateCharCounter(element, counterId) {
            const counter = document.getElementById(counterId);
            const container = document.getElementById(counterId + 'Container');
            const length = element.value.length;
            
            counter.textContent = length;
            
            // Update color based on percentage
            const maxLength = parseInt(element.getAttribute('maxlength'));
            const percentage = (length / maxLength) * 100;
            
            container.className = 'char-counter';
            if (percentage >= 90) {
                container.classList.add('danger');
            } else if (percentage >= 75) {
                container.classList.add('warning');
            } else if (percentage >= 50) {
                container.classList.add('accent');
            }
        }
        
        // File Upload Preview
        const fileInput = document.getElementById('fileInput');
        const fileUploadContainer = document.getElementById('fileUploadContainer');
        const fileName = document.getElementById('fileName');
        const imagePreview = document.getElementById('imagePreview');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        
        // Click to upload
        fileUploadContainer.addEventListener('click', () => {
            fileInput.click();
        });
        
        // Drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            fileUploadContainer.classList.add('drag-over');
        }
        
        function unhighlight() {
            fileUploadContainer.classList.remove('drag-over');
        }
        
        fileUploadContainer.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            handleFiles(files);
        }
        
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });
        
        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                fileName.textContent = `File terpilih: ${file.name}`;
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.classList.add('show');
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Form submission
        const editForm = document.getElementById('editForm');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const submitBtn = document.getElementById('submitBtn');
        
        editForm.addEventListener('submit', function(e) {
            // Validate file size
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('Ukuran file terlalu besar. Maksimal 5MB.');
                    return;
                }
            }
            
            // Show loading
            submitBtn.disabled = true;
            loadingOverlay.classList.add('active');
        });
        
        // Reset form
        function resetForm() {
            if (confirm('Apakah Anda yakin ingin mengreset form?')) {
                editForm.reset();
                fileName.textContent = '';
                imagePreviewContainer.classList.remove('show');
                updateCharCounter(document.querySelector('input[name="judul"]'), 'judulCounter');
                updateCharCounter(document.querySelector('textarea[name="deskripsi"]'), 'deskripsiCounter');
            }
        }
        
        // Initialize counters
        document.addEventListener('DOMContentLoaded', function() {
            updateCharCounter(document.querySelector('input[name="judul"]'), 'judulCounter');
            updateCharCounter(document.querySelector('textarea[name="deskripsi"]'), 'deskripsiCounter');
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // Auto-save draft (optional)
        let saveTimeout;
        editForm.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(function() {
                // You can implement auto-save functionality here
                console.log('Auto-saving...');
            }, 3000);
        });
    </script>
</body>
</html>