<?php
session_start();
include "../config.php";

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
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
    <title>REIL Dashboard | Admin Panel</title>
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
        .sidebar-nexus {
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

        /* ==================== STATS CARDS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(0, 212, 255, 0.05), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .stat-card:hover::before {
            transform: translateX(100%);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
            border: 2px solid var(--accent);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--border-color);
        }

        .stat-change.up {
            color: #10b981;
        }

        .stat-change.down {
            color: #ef4444;
        }

        /* ==================== TABLES ==================== */
        .table-container {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--accent);
        }

        .table {
            background: transparent;
            color: var(--text-primary);
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr:hover {
            background: rgba(0, 212, 255, 0.05);
            transform: translateX(5px);
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        .badge-nexus {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        /* ==================== BUTTONS ==================== */
        .btn-group-nexus {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm-nexus {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-view {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .btn-view:hover {
            background: rgba(59, 130, 246, 0.2);
            transform: translateY(-2px);
        }

        .btn-edit {
            background: rgba(234, 179, 8, 0.1);
            color: #eab308;
            border: 1px solid rgba(234, 179, 8, 0.2);
        }

        .btn-edit:hover {
            background: rgba(234, 179, 8, 0.2);
            transform: translateY(-2px);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: translateY(-2px);
        }

        .btn-see-all {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-see-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.4);
        }

        /* ==================== ACTIVITY TIMELINE ==================== */
        .activity-timeline {
            position: relative;
            padding-left: 2rem;
        }

        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gradient-accent);
        }

        .activity-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: -2.25rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            background: var(--accent);
            border-radius: 50%;
            border: 2px solid var(--card-bg);
        }

        .activity-time {
            font-size: 0.875rem;
            color: var(--accent);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .activity-text {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin: 0;
        }

        /* ==================== QUICK STATS ==================== */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        .quick-stat-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius-md);
            padding: 1rem;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .quick-stat-item:hover {
            background: rgba(0, 212, 255, 0.05);
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .quick-stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: var(--accent);
        }

        .quick-stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ==================== UTILITIES ==================== */
        .text-gradient {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bg-accent-transparent {
            background: rgba(0, 212, 255, 0.1);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar-nexus {
                width: 250px;
            }
            
            .main-content {
                margin-left: 250px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar-nexus {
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
            
            .top-navbar-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-stats {
                grid-template-columns: 1fr;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .btn-sm-nexus {
                width: 32px;
                height: 32px;
                font-size: 0.75rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Nexus -->
    <div class="sidebar-nexus">
        <div class="sidebar-header">
            <img src="../png/logo.gif" alt="Admin Avatar" class="admin-avatar">
            <div class="admin-name"><?= htmlspecialchars($username) ?></div>
            <div class="admin-role">Admin REIL</div>
        </div>
        
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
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
                    <a class="nav-link" href="../user/index.php">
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
                <h1 class="page-title">Dashboard REIL</h1>
                <p class="page-subtitle">Pusat kendali sistem galeri visual</p>
            </div>
            
            <div class="top-navbar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <div class="user-info">
                    <span class="text-muted me-2">Hi, <?= htmlspecialchars($username) ?></span>
                    <a href="../logout.php" class="logout-btn-top">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <?php
            // Hitung total galeri
            $total_galeri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri"))['total'];
            
            // Hitung total kategori
            $total_kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori"))['total'];
            
            // Hitung total user
            $total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM admin"))['total'];
            
            // Hitung total like
            $total_like = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM like_galeri"))['total'];
            
            // Hitung total komentar
            $total_komentar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar"))['total'];
            
            // Hitung galeri hari ini
            $today = date('Y-m-d');
            $galeri_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri WHERE DATE(tanggal_upload) = '$today'"))['total'];
            ?>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stat-number"><?= $total_galeri ?></div>
                <div class="stat-label">Total Karya</div>
                <div class="stat-change up">
                    <i class="fas fa-arrow-up"></i>
                    <span><?= $galeri_hari_ini ?> baru hari ini</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-number"><?= $total_kategori ?></div>
                <div class="stat-label">Kategori</div>
                <div class="stat-change up">
                    <i class="fas fa-check-circle"></i>
                    <span>Aktif semua</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number"><?= $total_user ?></div>
                <div class="stat-label">Admin System</div>
                <div class="stat-change up">
                    <i class="fas fa-user-plus"></i>
                    <span><?= $total_user ?> akses aktif</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="stat-number"><?= $total_like ?></div>
                <div class="stat-label">Interaksi</div>
                <div class="stat-change up">
                    <i class="fas fa-chart-line"></i>
                    <span>+50 minggu ini</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-comment-alt"></i>
                </div>
                <div class="stat-number"><?= $total_komentar ?></div>
                <div class="stat-label">Diskusi</div>
                <div class="stat-change up">
                    <i class="fas fa-comment-plus"></i>
                    <span>+25 minggu ini</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="stat-number">98%</div>
                <div class="stat-label">Performance</div>
                <div class="stat-change up">
                    <i class="fas fa-trend-up"></i>
                    <span>Optimal</span>
                </div>
            </div>
        </div>
        
        <!-- Recent Galeri & Recent Activity -->
        <div class="row">
            <div class="col-lg-8">
                <div class="table-container">
                    <h3 class="section-title">
                        <i class="fas fa-sparkles"></i>Karya Terbaru
                    </h3>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Preview</th>
                                    <th>Judul Karya</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Engagement</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $galeri = mysqli_query($conn, 
                                    "SELECT g.*, k.nama_kategori, 
                                     (SELECT COUNT(*) FROM like_galeri WHERE id_galeri = g.id_galeri) as likes,
                                     (SELECT COUNT(*) FROM komentar WHERE id_galeri = g.id_galeri) as comments
                                     FROM galeri g 
                                     LEFT JOIN kategori k ON g.id_kategori = k.id_kategori 
                                     ORDER BY g.id_galeri DESC LIMIT 5"
                                );
                                
                                $no = 1;
                                while($g = mysqli_fetch_assoc($galeri)):
                                ?>
                                <tr>
                                    <td><span class="text-muted"><?= $no++ ?></span></td>
                                    <td>
                                        <div style="width: 60px; height: 60px; border-radius: 10px; overflow: hidden;">
                                            <img src="../uploads/<?= $g['foto'] ?>" 
                                                 alt="Preview" 
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($g['judul']) ?></div>
                                        <small class="text-muted"><?= substr($g['deskripsi'], 0, 40) ?>...</small>
                                    </td>
                                    <td>
                                        <span class="badge-nexus"><?= $g['nama_kategori'] ?></span>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            <?= date('d/m/Y', strtotime($g['tanggal_upload'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <span class="text-danger">
                                                <i class="fas fa-heart"></i> <?= $g['likes'] ?>
                                            </span>
                                            <span class="text-accent">
                                                <i class="fas fa-comment"></i> <?= $g['comments'] ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group-nexus">
                                            <button class="btn-sm-nexus btn-view" onclick="viewGaleri(<?= $g['id_galeri'] ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-sm-nexus btn-edit" onclick="editGaleri(<?= $g['id_galeri'] ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-sm-nexus btn-delete" onclick="deleteGaleri(<?= $g['id_galeri'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-end mt-3">
                        <a href="galeri.php" class="btn-see-all">
                            <i class="fas fa-arrow-right me-2"></i>Kelola Semua Karya
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="table-container">
                    <h3 class="section-title">
                        <i class="fas fa-activity"></i>Aktivitas Sistem
                    </h3>
                    
                    <div class="activity-timeline">
                        <?php
                        // Aktivitas dari berbagai tabel
                        $activities = [];
                        
                        // Komentar terbaru
                        $komentar = mysqli_query($conn, 
                            "SELECT nama, komentar, tanggal FROM komentar 
                             ORDER BY id_komentar DESC LIMIT 2"
                        );
                        while($k = mysqli_fetch_assoc($komentar)) {
                            $activities[] = [
                                'time' => $k['tanggal'],
                                'text' => htmlspecialchars($k['nama']) . ' memberikan tanggapan',
                                'icon' => 'fas fa-comment'
                            ];
                        }
                        
                        // Like terbaru
                        $like = mysqli_query($conn, 
                            "SELECT l.*, g.judul FROM like_galeri l
                             JOIN galeri g ON l.id_galeri = g.id_galeri
                             ORDER BY l.id_like DESC LIMIT 1"
                        );
                        while($l = mysqli_fetch_assoc($like)) {
                            $activities[] = [
                                'time' => $l['tanggal'],
                                'text' => 'Interaksi pada "' . substr(htmlspecialchars($l['judul']), 0, 20) . '..."',
                                'icon' => 'fas fa-heart'
                            ];
                        }
                        
                        // User login
                        $activities[] = [
                            'time' => date('Y-m-d H:i:s'),
                            'text' => 'Anda login ke sistem',
                            'icon' => 'fas fa-sign-in-alt'
                        ];
                        
                        // Upload terbaru
                        $upload = mysqli_query($conn, 
                            "SELECT judul FROM galeri ORDER BY id_galeri DESC LIMIT 1"
                        );
                        if($u = mysqli_fetch_assoc($upload)) {
                            $activities[] = [
                                'time' => date('Y-m-d H:i:s'),
                                'text' => 'Karya "' . substr(htmlspecialchars($u['judul']), 0, 20) . '..." diupload',
                                'icon' => 'fas fa-upload'
                            ];
                        }
                        
                        // Urutkan berdasarkan waktu
                        usort($activities, function($a, $b) {
                            return strtotime($b['time']) - strtotime($a['time']);
                        });
                        
                        // Tampilkan maksimal 5 aktivitas
                        $activities = array_slice($activities, 0, 5);
                        
                        foreach($activities as $activity):
                            $time = strtotime($activity['time']);
                            $time_text = '';
                            
                            $diff = time() - $time;
                            if($diff < 60) {
                                $time_text = 'Baru saja';
                            } elseif($diff < 3600) {
                                $minutes = floor($diff / 60);
                                $time_text = $minutes . ' menit lalu';
                            } elseif($diff < 86400) {
                                $hours = floor($diff / 3600);
                                $time_text = $hours . ' jam lalu';
                            } else {
                                $time_text = date('d M H:i', $time);
                            }
                        ?>
                        <div class="activity-item">
                            <div class="activity-time">
                                <i class="<?= $activity['icon'] ?>"></i>
                                <?= $time_text ?>
                            </div>
                            <p class="activity-text"><?= $activity['text'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="table-container mt-4">
                    <h3 class="section-title">
                        <i class="fas fa-gauge-high"></i>Statistik Cepat
                    </h3>
                    
                    <div class="quick-stats">
                        <div class="quick-stat-item">
                            <div class="quick-stat-number"><?= $total_galeri ?></div>
                            <div class="quick-stat-label">Karya</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="quick-stat-number"><?= $total_like ?></div>
                            <div class="quick-stat-label">Interaksi</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="quick-stat-number"><?= $total_komentar ?></div>
                            <div class="quick-stat-label">Diskusi</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="quick-stat-number"><?= $total_user ?></div>
                            <div class="quick-stat-label">Admin</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Dashboard Functions
        function viewGaleri(id) {
            window.location.href = 'detail_galeri.php?id=' + id;
        }
        
        function editGaleri(id) {
            window.location.href = 'edit_galeri.php?id=' + id;
        }
        
        function deleteGaleri(id) {
            if(confirm('Apakah Anda yakin ingin menghapus karya ini?')) {
                window.location.href = 'hapus_galeri.php?id=' + id;
            }
        }
        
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
                'Sistem aktif • ' + now.toLocaleDateString('id-ID', options);
        }
        
        // Update clock every second
        setInterval(updateClock, 1000);
        updateClock(); // Initial call
    </script>
</body>
</html>