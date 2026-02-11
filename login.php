<?php
session_start();
include "config.php";

// Redirect jika sudah login
if(isset($_SESSION['username'])) {
  if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'superadmin') {
    header("location:admin/dashboard.php");
  } else {
    header("location:user/index.php");
  }
  exit;
}

/* ================= LOGIN ================= */
if(isset($_POST['login'])){
  $u = mysqli_real_escape_string($conn, $_POST['username']);
  $p = $_POST['password'];
  $remember = isset($_POST['remember']) ? true : false;

  $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u'");
  
  if(mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
    
    // Password verification
    if($p == $data['password']) {
      $_SESSION['username'] = $data['username'];
      $_SESSION['role'] = isset($data['role']) ? $data['role'] : 'user';
      $_SESSION['user_id'] = $data['id_admin'];
      
      // Update last login (jika kolom ada)
      if(isset($data['last_login'])) {
        mysqli_query($conn, "UPDATE admin SET last_login=NOW() WHERE id_admin='{$data['id_admin']}'");
      }
      
      // Jika remember me dicentang
      if($remember) {
        setcookie('remember_user', $data['id_admin'], time() + (86400 * 30), "/"); // 30 hari
      }
      
      // Redirect berdasarkan role
      if(isset($data['role']) && ($data['role'] == 'admin' || $data['role'] == 'superadmin')){
        header("location:admin/dashboard.php");
      } else {
        header("location:user/index.php");
      }
      exit;
    } else {
      $msg = "❌ Password salah!";
    }
  } else {
    $msg = "❌ Username tidak ditemukan!";
  }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Register - REIL Gallery</title>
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
  justify-content: center;
  align-items: center;
  padding: 15px;
  position: relative;
  overflow-x: hidden;
}

