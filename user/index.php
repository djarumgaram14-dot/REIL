<?php 
include "../config.php";
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>REIL Gallery | SMK TI DWIGUNA - User Dashboard</title>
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

    /* ==================== GALLERY ==================== */
    .gallery-section {
        padding: 5rem 0;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .gallery-item {
        background: var(--gradient-card);
        border-radius: var(--border-radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        cursor: pointer;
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
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--text-primary);
    }

    .gallery-title i {
        color: var(--accent);
    }

    .gallery-description {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.5;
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

    .action-btn:hover {
        background: rgba(0, 212, 255, 0.1);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 212, 255, 0.2);
    }

    .view-btn {
        background: rgba(0, 212, 255, 0.1);
        color: var(--accent);
        border-color: rgba(0, 212, 255, 0.3);
    }

    /* ==================== MODAL STYLES ==================== */
    .modal-REIL {
        background: rgba(10, 14, 23, 0.95);
        backdrop-filter: blur(20px);
    }

    .modal-REIL .modal-content {
        background: var(--gradient-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        color: var(--text-primary);
    }

    .modal-REIL .modal-header {
        border-bottom: 1px solid var(--border-color);
        background: rgba(21, 26, 45, 0.9);
    }

    .modal-REIL .modal-body {
        padding: 2rem;
    }

    .modal-REIL .btn-close {
        filter: invert(1) brightness(2);
        opacity: 0.7;
        transition: var(--transition-fast);
    }

    .modal-REIL .btn-close:hover {
        opacity: 1;
        transform: rotate(90deg);
    }

.modal-image-container {
        width: 100%;
        max-height: 500px;
        overflow: hidden;
        border-radius: var(--border-radius-md);
        margin-bottom: 2rem;
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.3);
    }

    .modal-image {
        width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: contain;
        display: block;
    }

    .modal-image:hover {
        transform: scale(1.05);
    }

    .modal-meta {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-secondary);
    }

    .meta-item i {
        color: var(--accent);
    }

    .like-btn-modal {
        background: transparent;
        border: none;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition-fast);
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius-sm);
    }

    .like-btn-modal:hover {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .like-btn-modal.liked {
        color: #ef4444;
    }

    /* ==================== COMMENTS SECTION IN MODAL ==================== */
    .comments-section-modal {
        margin-top: 2rem;
    }

    .comment-form-modal {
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
        max-height: 300px;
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

    .social-icon:hover i {
        color: var(--primary);
    }

    .social-icon i {
        position: relative;
        z-index: 1;
        transition: color 0.3s ease;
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

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1024px) {
        h1 {
            font-size: 3rem;
        }
        
        h2 {
            font-size: 2rem;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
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
        
        .modal-image-container {
            height: 300px;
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
        
        .modal-image-container {
            height: 200px;
        }
        
        .modal-meta {
            flex-direction: column;
            gap: 1rem;
        }
    }
  </style>
</head>
<body>
<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-REIL">
  <div class="container">
    <a class="nav-brand" href="index.php">
      <img src="../png/logo.gif" alt="REIL Logo" class="brand-logo">
      <div>
        <div class="brand-text">REIL</div>
        <div class="brand-tagline">GALLERY</div>
      </div>
    </a>

    <div class="ms-auto">
      <a href="../logout.php" class="login-btn">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
      </a>
    </div>
  </div>
</nav>

<!-- ================= GALERI ================= -->
<section class="gallery-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Koleksi Galeri</h2>
      <div class="title-line"></div>
      <p class="section-subtitle hero-tagline">
        Eksplorasi visual lengkap dari berbagai perspektif kreatif
      </p>
    </div>
    
    <div class="gallery-grid">
      <?php
      $data = mysqli_query($conn,
        "SELECT galeri.*, kategori.nama_kategori 
         FROM galeri 
         LEFT JOIN kategori ON galeri.id_kategori = kategori.id_kategori 
         ORDER BY id_galeri DESC"
      );
      
      $totalPhotos = 0;
      $totalLikes = 0;
      $totalComments = 0;
      
      while($d = mysqli_fetch_assoc($data)){ 
        $totalPhotos++;
        
        $like_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM like_galeri WHERE id_galeri='".$d['id_galeri']."'");
        $like_data = mysqli_fetch_assoc($like_query);
        $jumlahLike = $like_data['total'];
        $totalLikes += $jumlahLike;
        
        $comment_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM komentar WHERE id_galeri='".$d['id_galeri']."'");
        $comment_data = mysqli_fetch_assoc($comment_query);
        $jumlahKomentar = $comment_data['total'];
        $totalComments += $jumlahKomentar;
        
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $check_like = mysqli_query($conn, "SELECT * FROM like_galeri WHERE id_galeri='".$d['id_galeri']."' AND ip_address='$user_ip'");
        $isLiked = mysqli_num_rows($check_like) > 0;
      ?>
        <!-- Gallery Item -->
        <div class="gallery-item animate-slide-up" 
             data-id="<?= $d['id_galeri'] ?>"
             data-title="<?= htmlspecialchars($d['judul']) ?>"
             data-image="../uploads/<?= $d['foto'] ?>"
             data-category="<?= $d['nama_kategori'] ?>"
             data-description="<?= htmlspecialchars($d['deskripsi']) ?>"
             data-likes="<?= $jumlahLike ?>"
             data-comments="<?= $jumlahKomentar ?>"
             data-liked="<?= $isLiked ? 'true' : 'false' ?>">
          <div class="image-container">
            <img src="../uploads/<?= $d['foto']; ?>" class="gallery-image" alt="<?= htmlspecialchars($d['judul']); ?>">
            <div class="image-overlay"></div>
            <div class="image-badge">
              <i class="fas fa-hashtag me-1"></i><?= $d['nama_kategori']; ?>
            </div>
          </div>
          
          <div class="gallery-content">
            <h5 class="gallery-title">
              <i class="fas fa-expand-alt"></i><?= htmlspecialchars($d['judul']); ?>
            </h5>
            
            <?php if(!empty($d['deskripsi'])): ?>
            <p class="gallery-description">
              <?= substr(htmlspecialchars($d['deskripsi']), 0, 100) . (strlen($d['deskripsi']) > 100 ? '...' : '') ?>
            </p>
            <?php endif; ?>
            
            <div class="gallery-actions">
              <button class="action-btn view-btn view-modal-btn" data-id="<?= $d['id_galeri'] ?>">
                <i class="fas fa-eye me-2"></i>Lihat Detail
              </button>
            </div>
          </div>
        </div>
      <?php } ?>
      
      <?php if($totalPhotos == 0): ?>
        <div class="col-12 text-center py-5">
          <i class="fas fa-images fa-4x mb-4" style="color: var(--accent);"></i>
          <h4 class="text-white mb-3">Belum Ada Foto</h4>
          <p class="text-muted">Tidak ada foto yang tersedia di galeri saat ini.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade modal-REIL" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Image -->
        <div class="modal-image-container">
          <img src="" class="modal-image" id="modalImage" alt="">
        </div>
        
        <!-- Metadata -->
        <div class="modal-meta">
          <div class="meta-item">
            <i class="fas fa-hashtag"></i>
            <span id="modalCategory"></span>
          </div>
          <div class="meta-item">
            <i class="far fa-heart"></i>
            <span id="modalLikes">0</span> likes
          </div>
          <div class="meta-item">
            <i class="far fa-comment"></i>
            <span id="modalComments">0</span> comments
          </div>
        </div>
        
        <!-- Description -->
        <div class="mb-4">
          <h6 class="text-white mb-2">Deskripsi:</h6>
          <p class="text-secondary" id="modalDescription"></p>
        </div>
        
        <!-- Like Button -->
        <form method="post" id="likeFormModal" class="mb-3">
          <input type="hidden" name="like_id" id="likeIdModal" value="">
          <button type="button" class="like-btn-modal" id="likeBtnModal">
            <i class="far fa-heart me-1"></i>
            <span id="likeTextModal">Suka Foto Ini</span>
          </button>
        </form>
        
        <!-- Comments Section -->
        <div class="comments-section-modal">
          <h6 class="text-white mb-3">Diskusi</h6>
          
          <!-- Comment Form -->
          <form method="post" class="comment-form-modal" id="commentFormModal">
            <input type="hidden" name="comment_id" id="commentIdModal" value="">
            <div class="mb-3">
              <input type="text" name="nama" class="form-control" placeholder="Nama Anda..." required>
            </div>
            <div class="mb-3">
              <textarea name="komentar" class="form-control" rows="3" placeholder="Bagikan pandangan Anda tentang karya ini..." required></textarea>
            </div>
            <button type="submit" class="submit-btn" name="kirim_modal">
              <i class="fas fa-paper-plane me-2"></i>Kirim Tanggapan
            </button>
          </form>
          
          <!-- Comments List -->
          <div class="comments-list" id="modalCommentsList">
            <!-- Comments will be loaded via AJAX -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="footer-logo">
          <i class="fas fa-camera-retro"></i>
          REIL GALLERY
        </div>
        <p class="footer-description">
          Platform ekspresi visual untuk siswa SMK TI DWIGUNA. Temukan karya-karya inspiratif dari talenta muda.
        </p>
        <div class="social-icons">
          <a href="#" class="social-icon">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="social-icon">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="social-icon">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="social-icon">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
      </div>
      
      <div class="col-lg-2 col-md-6 mb-4">
        <h6 class="footer-title">Menu</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-home"></i> Beranda</a></li>
          <li><a href="#"><i class="fas fa-images"></i> Galeri</a></li>
          <li><a href="#"><i class="fas fa-star"></i> Unggulan</a></li>
          <li><a href="#"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
      </div>
      
      <div class="col-lg-3 col-md-6 mb-4">
        <h6 class="footer-title">Kategori</h6>
        <ul class="footer-links">
          <?php
          $kategori = mysqli_query($conn, "SELECT * FROM kategori LIMIT 4");
          while($k = mysqli_fetch_assoc($kategori)): ?>
            <li><a href="#"><i class="fas fa-hashtag"></i> <?= $k['nama_kategori'] ?></a></li>
          <?php endwhile; ?>
        </ul>
      </div>
      
      <div class="col-lg-3 col-md-6 mb-4">
        <h6 class="footer-title">Kontak</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-map-marker-alt"></i> SMK TI DWIGUNA</a></li>
          <li><a href="#"><i class="fas fa-phone"></i> (021) 123-4567</a></li>
          <li><a href="#"><i class="fas fa-envelope"></i> Farelkhece@gmail.com</a></li>
          <li><a href="#"><i class="fas fa-clock"></i> Senin - Jumat: 08:00-16:00</a></li>
        </ul>
      </div>
    </div>
    
    <div class="copyright">
      <p class="mb-0">
        <i class="fas fa-copyright"></i> 2026 REIL Gallery - SMK TI DWIGUNA. All rights reserved.
      </p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ================= NAVBAR SCROLL =================
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-REIL');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ================= MODAL FUNCTIONALITY =================
document.addEventListener('DOMContentLoaded', function() {
    const modal = new bootstrap.Modal(document.getElementById('imageModal'));
    const modalTitle = document.getElementById('modalTitle');
    const modalImage = document.getElementById('modalImage');
    const modalCategory = document.getElementById('modalCategory');
    const modalDescription = document.getElementById('modalDescription');
    const modalLikes = document.getElementById('modalLikes');
    const modalComments = document.getElementById('modalComments');
    const likeIdModal = document.getElementById('likeIdModal');
    const commentIdModal = document.getElementById('commentIdModal');
    const likeBtnModal = document.getElementById('likeBtnModal');
    const likeTextModal = document.getElementById('likeTextModal');
    const commentsList = document.getElementById('modalCommentsList');
    
    // Open modal when gallery item is clicked
    document.querySelectorAll('.gallery-item, .view-modal-btn').forEach(item => {
        item.addEventListener('click', function() {
            const galleryItem = this.closest('.gallery-item');
            if (!galleryItem) return;
            
            const galleryId = galleryItem.dataset.id;
            const title = galleryItem.dataset.title;
            const image = galleryItem.dataset.image;
            const category = galleryItem.dataset.category;
            const description = galleryItem.dataset.description;
            const likes = galleryItem.dataset.likes;
            const comments = galleryItem.dataset.comments;
            const isLiked = galleryItem.dataset.liked === 'true';
            
            // Update modal content
            modalTitle.textContent = title;
            modalImage.src = image;
            modalCategory.textContent = category;
            modalDescription.textContent = description || 'Tidak ada deskripsi tersedia.';
            modalLikes.textContent = likes;
            modalComments.textContent = comments;
            likeIdModal.value = galleryId;
            commentIdModal.value = galleryId;
            
            // Update like button
            updateLikeButton(isLiked);
            
            // Load comments via AJAX
            loadComments(galleryId);
            
            // Show modal
            modal.show();
        });
    });
    
    // Update like button state
    function updateLikeButton(isLiked) {
        const icon = likeBtnModal.querySelector('i');
        if (isLiked) {
            likeBtnModal.classList.add('liked');
            icon.className = 'fas fa-heart me-1';
            likeTextModal.textContent = 'Tidak Suka';
        } else {
            likeBtnModal.classList.remove('liked');
            icon.className = 'far fa-heart me-1';
            likeTextModal.textContent = 'Suka Foto Ini';
        }
    }
    
    // Handle like button click
    likeBtnModal.addEventListener('click', function() {
        const galleryId = likeIdModal.value;
        const isLiked = this.classList.contains('liked');
        
        // Toggle like state
        const newLiked = !isLiked;
        updateLikeButton(newLiked);
        
        // Update like count
        const currentLikes = parseInt(modalLikes.textContent);
        modalLikes.textContent = newLiked ? currentLikes + 1 : currentLikes - 1;
        
        // Update gallery item data
        const galleryItem = document.querySelector(`.gallery-item[data-id="${galleryId}"]`);
        if (galleryItem) {
            galleryItem.dataset.liked = newLiked;
            galleryItem.dataset.likes = modalLikes.textContent;
        }
        
        // Submit like via AJAX
        const formData = new FormData();
        formData.append('like_id', galleryId);
        
        fetch('', {
            method: 'POST',
            body: formData
        }).then(response => {
            console.log('Like submitted');
        });
    });
    
    // Load comments via AJAX
    function loadComments(galleryId) {
        commentsList.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-accent" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Memuat komentar...</p>
            </div>
        `;
        
        // Simulate AJAX call (replace with actual AJAX)
        setTimeout(() => {
            // In a real app, you would fetch comments from server
            const comments = [
                // These would come from your PHP backend
            ];
            
            if (comments.length === 0) {
                commentsList.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-comments fa-2x mb-3" style="color: var(--accent);"></i>
                        <p class="text-muted">Belum ada diskusi. Jadilah yang pertama berbagi pandangan!</p>
                    </div>
                `;
            }
        }, 500);
    }
    
    // Handle comment form submission
    document.getElementById('commentFormModal').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const galleryId = commentIdModal.value;
        
        // Submit comment via AJAX
        fetch('', {
            method: 'POST',
            body: formData
        }).then(response => {
            if (response.ok) {
                // Reload comments
                loadComments(galleryId);
                
                // Update comment count
                const currentComments = parseInt(modalComments.textContent);
                modalComments.textContent = currentComments + 1;
                
                // Reset form
                this.reset();
                
                // Update gallery item data
                const galleryItem = document.querySelector(`.gallery-item[data-id="${galleryId}"]`);
                if (galleryItem) {
                    galleryItem.dataset.comments = modalComments.textContent;
                }
            }
        });
    });
});

