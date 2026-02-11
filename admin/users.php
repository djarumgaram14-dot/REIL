<?php 
session_start();
include "../config.php";

// Cek login dan role (hanya admin dan superadmin yang bisa akses)
if(!isset($_SESSION['username']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin')) {
    header("location:../login.php");
    exit;
}

$username = $_SESSION['username'];
$current_user_role = $_SESSION['role'];

// Check if additional columns exist
$check_email = mysqli_query($conn, "SHOW COLUMNS FROM admin LIKE 'email'");
$email_column_exists = mysqli_num_rows($check_email) > 0;

$check_last_login = mysqli_query($conn, "SHOW COLUMNS FROM admin LIKE 'last_login'");
$last_login_exists = mysqli_num_rows($check_last_login) > 0;

$check_created = mysqli_query($conn, "SHOW COLUMNS FROM admin LIKE 'created_at'");
$created_at_exists = mysqli_num_rows($check_created) > 0;

// ================== HANDLE ADD USER ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $username_input = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $email = $email_column_exists ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
    
    // Validation
    $errors = [];
    
    if(empty($username_input)) {
        $errors['username'] = 'Username wajib diisi';
    } elseif(strlen($username_input) < 3) {
        $errors['username'] = 'Username minimal 3 karakter';
    } elseif(strlen($username_input) > 50) {
        $errors['username'] = 'Username maksimal 50 karakter';
    }
    
    if(empty($password)) {
        $errors['password'] = 'Password wajib diisi';
    } elseif(strlen($password) < 6) {
        $errors['password'] = 'Password minimal 6 karakter';
    } elseif($password !== $confirm_password) {
        $errors['confirm_password'] = 'Konfirmasi password tidak cocok';
    }
    
    if($email_column_exists && !empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    }
    
    // Check if username already exists
    $check_query = "SELECT COUNT(*) as count FROM admin WHERE username = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "s", $username_input);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    if($row['count'] > 0) {
        $errors['username'] = 'Username sudah digunakan';
    }
    mysqli_stmt_close($stmt);
    
    // Insert to database if no errors
    if(empty($errors)) {
        // Build dynamic query based on available columns
        $columns = ['username', 'password', 'role'];
        $values = [$username_input, $password, $role];
        $placeholders = ['?', '?', '?'];
        $types = 'sss';
        
        if($email_column_exists && !empty($email)) {
            $columns[] = 'email';
            $values[] = $email;
            $placeholders[] = '?';
            $types .= 's';
        }
        
        if($created_at_exists) {
            $columns[] = 'created_at';
            $values[] = date('Y-m-d H:i:s');
            $placeholders[] = '?';
            $types .= 's';
        }
        
        // Prepare and execute query
        $query = "INSERT INTO admin (" . implode(', ', $columns) . ") 
                  VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, $types, ...$values);
        
        if(mysqli_stmt_execute($stmt)) {
            $success_message = "✅ User <strong>'$username_input'</strong> berhasil ditambahkan!";
        } else {
            $errors['database'] = 'Gagal menyimpan ke database: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== HANDLE EDIT USER ==================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $user_id = intval($_POST['user_id']);
    $username_input = mysqli_real_escape_string($conn, trim($_POST['username']));
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $email = $email_column_exists ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
    
    // Check if password is being changed
    $update_password = !empty($_POST['password']);
    
    // Validation
    $errors = [];
    
    if(empty($username_input)) {
        $errors['username'] = 'Username wajib diisi';
    }
    
    if($update_password) {
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
        
        if(strlen($password) < 6) {
            $errors['password'] = 'Password minimal 6 karakter';
        } elseif($password !== $confirm_password) {
            $errors['confirm_password'] = 'Konfirmasi password tidak cocok';
        }
    }
    
    if($email_column_exists && !empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    }
    
    // Check if username already exists (excluding current user)
    $check_query = "SELECT COUNT(*) as count FROM admin WHERE username = ? AND id_admin != ?";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "si", $username_input, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    if($row['count'] > 0) {
        $errors['username'] = 'Username sudah digunakan';
    }
    mysqli_stmt_close($stmt);
    
    // Update if no errors
    if(empty($errors)) {
        // Build dynamic update query
        $update_fields = ["username = ?", "role = ?"];
        $values = [$username_input, $role];
        $types = "ss";
        
        if($update_password) {
            $update_fields[] = "password = ?";
            $values[] = $password;
            $types .= "s";
        }
        
        if($email_column_exists) {
            $update_fields[] = "email = ?";
            $values[] = $email;
            $types .= "s";
        }
        
        $values[] = $user_id;
        $types .= "i";
        
        $query = "UPDATE admin SET " . implode(', ', $update_fields) . " WHERE id_admin = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, $types, ...$values);
        
        if(mysqli_stmt_execute($stmt)) {
            $success_message = "✅ User <strong>'$username_input'</strong> berhasil diperbarui!";
        } else {
            $errors['database'] = 'Gagal memperbarui user: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// ================== HANDLE DELETE USER ==================
if(isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    
    // Prevent self-deletion
    if($id == $_SESSION['user_id']) {
        $errors['delete'] = 'Anda tidak dapat menghapus akun sendiri';
    } else {
        $delete_query = "DELETE FROM admin WHERE id_admin = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($delete_stmt, "i", $id);
        
        if(mysqli_stmt_execute($delete_stmt)) {
            $success_message = "✅ User berhasil dihapus!";
        } else {
            $errors['database'] = 'Gagal menghapus user: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($delete_stmt);
    }
}

// ================== GET ALL USERS ==================
// Build query based on available columns
$select_fields = "id_admin, username, role";
if($email_column_exists) $select_fields .= ", email";
if($last_login_exists) $select_fields .= ", last_login";
if($created_at_exists) $select_fields .= ", created_at";

$query = "SELECT $select_fields FROM admin ORDER BY 
          CASE 
            WHEN role = 'superadmin' THEN 1
            WHEN role = 'admin' THEN 2
            ELSE 3
          END, username ASC";
          
$result = mysqli_query($conn, $query);
$total_users = mysqli_num_rows($result);
mysqli_data_seek($result, 0); // Reset pointer

// Get role counts
$role_counts = [
    'superadmin' => 0,
    'admin' => 0,
    'user' => 0
];

$count_query = mysqli_query($conn, "SELECT role, COUNT(*) as count FROM admin GROUP BY role");
while($row = mysqli_fetch_assoc($count_query)) {
    $role_counts[$row['role']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - REIL Admin Panel</title>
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

        /* ==================== STATS CARDS ==================== */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--gradient-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: var(--shadow-lg);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-accent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .stat-icon.superadmin {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        .stat-icon.admin {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .stat-icon.user {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            font-family: 'Space Grotesk', sans-serif;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        /* ==================== FORM CARD ==================== */
        .form-card {
            background: var(--gradient-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            color: var(--text-primary);
        }

        .section-title i {
            color: var(--accent);
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: 0.5rem;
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

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-text {
            color: var(--text-muted);
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: #ef4444 !important;
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .form-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn-submit {
            flex: 1;
            background: var(--gradient-accent);
            color: var(--primary);
            border: none;
            padding: 0.875rem 1.5rem;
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
            padding: 0.875rem 1.5rem;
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

        /* ==================== TABLE CONTAINER ==================== */
        .table-container {
            background: var(--gradient-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-md);
        }

        .table-responsive {
            border-radius: var(--border-radius-md);
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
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

        /* ==================== ROLE BADGES ==================== */
        .badge-role {
            padding: 0.25rem 0.75rem;
            border-radius: var(--border-radius-full);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid transparent;
        }

        .badge-superadmin {
            background: linear-gradient(135deg, rgba(240, 147, 251, 0.2), rgba(245, 87, 108, 0.2));
            color: #f093fb;
            border-color: rgba(240, 147, 251, 0.3);
        }

        .badge-admin {
            background: linear-gradient(135deg, rgba(79, 172, 254, 0.2), rgba(0, 242, 254, 0.2));
            color: #4facfe;
            border-color: rgba(79, 172, 254, 0.3);
        }

        .badge-user {
            background: linear-gradient(135deg, rgba(67, 233, 123, 0.2), rgba(56, 249, 215, 0.2));
            color: #43e97b;
            border-color: rgba(67, 233, 123, 0.3);
        }

        /* ==================== ONLINE INDICATOR ==================== */
        .last-login {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .online-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .online-indicator.online {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            box-shadow: 0 0 10px rgba(67, 233, 123, 0.5);
        }

        .online-indicator.offline {
            background: linear-gradient(135deg, #718096, #4a5568);
        }

        /* ==================== ACTION BUTTONS ==================== */
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .btn-edit {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent);
            border-color: rgba(0, 212, 255, 0.2);
        }

        .btn-edit:hover {
            background: rgba(0, 212, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.2);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.2);
        }

        /* ==================== EMPTY STATE ==================== */
        .empty-state {
            text-align: center;
            padding: 3rem 0;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--accent);
        }

        .empty-state h4 {
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        /* ==================== MODAL ==================== */
        .modal-content {
            background: var(--gradient-card);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            color: var(--text-primary);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .modal-title {
            color: var(--text-primary);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
        }

        .modal-footer .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        .modal-footer .btn-primary {
            background: var(--gradient-accent);
            border: none;
            color: var(--primary);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .sidebar-REIL {
                width: 250px;
            }
            
            .main-content {
                margin-left: 250px;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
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
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .form-card,
            .table-container {
                padding: 1.5rem;
            }
            
            .form-buttons {
                flex-direction: column;
            }
            
            .table-responsive {
                font-size: 0.875rem;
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
            
            .section-title {
                font-size: 1.25rem;
            }
            
            .stat-card {
                padding: 1.25rem;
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
            <div class="admin-role"><?= ucfirst($current_user_role) ?></div>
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
                        <i class="fas fa-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="users.php">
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
                    <i class="fas fa-users-cog me-2"></i>Manajemen User
                </h1>
                <p class="page-subtitle">Kelola akses dan pengguna sistem REIL</p>
            </div>
            
            <div class="top-navbar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge"><?= $total_users > 0 ? $total_users : '0' ?></span>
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
        
        <!-- Success/Error Messages -->
        <?php if(isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($errors['delete'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $errors['delete'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-user-friends"></i>
                </div>
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Total User</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon superadmin">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stat-number"><?= $role_counts['superadmin'] ?></div>
                <div class="stat-label">Super Admin</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon admin">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number"><?= $role_counts['admin'] ?></div>
                <div class="stat-label">Admin</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-number"><?= $role_counts['user'] ?></div>
                <div class="stat-label">Regular User</div>
            </div>
        </div>
        
        <!-- Add User Form -->
        <div class="form-card">
            <h3 class="section-title">
                <i class="fas fa-user-plus me-2"></i>Tambah User Baru
            </h3>
            
            <form method="post" id="addUserForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" 
                               name="username" 
                               class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" 
                               placeholder="Masukkan username"
                               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                               maxlength="50"
                               required>
                        <?php if(isset($errors['username'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['username'] ?></div>
                        <?php endif; ?>
                        <div class="form-text">Minimal 3 karakter, tanpa spasi</div>
                    </div>
                    
                    <?php if($email_column_exists): ?>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" 
                               name="email" 
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                               placeholder="email@contoh.com"
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        <?php if(isset($errors['email'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" 
                               name="password" 
                               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" 
                               placeholder="Masukkan password"
                               required>
                        <?php if(isset($errors['password'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['password'] ?></div>
                        <?php endif; ?>
                        <div class="form-text">Minimal 6 karakter</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password *</label>
                        <input type="password" 
                               name="confirm_password" 
                               class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" 
                               placeholder="Ulangi password"
                               required>
                        <?php if(isset($errors['confirm_password'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['confirm_password'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role *</label>
                        <select name="role" 
                                class="form-select" 
                                required>
                            <option value="user" <?= (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                            <?php if($current_user_role == 'superadmin'): ?>
                            <option value="superadmin" <?= (isset($_POST['role']) && $_POST['role'] == 'superadmin') ? 'selected' : '' ?>>Super Admin</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" name="tambah" class="btn-submit">
                        <i class="fas fa-user-plus me-2"></i>Tambah User
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-redo me-2"></i>Reset Form
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Users Table -->
        <div class="table-container">
            <h3 class="section-title">
                <i class="fas fa-list me-2"></i>Daftar User
            </h3>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Username</th>
                            <?php if($email_column_exists): ?>
                            <th>Email</th>
                            <?php endif; ?>
                            <th width="120">Role</th>
                            <?php if($last_login_exists): ?>
                            <th width="150">Last Login</th>
                            <?php endif; ?>
                            <?php if($created_at_exists): ?>
                            <th width="120">Dibuat</th>
                            <?php endif; ?>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): 
                            $no = 1;
                            while($user = mysqli_fetch_assoc($result)): 
                                $is_current_user = ($user['id_admin'] == $_SESSION['user_id']);
                                $is_online = false;
                                
                                if($last_login_exists && $user['last_login']) {
                                    $last_login = strtotime($user['last_login']);
                                    $is_online = (time() - $last_login) < 300; // 5 menit
                                }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($user['username']) ?></strong>
                                <?php if($is_current_user): ?>
                                <span class="badge-role badge-admin" style="margin-left: 0.5rem;">Anda</span>
                                <?php endif; ?>
                            </td>
                            
                            <?php if($email_column_exists): ?>
                            <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                            <?php endif; ?>
                            
                            <td>
                                <?php 
                                $role_class = 'badge-user';
                                if($user['role'] == 'admin') $role_class = 'badge-admin';
                                if($user['role'] == 'superadmin') $role_class = 'badge-superadmin';
                                ?>
                                <span class="badge-role <?= $role_class ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            
                            <?php if($last_login_exists): ?>
                            <td>
                                <?php if($user['last_login']): ?>
                                <div class="last-login">
                                    <span class="online-indicator <?= $is_online ? 'online' : 'offline' ?>"></span>
                                    <?= date('d M Y H:i', strtotime($user['last_login'])) ?>
                                </div>
                                <?php else: ?>
                                <span class="text-muted">Belum pernah login</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                            
                            <?php if($created_at_exists): ?>
                            <td>
                                <small class="text-muted">
                                    <?= date('d M Y', strtotime($user['created_at'])) ?>
                                </small>
                            </td>
                            <?php endif; ?>
                            
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <!-- Edit Button (Modal Trigger) -->
                                    <button class="btn-action btn-edit me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editUserModal"
                                            data-id="<?= $user['id_admin'] ?>"
                                            data-username="<?= htmlspecialchars($user['username']) ?>"
                                            data-email="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                            data-role="<?= $user['role'] ?>"
                                            title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <?php if(!$is_current_user): ?>
                                    <a href="users.php?hapus=<?= $user['id_admin'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirmDelete('<?= addslashes($user['username']) ?>')"
                                       title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <span class="btn-action" style="background: rgba(255,255,255,0.05); cursor: not-allowed;" title="Tidak dapat menghapus diri sendiri">
                                        <i class="fas fa-trash"></i>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="<?= ($email_column_exists ? 7 : 6) ?>" class="text-center py-4">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h4>Belum ada user</h4>
                                    <p class="text-muted">Mulai dengan menambahkan user pertama.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" id="editUserForm">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="editUserId">
                        
                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" 
                                   name="username" 
                                   id="editUsername"
                                   class="form-control" 
                                   required>
                        </div>
                        
                        <?php if($email_column_exists): ?>
                        <div class="mb-3">
                            <label class="form-label">Email (Opsional)</label>
                            <input type="email" 
                                   name="email" 
                                   id="editEmail"
                                   class="form-control">
                        </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Role *</label>
                            <select name="role" id="editRole" class="form-select" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                                <?php if($current_user_role == 'superadmin'): ?>
                                <option value="superadmin">Super Admin</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" 
                                   name="password" 
                                   class="form-control"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" 
                                   name="confirm_password" 
                                   class="form-control"
                                   placeholder="Konfirmasi password baru">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Confirm deletion
        function confirmDelete(username) {
            return confirm(`Apakah Anda yakin ingin menghapus user "${username}"?\nTindakan ini tidak dapat dibatalkan.`);
        }

        // Modal data population
        document.addEventListener('DOMContentLoaded', function() {
            const editModal = document.getElementById('editUserModal');
            
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-id');
                const username = button.getAttribute('data-username');
                const email = button.getAttribute('data-email');
                const role = button.getAttribute('data-role');
                
                document.getElementById('editUserId').value = userId;
                document.getElementById('editUsername').value = username;
                document.getElementById('editEmail').value = email;
                document.getElementById('editRole').value = role;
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
                    'Manajemen pengguna • ' + now.toLocaleDateString('id-ID', options);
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

            // Form validation
            const addUserForm = document.getElementById('addUserForm');
            addUserForm.addEventListener('submit', function(e) {
                const password = this.querySelector('input[name="password"]').value;
                const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Password dan konfirmasi password tidak cocok!');
                }
            });

            // Highlight active link
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>