/* FIX: Container kegedean */
.auth-container {
  width: 100%;
  max-width: 400px; /* DIPERKECIL DARI 480px */
  animation: fadeUp 0.8s ease;
  position: relative;
  z-index: 10;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

.auth-card {
  background: rgba(10, 14, 23, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid var(--border-color);
  border-radius: var(--border-radius-xl);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
}

/* FIX: Header kegedean */
.auth-header {
  background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(0, 212, 255, 0.05));
  padding: 1.8rem 1.5rem; /* DIPERKECIL */
  text-align: center;
  border-bottom: 1px solid var(--border-color);
}

.logo-img {
  width: 80px; /* DIPERKECIL */
  height: 80px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid var(--accent);
  padding: 2px;
  margin-bottom: 1rem;
}

.brand-title {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 1.8rem; /* DIPERKECIL */
  font-weight: 800;
  margin-bottom: 0.3rem;
  background: linear-gradient(45deg, #00d4ff, #66e6ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.brand-subtitle {
  color: var(--text-secondary);
  font-size: 0.85rem; /* DIPERKECIL */
  font-weight: 300;
}

/* FIX: Tabs kegedean */
.nav-tabs {
  border: none;
  background: rgba(21, 26, 45, 0.8);
  border-bottom: 1px solid var(--border-color);
}

.nav-link {
  border: none;
  padding: 1rem 0.5rem; /* DIPERKECIL */
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 600;
  color: var(--text-secondary);
  background: transparent;
  position: relative;
  font-size: 0.9rem;
}

.nav-link::before {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 2px;
  background: var(--gradient-accent);
  transform: translateY(2px);
  transition: transform 0.3s ease;
}

.nav-link.active::before {
  transform: translateY(0);
}

.nav-link i {
  margin-right: 0.5rem;
  font-size: 0.9rem;
}

/* FIX: Content kegedean */
.tab-content {
  padding: 1.8rem 1.5rem; /* DIPERKECIL */
}

.input-group {
  margin-bottom: 1.2rem;
}

.form-label {
  color: var(--text-primary);
  font-weight: 500;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

.input-group-text {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--border-color);
  border-right: none;
  color: var(--accent);
  width: 45px;
  padding: 0.7rem 0.5rem;
}

.form-control {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid var(--border-color);
  border-left: none;
  color: var(--text-primary);
  padding: 0.7rem 0.75rem;
  font-size: 0.95rem;
}

.password-toggle {
  padding: 0.7rem 0.5rem;
}

/* FIX: Remember-forgot kegedean */
.remember-forgot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.form-check {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.form-check-input {
  width: 18px;
  height: 18px;
}

.form-check-label {
  font-size: 0.85rem;
}

.forgot-link {
  font-size: 0.85rem;
}

/* FIX: Tombol sekarang keliatan! */
.btn-auth {
  background: var(--gradient-accent);
  border: none;
  color: #000000 !important; /* WARNA HITAM BIAR KELIATAN */
  padding: 0.85rem;
  border-radius: var(--border-radius-md);
  font-family: 'Space Grotesk', sans-serif;
  font-weight: 700;
  font-size: 0.95rem;
  width: 100%;
  transition: all 0.3s ease;
  margin-top: 0.8rem;
  cursor: pointer;
  display: block;
  text-align: center;
  border: 1px solid #00d4ff; /* BORDER BIAR MAKIN KELIATAN */
}

.btn-auth:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 212, 255, 0.4);
  background: linear-gradient(90deg, #00d4ff, #66e6ff);
  color: #000 !important;
}

.btn-auth i {
  margin-right: 0.5rem;
}

/* FIX: Divider kegedean */
.divider {
  text-align: center;
  margin: 1.2rem 0;
  position: relative;
  color: var(--text-muted);
  font-size: 0.85rem;
}

.divider::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  height: 1px;
  background: var(--border-color);
  z-index: 1;
}

.divider span {
  background: var(--card-bg);
  padding: 0 0.8rem;
  position: relative;
  z-index: 2;
}

/* FIX: Social login kegedean */
.social-login {
  display: flex;
  gap: 0.8rem;
  margin-bottom: 1.5rem;
}

.social-btn {
  flex: 1;
  padding: 0.8rem;
  border-radius: var(--border-radius-md);
  border: 1px solid var(--border-color);
  background: rgba(255, 255, 255, 0.03);
  color: var(--text-secondary);
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  font-size: 0.85rem;
}

.social-btn i {
  font-size: 0.9rem;
}

/* FIX: Alert kegedean */
.alert {
  border-radius: var(--border-radius-md);
  border: 1px solid transparent;
  margin: 1rem;
  padding: 0.8rem 1rem;
  font-weight: 500;
  font-size: 0.85rem;
}

.alert i {
  margin-right: 0.5rem;
}

/* FIX: Responsive */
@media (max-width: 576px) {
  .auth-container {
    max-width: 100%;
  }
  
  .auth-header {
    padding: 1.5rem 1rem;
  }
  
  .brand-title {
    font-size: 1.6rem;
  }
  
  .tab-content {
    padding: 1.5rem 1rem;
  }
  
  .nav-link {
    padding: 0.9rem 0.3rem;
    font-size: 0.85rem;
  }
  
  .social-login {
    flex-direction: column;
  }
}

@media (max-width: 400px) {
  .remember-forgot {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.8rem;
  }
  
  .forgot-link {
    align-self: flex-start;
  }
}
</style>
</head>

<body>

<div class="auth-container">
  <div class="auth-card">
    <!-- Header -->
    <div class="auth-header">
      <div class="logo-container">
        <a href="index.php">
          <img src="png/logo.gif" alt="REIL Logo" class="logo-img">
        </a>
        <div class="brand-title">VISUAL REIL</div>
        <div class="brand-subtitle">Portal Galeri Digital</div>
      </div>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($msg)): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= $msg ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
      </div>
    <?php endif; ?>
    
    <?php if(isset($success)): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
      </div>
    <?php endif; ?>

    <!-- Tabs -->
    <ul class="nav nav-tabs nav-justified" id="authTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
          <i class="fas fa-sign-in-alt"></i> Login
        </button>
      </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="authTabContent">
      <!-- LOGIN TAB -->
      <div class="tab-pane fade show active" id="login" role="tabpanel">
        <form method="post" id="loginForm">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Masukkan username" required 
                     value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Masukkan password" required id="loginPassword">
              <button class="input-group-text password-toggle" type="button" id="toggleLoginPassword">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="remember-forgot">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">
                Ingat saya
              </label>
            </div>
            <a href="#" class="forgot-link">Lupa password?</a>
          </div>

          <button type="submit" name="login" class="btn-auth">
            <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
          </button>

          <div class="divider">
            <span>ATAU LOGIN DENGAN</span>
          </div>

          <div class="social-login">
            <a href="#" class="social-btn">
              <i class="fab fa-google"></i> Google
            </a>
            <a href="#" class="social-btn">
              <i class="fab fa-discord"></i> Discord
            </a>
          </div>

          <div class="register-link">
            Belum punya akun? <a href="#" id="switchToRegister">Daftar di sini</a>
          </div>
        </form>
      </div>

      <!-- REGISTER TAB -->
      <div class="tab-pane fade" id="register" role="tabpanel">
        <form method="post" id="registerForm">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Pilih username" required>
            </div>
            <div class="form-text">Minimal 3 karakter, tanpa spasi</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Email (Opsional)</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
              <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Buat password" required id="registerPassword">
              <button class="input-group-text password-toggle" type="button" id="toggleRegisterPassword">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div class="form-text">Minimal 6 karakter</div>
          </div>

          <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required id="confirmPassword">
              <button class="input-group-text password-toggle" type="button" id="toggleConfirmPassword">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
            <label class="form-check-label" for="agreeTerms">
              Saya menyetujui <a href="#" class="forgot-link">Syarat & Ketentuan</a>
            </label>
          </div>

          <button type="submit" name="register" class="btn-auth">
            <i class="fas fa-user-plus me-2"></i>Buat Akun Baru
          </button>

          <div class="register-link mt-4">
            Sudah punya akun? <a href="#" id="switchToLogin">Login di sini</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle Password Visibility
