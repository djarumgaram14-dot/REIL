<?php 
session_start();
include "../config.php";

$data = mysqli_query($conn,
    "SELECT galeri.*, kategori.nama_kategori, kategori.id_kategori as kategori_id 
     FROM galeri 
     LEFT JOIN kategori ON galeri.id_kategori = kategori.id_kategori 
     ORDER BY id_galeri DESC LIMIT 9"
);

while($d = mysqli_fetch_assoc($data)): 
    // ... kode like dan comment seperti sebelumnya ...
?>
    <div class="gallery-item animate-slide-up" 
         data-category="<?= $d['kategori_id']; ?>"
         data-title="<?= htmlspecialchars(strtolower($d['judul'])); ?>"
         data-id="<?= $d['id_galeri']; ?>">
        <!-- ... konten gallery item ... -->
    </div>
<?php endwhile;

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
    <title>Manajemen Koleksi | REIL Admin</title>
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

        .btn-add {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            border-radius: var(--border-radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.4);
        }

        /* ==================== FILTER CARD ==================== */
        .filter-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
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

        .btn-filter {
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.3);
        }

        .btn-reset {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--accent);
            border-color: var(--accent);
        }

        /* ==================== STATS BADGE ==================== */
        .stats-badge {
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

        /* ==================== TABLE CONTAINER ==================== */
        .table-container {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .table-REIL {
            background: transparent;
            color: var(--text-primary);
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .table-REIL thead th {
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

        .table-REIL tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .table-REIL tbody tr:hover {
            background: rgba(0, 212, 255, 0.05);
        }

        .table-REIL tbody td {
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        /* Thumbnail */
        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--border-radius-md);
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .thumbnail:hover {
            transform: scale(1.05);
            border-color: var(--accent);
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
        }

        /* Badge Category */
        .badge-category {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            border-radius: var(--border-radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        /* Action Buttons */
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            margin: 0 0.25rem;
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
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* ==================== EMPTY STATE ==================== */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }

        .empty-icon {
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

        .empty-state h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .empty-state p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        /* ==================== PAGINATION ==================== */
        .pagination-container {
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.02);
        }

        .page-link {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            margin: 0 0.25rem;
            border-radius: var(--border-radius-md) !important;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            border-color: var(--accent);
        }

        .page-item.active .page-link {
            background: var(--gradient-accent);
            border-color: transparent;
            color: var(--primary);
        }

        .page-item.disabled .page-link {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            border-color: var(--border-color);
        }

        /* ==================== MODAL ==================== */
        .modal-content-REIL {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
        }

        .modal-header-REIL {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .modal-title-REIL {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: var(--text-primary);
        }

        .modal-body-REIL {
            padding: 1.5rem;
        }

        .btn-close-REIL {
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
            
            .table-REIL thead {
                display: none;
            }
            
            .table-REIL tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius-md);
            }
            
            .table-REIL tbody td {
                display: block;
                text-align: left;
                position: relative;
                padding-left: 50%;
            }
            
            .table-REIL tbody td:before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                width: 45%;
                padding-right: 1rem;
                font-weight: 600;
                color: var(--accent);
            }
        }

        @media (max-width: 480px) {
            .filter-card .row {
                flex-direction: column;
            }
            
            .filter-card .col-md-2 {
                display: flex;
                gap: 0.5rem;
            }
            
            .thumbnail {
                width: 60px;
                height: 60px;
            }
            
            .page-title {
                font-size: 1.5rem;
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
                    <a class="nav-link active" href="galeri.php">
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
                    <i class="fas fa-layer-group me-2"></i>Manajemen Koleksi
                </h1>
                <p class="page-subtitle">Kelola seluruh karya visual REIL</p>
            </div>
            
            <a href="tambah_galeri.php" class="btn-add">
                <i class="fas fa-plus"></i>
                Karya Baru
            </a>
        </div>
        
        <!-- Filter & Search -->
        <div class="filter-card">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pencarian</label>
                    <input type="text" class="form-control-REIL" name="search" placeholder="Cari judul karya..." 
                           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-control-REIL" name="kategori">
                        <option value="">Semua Kategori</option>
                        <?php
                        $kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                        while($k = mysqli_fetch_assoc($kategori_query)):
                            $selected = (isset($_GET['kategori']) && $_GET['kategori'] == $k['id_kategori']) ? 'selected' : '';
                        ?>
                        <option value="<?= $k['id_kategori'] ?>" <?= $selected ?>>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Urutkan</label>
                    <select class="form-control-REIL" name="sort">
                        <option value="terbaru" <?= (isset($_GET['sort']) && $_GET['sort'] == 'terbaru') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="terlama" <?= (isset($_GET['sort']) && $_GET['sort'] == 'terlama') ? 'selected' : '' ?>>Terlama</option>
                        <option value="a-z" <?= (isset($_GET['sort']) && $_GET['sort'] == 'a-z') ? 'selected' : '' ?>>A - Z</option>
                        <option value="z-a" <?= (isset($_GET['sort']) && $_GET['sort'] == 'z-a') ? 'selected' : '' ?>>Z - A</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn-filter flex-fill">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                        <a href="galeri.php" class="btn-reset flex-fill">
                            <i class="fas fa-redo me-2"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Stats Info -->
        <div class="mb-4">
            <span class="stats-badge">
                <i class="fas fa-chart-network me-2"></i>
                Total Karya: 
                <?php
                $total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri");
                $total_data = mysqli_fetch_assoc($total_query);
                echo $total_data['total'];
                ?>
            </span>
        </div>
        
        <!-- Table Container -->
        <div class="table-container">
            <?php
            // Build query dengan filter
            $where = [];
            $params = [];
            
            if(isset($_GET['search']) && !empty($_GET['search'])) {
                $where[] = "g.judul LIKE ?";
                $params[] = '%' . $_GET['search'] . '%';
            }
            
            if(isset($_GET['kategori']) && !empty($_GET['kategori'])) {
                $where[] = "g.id_kategori = ?";
                $params[] = $_GET['kategori'];
            }
            
            $where_clause = '';
            if(!empty($where)) {
                $where_clause = 'WHERE ' . implode(' AND ', $where);
            }
            
            // Sorting
            $order_by = "ORDER BY g.id_galeri DESC";
            if(isset($_GET['sort'])) {
                switch($_GET['sort']) {
                    case 'terlama':
                        $order_by = "ORDER BY g.id_galeri ASC";
                        break;
                    case 'a-z':
                        $order_by = "ORDER BY g.judul ASC";
                        break;
                    case 'z-a':
                        $order_by = "ORDER BY g.judul DESC";
                        break;
                }
            }
            
            // Pagination
            $limit = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $limit;
            
            // Count total for pagination
            $count_query = "SELECT COUNT(*) as total FROM galeri g 
                           LEFT JOIN kategori k ON g.id_kategori = k.id_kategori 
                           $where_clause";
            
            if(!empty($params)) {
                $stmt = mysqli_prepare($conn, $count_query);
                $types = str_repeat('s', count($params));
                mysqli_stmt_bind_param($stmt, $types, ...$params);
                mysqli_stmt_execute($stmt);
                $count_result = mysqli_stmt_get_result($stmt);
                $total_rows = mysqli_fetch_assoc($count_result)['total'];
                mysqli_stmt_close($stmt);
            } else {
                $count_result = mysqli_query($conn, $count_query);
                $total_rows = mysqli_fetch_assoc($count_result)['total'];
            }
            
            $total_pages = ceil($total_rows / $limit);
            
            // Main query
            $query = "SELECT g.*, k.nama_kategori, 
                     (SELECT COUNT(*) FROM like_galeri WHERE id_galeri = g.id_galeri) as likes,
                     (SELECT COUNT(*) FROM komentar WHERE id_galeri = g.id_galeri) as comments
                     FROM galeri g 
                     LEFT JOIN kategori k ON g.id_kategori = k.id_kategori 
                     $where_clause 
                     $order_by 
                     LIMIT ? OFFSET ?";
            
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = mysqli_prepare($conn, $query);
            $types = str_repeat('s', count($params) - 2) . 'ii';
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            ?>
            
            <div class="table-responsive">
                <table class="table-REIL">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th width="100">Preview</th>
                            <th>Karya & Deskripsi</th>
                            <th width="120">Kategori</th>
                            <th width="120">Engagement</th>
                            <th width="140">Waktu</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = $offset + 1;
                        if(mysqli_num_rows($result) > 0):
                            while($d = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <img src="../uploads/<?= htmlspecialchars($d['foto']) ?>" 
                                     class="thumbnail" 
                                     alt="<?= htmlspecialchars($d['judul']) ?>"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#previewModal"
                                     data-src="../uploads/<?= htmlspecialchars($d['foto']) ?>"
                                     data-title="<?= htmlspecialchars($d['judul']) ?>">
                            </td>
                            <td>
                                <div class="fw-bold mb-1"><?= htmlspecialchars($d['judul']) ?></div>
                                <small class="text-muted">
                                    <?= substr($d['deskripsi'], 0, 120) ?>
                                    <?= strlen($d['deskripsi']) > 120 ? '...' : '' ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge-category">
                                    <?= htmlspecialchars($d['nama_kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <small class="d-flex align-items-center">
                                        <i class="fas fa-bolt text-warning me-2" style="width: 16px;"></i>
                                        <?= $d['likes'] ?> Interaksi
                                    </small>
                                    <small class="d-flex align-items-center">
                                        <i class="fas fa-comment text-accent me-2" style="width: 16px;"></i>
                                        <?= $d['comments'] ?> Diskusi
                                    </small>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    <?= date('d M Y', strtotime($d['created_at'])) ?>
                                </small>
                                <small class="text-secondary">
                                    <?= date('H:i', strtotime($d['created_at'])) ?>
                                </small>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn-action btn-view" 
                                            onclick="viewGaleri(<?= $d['id_galeri'] ?>)"
                                            title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="edit_galeri.php?id=<?= $d['id_galeri'] ?>" 
                                       class="btn-action btn-edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn-action btn-delete" 
                                            onclick="confirmDelete(<?= $d['id_galeri'] ?>, '<?= htmlspecialchars(addslashes($d['judul'])) ?>')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-cube"></i>
                                    </div>
                                    <h4>Belum Ada Karya</h4>
                                    <p>Mulai dengan menambahkan karya visual pertama Anda.</p>
                                    <a href="tambah_galeri.php" class="btn-add">
                                        <i class="fas fa-plus me-2"></i>Tambah Karya Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div class="pagination-container">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php
                        $start_page = max(1, $page - 2);
                        $end_page = min($total_pages, $page + 2);
                        
                        for($i = $start_page; $i <= $end_page; $i++):
                        ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <p class="text-center text-muted mt-2">
                    Menampilkan <?= ($offset + 1) ?> - <?= min($offset + $limit, $total_rows) ?> dari <?= $total_rows ?> karya
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content modal-content-REIL">
                <div class="modal-header modal-header-REIL">
                    <h5 class="modal-title modal-title-REIL">Preview Visual</h5>
                    <button type="button" class="btn-close btn-close-REIL" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body modal-body-REIL text-center">
                    <img id="previewImage" src="" class="img-fluid rounded" alt="Preview" style="max-height: 70vh; border: 2px solid var(--border-color);">
                    <h5 class="mt-3" id="previewTitle" style="color: var(--text-primary);"></h5>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Preview modal functionality
        document.addEventListener('DOMContentLoaded', function() {
            const previewModal = document.getElementById('previewModal');
            const previewImage = document.getElementById('previewImage');
            const previewTitle = document.getElementById('previewTitle');
            
            if (previewModal) {
                previewModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const imageSrc = button.getAttribute('data-src');
                    const title = button.getAttribute('data-title');
                    
                    previewImage.src = imageSrc;
                    previewTitle.textContent = title;
                });
            }
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // View galeri detail
        function viewGaleri(id) {
            window.open(`detail_galeri.php?id=${id}`, '_blank');
        }
        
        // Confirm delete
        function confirmDelete(id, title = '') {
            const message = title 
                ? `Apakah Anda yakin ingin menghapus karya "${title}"?`
                : 'Apakah Anda yakin ingin menghapus karya ini?';
            
            if (confirm(message)) {
                window.location.href = `hapus_galeri.php?id=${id}`;
            }
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl + F untuk focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                document.querySelector('input[name="search"]').focus();
            }
            
            // Ctrl + N untuk new
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                window.location.href = 'tambah_galeri.php';
            }
            
            // Escape untuk reset filter
            if (e.key === 'Escape') {
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput.value) {
                    searchInput.value = '';
                    searchInput.focus();
                }
            }
        });
        
        // Auto refresh every 30 seconds (optional)
        // setInterval(() => {
        //     if (!document.hidden) {
        //         window.location.reload();
        //     }
        // }, 30000);
        
        // Highlight table rows on hover
        document.querySelectorAll('.table-REIL tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
        
        // Thumbnail click effect
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1.05)';
                }, 150);
            });
        });
    </script>
</body>
</html>