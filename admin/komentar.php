<?php 
session_start();
include "../config.php";

// Cek login dan role
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

$username = $_SESSION['username'];

// Check if tanggal column exists (fallback to created_at)
$check_tanggal = mysqli_query($conn, "SHOW COLUMNS FROM komentar LIKE 'tanggal'");
$tanggal_column_exists = mysqli_num_rows($check_tanggal) > 0;

$check_created = mysqli_query($conn, "SHOW COLUMNS FROM komentar LIKE 'created_at'");
$created_at_exists = mysqli_num_rows($check_created) > 0;

// Default time column
$time_column = $tanggal_column_exists ? 'tanggal' : ($created_at_exists ? 'created_at' : 'tanggal');

// ================== HANDLE DELETE COMMENT ==================
if(isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    
    $delete_query = "DELETE FROM komentar WHERE id_komentar = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($delete_stmt, "i", $id);
    
    if(mysqli_stmt_execute($delete_stmt)) {
        $success_message = "Diskusi berhasil dihapus dari sistem";
    } else {
        $errors['database'] = 'Gagal menghapus diskusi: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($delete_stmt);
}

// ================== HANDLE BULK ACTIONS ==================
if(isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_ids = isset($_POST['selected_comments']) ? $_POST['selected_comments'] : [];
    
    if(!empty($selected_ids)) {
        $ids = array_map('intval', $selected_ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        if($action == 'delete') {
            $query = "DELETE FROM komentar WHERE id_komentar IN ($placeholders)";
            $stmt = mysqli_prepare($conn, $query);
            
            // Bind parameters dynamically
            $types = str_repeat('i', count($ids));
            mysqli_stmt_bind_param($stmt, $types, ...$ids);
            
            if(mysqli_stmt_execute($stmt)) {
                $success_message = count($ids) . " diskusi berhasil dihapus dari sistem";
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $errors['bulk'] = 'Pilih diskusi terlebih dahulu';
    }
}

// ================== FILTER PARAMETERS ==================
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$filter_galeri = isset($_GET['galeri']) ? intval($_GET['galeri']) : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build WHERE clause
$where = [];
$params = [];
$types = '';

if($filter_status == 'recent') {
    $where[] = "$time_column >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif($filter_status == 'old') {
    $where[] = "$time_column < DATE_SUB(NOW(), INTERVAL 30 DAY)";
}

if($filter_galeri > 0) {
    $where[] = "k.id_galeri = ?";
    $params[] = $filter_galeri;
    $types .= 'i';
}

if(!empty($search)) {
    $where[] = "(k.nama LIKE ? OR k.komentar LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}

$where_clause = '';
if(!empty($where)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where);
}

// ================== GET ALL COMMENTS ==================
// Count total comments
$count_query = "SELECT COUNT(*) as total FROM komentar k $where_clause";
if(!empty($params)) {
    $stmt = mysqli_prepare($conn, $count_query);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $count_result = mysqli_stmt_get_result($stmt);
    $total_comments = mysqli_fetch_assoc($count_result)['total'];
    mysqli_stmt_close($stmt);
} else {
    $count_result = mysqli_query($conn, $count_query);
    $total_comments = mysqli_fetch_assoc($count_result)['total'];
}

// Pagination
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$total_pages = ceil($total_comments / $limit);

// Main query with pagination
$query = "SELECT k.*, g.judul as galeri_judul, g.foto as galeri_foto
          FROM komentar k 
          LEFT JOIN galeri g ON k.id_galeri = g.id_galeri 
          $where_clause 
          ORDER BY k.id_komentar DESC 
          LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Get recent comments for stats
$recent_comments = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM komentar WHERE $time_column >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
));

// Get top commenters
$top_commenters = mysqli_query($conn, 
    "SELECT nama, COUNT(*) as count 
     FROM komentar 
     GROUP BY nama 
     ORDER BY count DESC 
     LIMIT 5"
);

// Get all galleries for filter
$galleries = mysqli_query($conn, "SELECT id_galeri, judul FROM galeri ORDER BY judul ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Diskusi | REIL Admin</title>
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

        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            background: rgba(0, 212, 255, 0.1);
            border-radius: var(--border-radius-full);
            color: var(--accent);
            font-weight: 600;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        /* ==================== ALERTS ==================== */
        .alert-REIL {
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

        /* ==================== STATS CARDS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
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
            font-weight: 500;
        }

        /* ==================== FILTER CARD ==================== */
        .filter-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .filter-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .filter-title i {
            color: var(--accent);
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
            width: 100%;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.3);
        }

        /* ==================== BULK ACTIONS ==================== */
        .bulk-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius-md);
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .select-all {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .comment-checkbox {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid var(--border-color);
            background: rgba(255, 255, 255, 0.05);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .comment-checkbox:checked {
            background: var(--accent);
            border-color: var(--accent);
        }

        .bulk-actions .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: var(--border-radius-md);
            width: 180px;
        }

        .btn-apply {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-apply:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* ==================== TABLE CONTAINER ==================== */
        .table-container {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            border: 1px solid var(--border-color);
            margin-bottom: 2.5rem;
            overflow: hidden;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            padding: 1.5rem;
            margin: 0;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }

        .section-title i {
            color: var(--accent);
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
        .gallery-thumbnail {
            width: 60px;
            height: 60px;
            border-radius: var(--border-radius-md);
            object-fit: cover;
            border: 2px solid var(--border-color);
        }

        .gallery-thumbnail.bg-light {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
        }

        /* Comment Content */
        .comment-author {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .comment-text {
            color: var(--text-secondary);
            line-height: 1.5;
            max-height: 60px;
            overflow: hidden;
            position: relative;
        }

        .comment-text::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 30%;
            height: 20px;
            background: linear-gradient(to right, transparent, var(--card-bg));
        }

        .comment-gallery a {
            color: var(--accent);
            text-decoration: none;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .comment-gallery a:hover {
            color: var(--accent-light);
        }

        .comment-time {
            font-size: 0.875rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            text-decoration: none;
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

        /* ==================== TOP COMMENTERS ==================== */
        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .insights-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .insights-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .insights-title i {
            color: var(--accent);
        }

        .commenter-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .commenter-item:last-child {
            border-bottom: none;
        }

        .commenter-name {
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .commenter-name i {
            color: var(--accent);
            width: 20px;
        }

        .commenter-count {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            padding: 0.25rem 0.75rem;
            border-radius: var(--border-radius-full);
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid rgba(0, 212, 255, 0.2);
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
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .bulk-actions {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .insights-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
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
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .stat-number {
                font-size: 2rem;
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
                    <a class="nav-link" href="kategori.php">
                        <i class="fas fa-layer-group"></i>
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
                    <a class="nav-link active" href="komentar.php">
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
                    <i class="fas fa-comment-dots me-2"></i>Manajemen Diskusi
                </h1>
                <p class="page-subtitle">Kelola seluruh diskusi dan tanggapan komunitas</p>
            </div>
            
            <span class="stats-badge">
                <i class="fas fa-message me-2"></i>
                <?= $total_comments ?> Diskusi
            </span>
        </div>
        
        <!-- Success/Error Messages -->
        <?php if(isset($success_message)): ?>
            <div class="alert-REIL alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Sukses!</strong> <?= $success_message ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if(isset($errors['bulk'])): ?>
            <div class="alert-REIL alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Perhatian!</strong> <?= $errors['bulk'] ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-message"></i>
                </div>
                <div class="stat-number"><?= $total_comments ?></div>
                <div class="stat-label">Total Diskusi</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="stat-number"><?= $recent_comments['count'] ?></div>
                <div class="stat-label">7 Hari Terakhir</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stat-number">
                    <?php 
                    $unique_galleries = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(DISTINCT id_galeri) as count FROM komentar"
                    ))['count'];
                    echo $unique_galleries;
                    ?>
                </div>
                <div class="stat-label">Karya Didiskusikan</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">
                    <?php 
                    $unique_users = mysqli_fetch_assoc(mysqli_query($conn, 
                        "SELECT COUNT(DISTINCT nama) as count FROM komentar"
                    ))['count'];
                    echo $unique_users;
                    ?>
                </div>
                <div class="stat-label">Partisipan Aktif</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-card">
            <h4 class="filter-title">
                <i class="fas fa-filter"></i>Filter Diskusi
            </h4>
            
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Periode</label>
                    <select name="status" class="form-control-REIL">
                        <option value="all" <?= $filter_status == 'all' ? 'selected' : '' ?>>Semua Diskusi</option>
                        <option value="recent" <?= $filter_status == 'recent' ? 'selected' : '' ?>>7 Hari Terakhir</option>
                        <option value="old" <?= $filter_status == 'old' ? 'selected' : '' ?>>Lebih dari 30 Hari</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Karya Visual</label>
                    <select name="galeri" class="form-control-REIL">
                        <option value="0">Semua Karya</option>
                        <?php while($gallery = mysqli_fetch_assoc($galleries)): ?>
                        <option value="<?= $gallery['id_galeri'] ?>" <?= $filter_galeri == $gallery['id_galeri'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($gallery['judul']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Pencarian</label>
                    <input type="text" 
                           name="search" 
                           class="form-control-REIL" 
                           placeholder="Cari berdasarkan nama atau isi diskusi..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Bulk Actions Form -->
        <form method="POST" id="bulkForm">
            <div class="bulk-actions">
                </div>
            
            <!-- Comments Table -->
            <div class="table-container">
                <h3 class="section-title">
                    <i class="fas fa-list"></i>Daftar Diskusi
                </h3>
                
                <div class="table-responsive">
                    <table class="table-REIL">
                        <thead>
                            <tr>
                                <th width="50" class="text-center">
                                </th>
                                <th width="80">Preview</th>
                                <th>Diskusi</th>
                                <th width="150">Karya</th>
                                <th width="150">Waktu</th>
                                <th width="100" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): 
                                while($comment = mysqli_fetch_assoc($result)): 
                                    $time_value = $comment[$time_column] ?? $comment['tanggal'] ?? $comment['created_at'] ?? '';
                                    $time_display = $time_value ? date('d M Y H:i', strtotime($time_value)) : '-';
                            ?>
                            <tr>
                                <td class="text-center" data-label="#">
                                    <input type="checkbox" 
                                           name="selected_comments[]" 
                                           value="<?= $comment['id_komentar'] ?>" 
                                           class="comment-checkbox comment-select">
                                </td>
                                <td data-label="Preview">
                                    <?php if($comment['galeri_foto']): ?>
                                    <img src="../uploads/<?= htmlspecialchars($comment['galeri_foto']) ?>" 
                                         class="gallery-thumbnail" 
                                         alt="Thumbnail">
                                    <?php else: ?>
                                    <div class="gallery-thumbnail bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-cube text-muted"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Diskusi">
                                    <div class="comment-author">
                                        <i class="fas fa-user"></i>
                                        <?= htmlspecialchars($comment['nama']) ?>
                                    </div>
                                    <div class="comment-text">
                                        <?= nl2br(htmlspecialchars($comment['komentar'])) ?>
                                    </div>
                                </td>
                                <td data-label="Karya">
                                    <div class="comment-gallery">
                                        <?php if($comment['galeri_judul']): ?>
                                        <a href="../index.php?view=<?= $comment['id_galeri'] ?>" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                            <?= htmlspecialchars($comment['galeri_judul']) ?>
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted">Karya dihapus</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td data-label="Waktu">
                                    <div class="comment-time">
                                        <i class="far fa-clock"></i>
                                        <?= $time_display ?>
                                    </div>
                                </td>
                                <td class="text-center" data-label="Aksi">
                                    <div class="d-flex justify-content-center">
                                        <a href="../index.php?view=<?= $comment['id_galeri'] ?>" 
                                           class="btn-action btn-view me-1"
                                           target="_blank"
                                           title="Lihat di Portal">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="komentar.php?hapus=<?= $comment['id_komentar'] ?>" 
                                           class="btn-action btn-delete"
                                           onclick="return confirmDelete('<?= addslashes($comment['nama']) ?>')"
                                           title="Hapus Diskusi">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-comment-slash"></i>
                                        </div>
                                        <h4>Tidak Ada Diskusi</h4>
                                        <p class="text-muted">
                                            <?php if($filter_status != 'all' || $filter_galeri > 0 || !empty($search)): ?>
                                            Tidak ada diskusi yang sesuai dengan filter.
                                            <?php else: ?>
                                            Belum ada diskusi dari komunitas.
                                            <?php endif; ?>
                                        </p>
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
                        Menampilkan <?= ($offset + 1) ?> - <?= min($offset + $limit, $total_comments) ?> dari <?= $total_comments ?> diskusi
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </form>
        
        <!-- Insights Grid -->
        <div class="insights-grid">
            <div class="insights-card">
                <h4 class="insights-title">
                    <i class="fas fa-trophy"></i>Top 5 Partisipan
                </h4>
                
                <?php if(mysqli_num_rows($top_commenters) > 0): ?>
                    <?php while($commenter = mysqli_fetch_assoc($top_commenters)): ?>
                    <div class="commenter-item">
                        <div class="commenter-name">
                            <i class="fas fa-user"></i>
                            <?= htmlspecialchars($commenter['nama']) ?>
                        </div>
                        <span class="commenter-count">
                            <?= $commenter['count'] ?> diskusi
                        </span>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state py-3">
                        <i class="fas fa-user-friends fa-2x mb-3" style="color: var(--accent);"></i>
                        <p class="text-muted">Belum ada data partisipan</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="insights-card">
                <h4 class="insights-title">
                    <i class="fas fa-chart-network"></i>Statistik 7 Hari
                </h4>
                
                <?php
                // Get comments per day for last 7 days
                $stats_query = mysqli_query($conn, 
                    "SELECT DATE($time_column) as date, COUNT(*) as count 
                     FROM komentar 
                     WHERE $time_column >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                     GROUP BY DATE($time_column) 
                     ORDER BY date DESC"
                );
                
                if(mysqli_num_rows($stats_query) > 0):
                ?>
                    <?php while($stat = mysqli_fetch_assoc($stats_query)): ?>
                    <div class="commenter-item">
                        <div class="commenter-name">
                            <i class="far fa-calendar"></i>
                            <?= date('d M', strtotime($stat['date'])) ?>
                        </div>
                        <span class="commenter-count">
                            <?= $stat['count'] ?> diskusi
                        </span>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state py-3">
                        <i class="fas fa-chart-line fa-2x mb-3" style="color: var(--accent);"></i>
                        <p class="text-muted">Belum ada data statistik</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Bulk selection
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const selectAllTable = document.getElementById('selectAllTable');
            const commentSelects = document.querySelectorAll('.comment-select');
            
            function updateSelectAll() {
                const allChecked = Array.from(commentSelects).every(cb => cb.checked);
                selectAll.checked = allChecked;
                selectAllTable.checked = allChecked;
            }
            
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    const isChecked = this.checked;
                    commentSelects.forEach(cb => cb.checked = isChecked);
                    if (selectAllTable) selectAllTable.checked = isChecked;
                });
            }
            
            if (selectAllTable) {
                selectAllTable.addEventListener('change', function() {
                    const isChecked = this.checked;
                    commentSelects.forEach(cb => cb.checked = isChecked);
                    if (selectAll) selectAll.checked = isChecked;
                });
            }
            
            commentSelects.forEach(cb => {
                cb.addEventListener('change', updateSelectAll);
            });
            
            // Bulk form submission
            const bulkForm = document.getElementById('bulkForm');
            if (bulkForm) {
                bulkForm.addEventListener('submit', function(e) {
                    const selectedCount = document.querySelectorAll('.comment-select:checked').length;
                    const action = this.querySelector('select[name="bulk_action"]').value;
                    
                    if (selectedCount === 0) {
                        e.preventDefault();
                        alert('Pilih setidaknya satu diskusi untuk melanjutkan.');
                        return;
                    }
                    
                    if (!action) {
                        e.preventDefault();
                        alert('Pilih aksi yang ingin diterapkan.');
                        return;
                    }
                    
                    if (action === 'delete') {
                        if (!confirm(`Apakah Anda yakin ingin menghapus ${selectedCount} diskusi?`)) {
                            e.preventDefault();
                            return;
                        }
                    }
                });
            }
            
            // Confirm single delete
            window.confirmDelete = function(name = '') {
                const message = name 
                    ? `Apakah Anda yakin ingin menghapus diskusi dari "${name}"?`
                    : 'Apakah Anda yakin ingin menghapus diskusi ini?';
                
                return confirm(message);
            }
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Expand comment text on click
            document.querySelectorAll('.comment-text').forEach(text => {
                text.addEventListener('click', function() {
                    if (this.style.maxHeight === '60px') {
                        this.style.maxHeight = 'none';
                        this.style.overflow = 'visible';
                        this.style.pointerEvents = 'none';
                        this.classList.add('expanded');
                    }
                });
            });
            
            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl + A to select all
                if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
                    e.preventDefault();
                    const allChecked = !selectAll.checked;
                    selectAll.checked = allChecked;
                    selectAllTable.checked = allChecked;
                    commentSelects.forEach(cb => cb.checked = allChecked);
                }
                
                // Delete key to delete selected
                if (e.key === 'Delete') {
                    const selected = document.querySelectorAll('.comment-select:checked');
                    if (selected.length > 0) {
                        if (confirm(`Hapus ${selected.length} diskusi yang dipilih?`)) {
                            // You could implement AJAX delete here
                            console.log('Deleting selected comments...');
                        }
                    }
                }
            });
            
            // Hover effects for table rows
            document.querySelectorAll('.table-REIL tbody tr').forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
            
            // Thumbnail click to preview gallery
            document.querySelectorAll('.gallery-thumbnail').forEach(thumb => {
                thumb.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (this.closest('a')) return;
                    
                    const galleryLink = this.closest('tr').querySelector('.comment-gallery a');
                    if (galleryLink) {
                        window.open(galleryLink.href, '_blank');
                    }
                });
            });
        });
    </script>
</body>
</html>