// ================= PARTICLE BACKGROUND =================
function createParticle() {
    const particle = document.createElement('div');
    particle.style.cssText = `
        position: fixed;
        width: ${Math.random() * 3 + 1}px;
        height: ${Math.random() * 3 + 1}px;
        background: linear-gradient(45deg, #00d4ff, #0099cc);
        border-radius: 50%;
        top: -10px;
        left: ${Math.random() * 100}vw;
        opacity: ${Math.random() * 0.4 + 0.1};
        z-index: -1;
        pointer-events: none;
    `;
    
    document.body.appendChild(particle);
    
    const speed = Math.random() * 2 + 1;
    const sway = Math.random() * 20 - 10;
    
    let x = parseFloat(particle.style.left);
    let y = -10;
    
    function animate() {
        y += speed;
        x += Math.sin(y * 0.01) * 0.1;
        
        particle.style.top = y + 'px';
        particle.style.left = x + 'px';
        
        if (y < window.innerHeight) {
            requestAnimationFrame(animate);
        } else {
            particle.remove();
        }
    }
    
    animate();
}

setInterval(createParticle, 200);

// ================= LIKE FORM SUBMISSION =================
document.querySelectorAll('form[id^="likeForm-"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const likeBtn = this.querySelector('.like-btn');
        const heartIcon = likeBtn.querySelector('i');
        const countSpan = likeBtn.querySelector('span');
        let currentCount = parseInt(countSpan.textContent.match(/\d+/)) || 0;
        
        // Toggle like state
        if (likeBtn.classList.contains('liked')) {
            likeBtn.classList.remove('liked');
            heartIcon.className = 'far fa-heart me-2';
            countSpan.textContent = `(${currentCount - 1})`;
        } else {
            likeBtn.classList.add('liked');
            heartIcon.className = 'fas fa-heart me-2';
            countSpan.textContent = `(${currentCount + 1})`;
            
            // Create heart animation
            const heart = document.createElement('div');
            heart.innerHTML = '<i class="fas fa-heart"></i>';
            heart.style.cssText = `
                position: absolute;
                color: #ef4444;
                font-size: 1.5rem;
                pointer-events: none;
                z-index: 1000;
                animation: floatUp 1s ease-out forwards;
            `;
            
            const rect = likeBtn.getBoundingClientRect();
            heart.style.left = rect.left + rect.width/2 + 'px';
            heart.style.top = rect.top + 'px';
            
            document.body.appendChild(heart);
            
            setTimeout(() => heart.remove(), 1000);
        }
        
        // Submit form via AJAX
        fetch(this.action || window.location.href, {
            method: 'POST',
            body: formData
        }).then(response => {
            console.log('Like submitted');
        });
    });
});