function togglePassword(inputId, buttonId) {
  const button = document.getElementById(buttonId);
  if (!button) return;
  
  button.addEventListener('click', function() {
    const input = document.getElementById(inputId);
    const icon = this.querySelector('i');
    
    if (input.type === 'password') {
      input.type = 'text';
      icon.className = 'fas fa-eye-slash';
    } else {
      input.type = 'password';
      icon.className = 'fas fa-eye';
    }
  });
}

togglePassword('loginPassword', 'toggleLoginPassword');
togglePassword('registerPassword', 'toggleRegisterPassword');
togglePassword('confirmPassword', 'toggleConfirmPassword');

// Switch between tabs
document.getElementById('switchToRegister')?.addEventListener('click', function(e) {
  e.preventDefault();
  const registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
  registerTab.show();
});

document.getElementById('switchToLogin')?.addEventListener('click', function(e) {
  e.preventDefault();
  const loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
  loginTab.show();
});

// Form validation
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
  const password = this.querySelector('input[name="password"]').value;
  const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
  const agreeTerms = this.querySelector('#agreeTerms').checked;
  
  if (password !== confirmPassword) {
    e.preventDefault();
    alert('❌ Konfirmasi password tidak cocok!');
    return false;
  }
  
  if (!agreeTerms) {
    e.preventDefault();
    alert('❌ Anda harus menyetujui Syarat & Ketentuan');
    return false;
  }
  
  if (password.length < 6) {
    e.preventDefault();
    alert('❌ Password minimal 6 karakter!');
    return false;
  }
  
  return true;
});

// Auto focus on first input when tab changes
const authTab = document.getElementById('authTab');
if(authTab) {
  authTab.addEventListener('shown.bs.tab', function(event) {
    const activePane = document.querySelector(event.target.getAttribute('data-bs-target'));
    const firstInput = activePane.querySelector('input');
    if(firstInput) firstInput.focus();
  });
}

// Add glow effect to active input
document.querySelectorAll('.form-control').forEach(input => {
  input.addEventListener('focus', function() {
    this.parentElement.classList.add('glowing');
  });
  
  input.addEventListener('blur', function() {
    this.parentElement.classList.remove('glowing');
  });
});

// Add style for glowing effect
const style = document.createElement('style');
style.textContent = `
  .input-group.glowing .input-group-text {
    box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
  }
  
  .input-group.glowing .form-control {
    box-shadow: 0 0 15px rgba(0, 212, 255, 0.3);
  }
`;
document.head.appendChild(style);

// Real-time clock in subtitle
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
  const subtitle = document.querySelector('.brand-subtitle');
  if(subtitle) {
    subtitle.textContent = `Portal Digital • ${now.toLocaleDateString('id-ID', options)}`;
  }
}

// Update clock every second
setInterval(updateClock, 1000);
updateClock(); // Initial call
</script>
</body>
</html>