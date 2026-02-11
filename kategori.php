<?php
session_start();
include "config.php";

// Set base URL
$base_url = '/'; // Sesuaikan dengan struktur folder Anda

// Ambil ID kategori
$id_kategori = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query kategori
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = '$id_kategori'");
$kategori = mysqli_fetch_assoc($kategori_query);

if (!$kategori) {
    echo "<script>alert('Kategori tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

// Query karya berdasarkan kategori
$query = "SELECT galeri.*, kategori.nama_kategori 
          FROM galeri 
          LEFT JOIN kategori ON galeri.id_kategori = kategori.id_kategori 
          WHERE galeri.id_kategori = '$id_kategori' 
          ORDER BY id_galeri DESC";
$result = mysqli_query($conn, $query);

// Tentukan base URL otomatis
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$folder = dirname($_SERVER['SCRIPT_NAME']);
$base_url = $protocol . "://" . $host . $folder . "/";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kategori <?= htmlspecialchars($kategori['nama_kategori']) ?> | REIL Gallery</title>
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
        overflow-x: hidden;
        min-height: 100vh;
        position: relative;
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
        font-size: 4rem;
        background: linear-gradient(135deg, #00d4ff, #ffffff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        letter-spacing: -0.5px;
    }

    h2 {
        font-size: 2.5rem;
        position: relative;
        display: inline-block;
        margin-bottom: 3rem;
    }

    h2 .title-line {
        display: block;
        width: 60px;
        height: 3px;
        background: var(--gradient-accent);
        margin: 0.5rem auto;
        border-radius: 2px;
    }

    h3 {
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
    }

    p {
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
        font-weight: 300;
    }

    /* ==================== NAVBAR ==================== */
    .navbar-REIL {
        background: rgba(10, 14, 23, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border-color);
        padding: 1rem 0;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .navbar-REIL.scrolled {
        padding: 0.5rem 0;
        background: rgba(10, 14, 23, 0.98);
        box-shadow: var(--shadow-lg);
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 1rem;
        text-decoration: none;
        transition: var(--transition-normal);
    }

    .brand-logo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--accent);
        padding: 2px;
        transition: var(--transition-normal);
        position: relative;
        overflow: hidden;
    }

    .brand-logo::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(0, 212, 255, 0.3), transparent);
        transform: rotate(45deg);
        transition: var(--transition-slow);
    }

    .nav-brand:hover .brand-logo {
        transform: rotate(15deg) scale(1.1);
        border-color: var(--accent-light);
    }

    .nav-brand:hover .brand-logo::after {
        left: 150%;
    }

    .brand-text {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(45deg, #00d4ff, #66e6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    }

    .brand-tagline {
        font-size: 0.75rem;
        color: var(--text-muted);
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: -3px;
    }

    .login-btn {
        background: transparent;
        color: var(--accent);
        padding: 0.75rem 2rem;
        border-radius: var(--border-radius-full);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        border: 2px solid var(--accent);
        position: relative;
        overflow: hidden;
    }

    .login-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(0, 212, 255, 0.2), transparent);
        transition: 0.5s;
    }

    .login-btn:hover::before {
        left: 100%;
    }

    .login-btn:hover {
        background: rgba(0, 212, 255, 0.1);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
    }

    /* ==================== HERO SECTION ==================== */
    .hero-section {
        padding-top: 140px;
        padding-bottom: 100px;
        position: relative;
        overflow: hidden;
    }

    .hero-container {
        position: relative;
        z-index: 2;
    }

    .hero-title-wrapper {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: var(--accent-light);
        margin-bottom: 2rem;
        display: inline-block;
        padding: 0.75rem 2rem;
        background: rgba(0, 212, 255, 0.1);
        border-radius: var(--border-radius-full);
        border: 1px solid rgba(0, 212, 255, 0.2);
        backdrop-filter: blur(10px);
    }

    .hero-tagline {
        font-size: 1.5rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto 3rem;
        line-height: 1.8;
        font-weight: 300;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 4rem;
        margin-top: 4rem;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
        position: relative;
        min-width: 120px;
    }

    .stat-item::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -2rem;
        transform: translateY(-50%);
        width: 1px;
        height: 40px;
        background: linear-gradient(to bottom, transparent, var(--accent), transparent);
    }

    .stat-item:first-child::before {
        display: none;
    }

    .stat-value {
        display: block;
        font-size: 3rem;
        font-weight: 800;
        background: var(--gradient-accent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }

    /* ==================== CATEGORIES ==================== */
    .section-header {
        text-align: center;
        margin-bottom: 4rem;
        position: relative;
    }

    .section-header h2 {
        display: inline-block;
        margin-bottom: 1rem;
    }

    .section-subtitle {
        color: var(--text-secondary);
        max-width: 500px;
        margin: 0 auto;
        font-weight: 300;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .category-card {
        background: var(--gradient-card);
        border-radius: var(--border-radius-lg);
        padding: 2.5rem 2rem;
        text-decoration: none;
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .category-card::before {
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

    .category-card:hover::before {
        transform: translateX(100%);
    }

    .category-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: var(--accent);
        box-shadow: var(--shadow-xl);
    }

    .category-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-card);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        color: var(--accent);
        border: 2px solid var(--accent);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .category-icon::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--gradient-accent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: rotateY(180deg);
        color: var(--text-primary);
        border-color: transparent;
    }

    .category-card:hover .category-icon::after {
        opacity: 1;
    }

    .category-icon i {
        position: relative;
        z-index: 1;
    }

    .category-name {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--text-primary);
        transition: color 0.3s ease;
    }

    .category-count {
        font-size: 0.875rem;
        color: var(--accent);
        background: rgba(0, 212, 255, 0.1);
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius-full);
        font-weight: 500;
    }

    /* ==================== GALLERY ==================== */
    .gallery-section {
        padding: 5rem 0;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 2.5rem;
        margin-top: 3rem;
    }

    .gallery-item {
        background: var(--gradient-card);
        border-radius: var(--border-radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .gallery-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, transparent, rgba(0, 212, 255, 0.05), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .gallery-item:hover {
        transform: translateY(-10px);
        border-color: var(--accent);
        box-shadow: var(--shadow-xl);
    }

    .gallery-item:hover::before {
        opacity: 1;
    }

    .image-container {
        position: relative;
        overflow: hidden;
        height: 280px;
    }

    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        filter: brightness(0.9);
    }

    .gallery-item:hover .gallery-image {
        transform: scale(1.1);
        filter: brightness(1);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, transparent 40%, rgba(10, 14, 23, 0.95));
        display: flex;
        align-items: flex-end;
        padding: 1.5rem;
        opacity: 1;
    }

    .image-badge {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: rgba(10, 14, 23, 0.9);
        color: var(--accent);
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius-full);
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid var(--accent);
        backdrop-filter: blur(10px);
        letter-spacing: 0.5px;
    }

    .gallery-content {
        padding: 1.5rem;
    }

    .gallery-title {
        font-size: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--text-primary);
    }

    .gallery-title i {
        color: var(--accent);
    }

    .gallery-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .action-btn {
        flex: 1;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: var(--border-radius-md);
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.875rem;
        position: relative;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-primary);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .like-btn {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.3);
    }

    .like-btn:hover {
        background: rgba(239, 68, 68, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.2);
    }

    .like-btn.liked {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border-color: #ef4444;
    }

    .comment-btn {
        background: rgba(0, 212, 255, 0.1);
        color: var(--accent);
        border-color: rgba(0, 212, 255, 0.3);
    }

    .comment-btn:hover {
        background: rgba(0, 212, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 212, 255, 0.2);
    }

    .comment-count {
        background: rgba(0, 212, 255, 0.2);
        padding: 0.25rem 0.5rem;
        border-radius: var(--border-radius-full);
        font-size: 0.75rem;
        font-weight: 700;
        min-width: 24px;
        text-align: center;
    }

    /* ==================== COMMENTS SECTION ==================== */
    .comments-section {
        max-height: 0;
        overflow: hidden;
        padding: 0 1.5rem;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border-top: 1px solid transparent;
    }

    .comments-section.show {
        max-height: 800px;
        padding: 1.5rem;
        border-top-color: var(--border-color);
    }

    .comment-form {
        background: rgba(255, 255, 255, 0.03);
        padding: 1.5rem;
        border-radius: var(--border-radius-md);
        border: 1px solid var(--border-color);
        margin-bottom: 1.5rem;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(0, 212, 255, 0.2);
        color: var(--text-primary);
        padding: 0.75rem 1rem;
        border-radius: var(--border-radius-md);
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        color: var(--text-primary);
        outline: none;
    }

    .form-control::placeholder {
        color: var(--text-muted);
    }

    .submit-btn {
        background: var(--gradient-accent);
        color: var(--primary);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--border-radius-md);
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
        font-family: 'Space Grotesk', sans-serif;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 212, 255, 0.4);
    }

    .comments-list {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 0.5rem;
    }

    .comments-list::-webkit-scrollbar {
        width: 6px;
    }

    .comments-list::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
    }

    .comments-list::-webkit-scrollbar-thumb {
        background: var(--accent);
        border-radius: 3px;
    }

    .comment-item {
        background: rgba(255, 255, 255, 0.03);
        padding: 1.25rem;
        border-radius: var(--border-radius-md);
        margin-bottom: 1rem;
        border-left: 3px solid var(--accent);
        transition: all 0.3s ease;
    }

    .comment-item:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateX(5px);
    }

    .comment-author {
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .comment-author i {
        color: var(--accent);
    }

    .comment-text {
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
        line-height: 1.6;
        font-weight: 300;
    }

    .comment-time {
        font-size: 0.75rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* ==================== FOOTER ==================== */
    .footer {
        background: rgba(10, 14, 23, 0.95);
        padding: 4rem 0 2rem;
        margin-top: 5rem;
        border-top: 1px solid var(--border-color);
        position: relative;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--accent), transparent);
    }

    .footer-logo {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(45deg, #00d4ff, #66e6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .footer-description {
        color: var(--text-secondary);
        margin-bottom: 2rem;
        font-weight: 300;
        line-height: 1.8;
    }

    .social-icons {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .social-icon {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-primary);
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        position: relative;
        overflow: hidden;
    }

    .social-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--gradient-accent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .social-icon:hover::before {
        opacity: 1;
    }

    .social-icon i {
        position: relative;
        z-index: 1;
        transition: color 0.3s ease;
    }

    .social-icon:hover i {
        color: var(--primary);
    }

    .footer-title {
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--text-primary);
        font-weight: 600;
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: var(--text-secondary);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        font-weight: 300;
    }

    .footer-links a:hover {
        color: var(--accent);
        padding-left: 5px;
    }

    .footer-links a i {
        width: 16px;
        text-align: center;
        color: var(--accent);
    }

    .copyright {
        text-align: center;
        padding-top: 3rem;
        margin-top: 3rem;
        border-top: 1px solid var(--border-color);
        color: var(--text-muted);
        font-size: 0.875rem;
        font-weight: 300;
    }

    .copyright i {
        color: var(--accent);
        margin: 0 0.25rem;
    }

    /* ==================== UTILITIES ==================== */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .text-center {
        text-align: center;
    }

    .mb-0 {
        margin-bottom: 0 !important;
    }

    /* ==================== ANIMATIONS ==================== */
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(10deg); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .floating {
        animation: float 6s ease-in-out infinite;
    }

    .animate-pulse {
        animation: pulse 2s ease-in-out infinite;
    }

    .animate-slide-up {
        animation: slideUp 0.6s ease-out;
    }

    .animate-fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    /* Grid animations */
    .gallery-item:nth-child(1) { animation-delay: 0.1s; }
    .gallery-item:nth-child(2) { animation-delay: 0.2s; }
    .gallery-item:nth-child(3) { animation-delay: 0.3s; }
    .gallery-item:nth-child(4) { animation-delay: 0.4s; }
    .gallery-item:nth-child(5) { animation-delay: 0.5s; }
    .gallery-item:nth-child(6) { animation-delay: 0.6s; }
    .gallery-item:nth-child(7) { animation-delay: 0.7s; }
    .gallery-item:nth-child(8) { animation-delay: 0.8s; }
    .gallery-item:nth-child(9) { animation-delay: 0.9s; }

    .category-card:nth-child(1) { animation-delay: 0.1s; }
    .category-card:nth-child(2) { animation-delay: 0.2s; }
    .category-card:nth-child(3) { animation-delay: 0.3s; }
    .category-card:nth-child(4) { animation-delay: 0.4s; }
    .category-card:nth-child(5) { animation-delay: 0.5s; }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1024px) {
        h1 {
            font-size: 3rem;
        }
        
        h2 {
            font-size: 2rem;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }
        
        .category-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .hero-section {
            padding-top: 120px;
            padding-bottom: 60px;
        }
        
        h1 {
            font-size: 2.5rem;
        }
        
        h2 {
            font-size: 1.75rem;
            margin-bottom: 2rem;
        }
        
        .hero-stats {
            gap: 2rem;
        }
        
        .stat-item::before {
            display: none;
        }
        
        .gallery-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .category-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        .gallery-actions {
            flex-direction: column;
        }
        
        .footer {
            padding: 3rem 0 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 1rem;
        }
        
        h1 {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1rem;
            padding: 0.5rem 1.5rem;
        }
        
        .stat-value {
            font-size: 2rem;
        }
        
        .category-grid {
            grid-template-columns: 1fr;
        }
        
        .brand-text {
            font-size: 1.25rem;
        }
        
        .login-btn {
            padding: 0.5rem 1.5rem;
            font-size: 0.875rem;
        }
        
        .image-container {
            height: 220px;
        }
    }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-REIL">
  <div class="container">
    <a class="nav-brand" href="index.php">
      <img src="png/logo.gif" alt="REIL Logo" class="brand-logo">
      <div>
        <div class="brand-text">REIL</div>
        <div class="brand-tagline">GALLERY</div>
      </div>
    </a>
    <div class="ms-auto">
      <a href="login.php" class="login-btn">
        <i class="fas fa-user-circle me-2"></i>Admin Panel
      </a>
    </div>
  </div>