// Add floatUp animation
const style = document.createElement('style');
style.textContent = `
    @keyframes floatUp {
        0% {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
        100% {
            transform: translateY(-100px) scale(0);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ================= SCROLL ANIMATIONS =================
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe elements
document.querySelectorAll('.gallery-item').forEach(el => {
    observer.observe(el);
});
</script>

<?php
// Handle like submission
if(isset($_POST['like_id'])) {
    $id_galeri = $_POST['like_id'];
    $user_ip = $_SERVER['REMOTE_ADDR'];
    
    // Check if already liked
    $check = mysqli_query($conn, "SELECT * FROM like_galeri WHERE id_galeri='$id_galeri' AND ip_address='$user_ip'");
    if(mysqli_num_rows($check) == 0) {
        // Insert like
        mysqli_query($conn, "INSERT INTO like_galeri (id_galeri, ip_address) VALUES('$id_galeri', '$user_ip')");
    } else {
        // Remove like
        mysqli_query($conn, "DELETE FROM like_galeri WHERE id_galeri='$id_galeri' AND ip_address='$user_ip'");
    }
    
    // Refresh page
    echo '<script>window.location.href = window.location.href;</script>';
    exit();
}

// Handle comment submission from modal
if(isset($_POST['kirim_modal'])) {
    $id_galeri = $_POST['comment_id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);
    
    // Insert comment
    mysqli_query($conn, "INSERT INTO komentar (id_galeri, nama, komentar, tanggal) 
                         VALUES('$id_galeri', '$nama', '$komentar', NOW())");
    
    // Refresh page
    echo '<script>window.location.href = window.location.href;</script>';
    exit();
}
?>
</body>
</html>