</nav>

<!-- Breadcrumb -->
<section class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">
          <i class="fas fa-hashtag"></i> <?= htmlspecialchars($kategori['nama_kategori']) ?>
        </li>
      </ol>
    </nav>
  </div>
</section>

<!-- Kategori Header -->
<section class="hero-section">
  <div class="container">
    <div class="hero-title-wrapper animate-fade-in">
      <div class="hero-subtitle animate-slide-up">
        <i class="fas fa-filter me-2"></i>Kategori
      </div>
      <h1 class="hero-title"><?= htmlspecialchars($kategori['nama_kategori']) ?></h1>
      <p class="hero-tagline">
        Jelajahi koleksi eksklusif dalam kategori <?= htmlspecialchars($kategori['nama_kategori']) ?>
      </p>
    </div>
    
    <?php 
    $total_karya = mysqli_num_rows($result);
    ?>
    <div class="hero-stats">
      <div class="stat-item">
        <span class="stat-value"><?= $total_karya ?></span>
        <span class="stat-label">Total Karya</span>
      </div>
      <div class="stat-item">
        <span class="stat-value"><?= date('Y') ?></span>
        <span class="stat-label">Tahun</span>
      </div>
      <div class="stat-item">
        <span class="stat-value">∞</span>
        <span class="stat-label">Inspirasi</span>
      </div>
    </div>
  </div>
</section>

<!-- ================= KATEGORI ================= -->
<section class="category-section">
  <div class="container">
    <div class="section-header">
      <h2>Galeri Kategori</h2>
      <div class="title-line"></div>
      <p class="section-subtitle">
        Telusuri koleksi melalui berbagai kategori visual yang telah kami kurasi
      </p>
    </div>
    <div class="mx-auto p-2" style="width: 200px;">
        Centered element
        </div>
    <div class="category-grid">
      <?php
      $kat = mysqli_query($conn,"SELECT * FROM kategori ORDER BY nama_kategori ASC");
      while($k = mysqli_fetch_assoc($kat)){ 
        $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM galeri WHERE id_kategori='".$k['id_kategori']."'");
        $count_data = mysqli_fetch_assoc($count_query);
        $total_items = $count_data['total'] ?: '0';
      ?>
        <a href="kategori.php?id=<?= $k['id_kategori']; ?>" class="category-card animate-slide-up">
          <div class="category-icon">
            <i class="fas fa-palette"></i>
          </div>
          <div class="category-name"><?= $k['nama_kategori']; ?></div>
          <div class="category-count"><?= $total_items ?> karya</div>
        </a>
      <?php } ?>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section">
  <div class="container">
    <?php if($total_karya > 0): ?>
      <div class="gallery-grid">
        <?php while($d = mysqli_fetch_assoc($result)): 
          $like_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM like_galeri WHERE id_galeri='".$d['id_galeri']."'");
          $like_data = mysqli_fetch_assoc($like_query);
          $jumlahLike = $like_data['total'];
          
          $comment_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_galeri='".$d['id_galeri']."'");
          $comment_data = mysqli_fetch_assoc($comment_query);
          $jumlahKomentar = $comment_data['total'];
          
          $user_ip = $_SERVER['REMOTE_ADDR'];
          $check_like = mysqli_query($conn, "SELECT * FROM like_galeri WHERE id_galeri='".$d['id_galeri']."' AND ip_address='$user_ip'");
          $isLiked = mysqli_num_rows($check_like) > 0;
          $icon_class = $isLiked ? 'fas' : 'far';
          $like_class = $isLiked ? 'liked' : '';
        ?>
          <div class="gallery-item animate-slide-up">
            <div class="image-container">
              <img src="uploads/<?= $d['foto']; ?>" class="gallery-image" alt="<?= htmlspecialchars($d['judul']); ?>">
              <div class="image-overlay"></div>
              <div class="image-badge">
                <i class="fas fa-hashtag me-1"></i><?= $d['nama_kategori']; ?>
              </div>
            </div>
            
            <div class="gallery-content">
              <h5 class="gallery-title">
                <i class="fas fa-expand-alt"></i><?= htmlspecialchars($d['judul']); ?>
              </h5>
              
              <div class="gallery-actions">
                <form method="post" class="d-inline">
                  <input type="hidden" name="like_id" value="<?= $d['id_galeri'] ?>">
                  <button type="submit" class="action-btn like-btn <?= $like_class ?>">
                    <i class="<?= $icon_class ?> fa-heart me-2"></i>Apresiasi 
                    <span class="ms-1">(<?= $jumlahLike ?>)</span>
                  </button>
                </form>
                
                <button class="action-btn comment-btn comment-toggler" data-id="<?= $d['id_galeri'] ?>">
                  <i class="fas fa-message me-2"></i>Diskusi
                  <span class="comment-count"><?= $jumlahKomentar ?></span>
                </button>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="text-center py-5">
        <div class="no-results">
          <i class="fas fa-palette fa-4x mb-4"></i>
          <h3 class="mb-3">Belum ada karya dalam kategori ini</h3>
          <p class="text-muted mb-4">Kategori <?= htmlspecialchars($kategori['nama_kategori']) ?> masih menunggu kontribusi pertama</p>
          <a href="index.php" class="login-btn">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-5 mb-lg-0">
        <h3 class="footer-logo">
          <i class="fas fa-cube me-2"></i>VISUAL REIL
        </h3>
        <p class="footer-description">
          Platform galeri digital yang menghubungkan kreator dengan penikmat seni visual. 
          Sebuah ruang untuk eksplorasi, apresiasi, dan inspirasi tanpa batas.
        </p>
        <div class="social-icons">
          <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-behance"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-dribbble"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-artstation"></i></a>
        </div>
      </div>
      
      <div class="col-lg-4 mb-5 mb-lg-0">
        <h4 class="footer-title">Navigasi</h4>
        <ul class="footer-links">
          <li><a href="index.php"><i class="fas fa-compass"></i>Beranda</a></li>
          <li><a href="#"><i class="fas fa-chart-line"></i>Trending</a></li>
          <li><a href="#"><i class="fas fa-crown"></i>Karya Unggulan</a></li>
          <li><a href="#"><i class="fas fa-calendar-star"></i>Event Khusus</a></li>
          <li><a href="login.php"><i class="fas fa-terminal"></i>Panel Admin</a></li>
        </ul>
      </div>
      
      <div class="col-lg-4">
        <h4 class="footer-title">Kontak & Dukungan</h4>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-graduation-cap"></i>SMK TI DWIGUNA</a></li>
          <li><a href="#"><i class="fas fa-envelope-open-text"></i>Farelkhece090@gmail.com</a></li>
          <li><a href="#"><i class="fas fa-headset"></i>Support Center</a></li>
          <li><a href="#"><i class="fas fa-map-marked-alt"></i>Jakarta Digital Hub</a></li>
        </ul>
      </div>
    </div>
    
    <div class="copyright">
      <p class="mb-0">
        <i class="fas fa-copyright"></i> <?= date("Y"); ?> 
        VISUAL REIL GALLERY — Powered by <i class="fas fa-bolt"></i> SMK TI DWIGUNA
      </p>
      <small>Where creativity meets technology</small>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Copy JavaScript dari index.php di sini
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-REIL');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Comment toggle
document.querySelectorAll('.comment-toggler').forEach(button => {
    button.addEventListener('click', function() {
        const galleryId = this.getAttribute('data-id');
        const commentSection = document.getElementById('comments-' + galleryId);
        if (commentSection) {
            commentSection.classList.toggle('show');
            const icon = this.querySelector('i');
            if (commentSection.classList.contains('show')) {
                icon.className = 'fas fa-message-slash me-2';
                this.style.background = 'rgba(0, 212, 255, 0.3)';
            } else {
                icon.className = 'fas fa-message me-2';
                this.style.background = '';
            }
        }
    });
// Filter kategori
document.querySelectorAll('.filter-category').forEach(button => {
    button.addEventListener('click', function() {
        const categoryId = this.getAttribute('data-category');
        filterByCategory(categoryId);
    });
});

function filterByCategory(categoryId) {
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        const itemCategory = item.getAttribute('data-category');
        
        if (categoryId === 'all' || itemCategory === categoryId) {
            item.style.display = 'block';
            setTimeout(() => {
                item.classList.remove('hidden');
                item.classList.add('filtered');
            }, 10);
        } else {
            item.classList.remove('filtered');
            item.classList.add('hidden');
        }
    });
    
    // Update URL tanpa reload
    history.pushState({}, '', `?category=${categoryId}`);
}
});
</script>
</body>
</html>