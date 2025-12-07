<?php
require_once '../../config/koneksi.php';
require_once '../../config/session.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        // ========== PROSES REGISTRASI ==========
        $nama = trim($_POST['nama']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($nama) || empty($email) || empty($password)) {
            $error = "Semua field harus diisi!";
        } elseif ($password !== $confirm_password) {
            $error = "Password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password, created_at) VALUES (?, ?, ?, NOW())");
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hashed);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Email sudah terdaftar atau terjadi kesalahan!";
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = "Terjadi kesalahan sistem. Silakan coba lagi.";
            }
        }
        
    } elseif (isset($_POST['login'])) {
        // ========== PROSES LOGIN ==========
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $error = "Email dan password harus diisi!";
        } else {
            $stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM users WHERE email = ?");
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                
                if ($row = mysqli_fetch_assoc($result)) {
                    if (password_verify($password, $row['password'])) {
                        // Login berhasil
                        login($row['id'], $row['nama']);
                        
                        // Cek apakah ada redirect URL sebelumnya (dari requireLogin)
                        if (isset($_SESSION['redirect_after_login']) && !empty($_SESSION['redirect_after_login'])) {
                            $redirect = $_SESSION['redirect_after_login'];
                            unset($_SESSION['redirect_after_login']);
                            header("Location: $redirect");
                            exit();
                        }
                        
                        // Jika tidak ada redirect, cek localStorage untuk film yang dipilih
                        echo "<script>
                            var selectedFilm = localStorage.getItem('selected_film');
                            if (selectedFilm) {
                                localStorage.removeItem('selected_film');
                                window.location.href = '/bioskop_kita/views/booking/booking.php?film=' + encodeURIComponent(selectedFilm);
                            } else {
                                window.location.href = '/bioskop_kita/views/main/index.php';
                            }
                        </script>";
                        exit();
                    } else {
                        $error = "Password salah!";
                    }
                } else {
                    $error = "Email tidak ditemukan!";
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = "Terjadi kesalahan sistem. Silakan coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bioskop Kita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body {
            background: #00152c;
            min-height: 100vh;
        }
        
        .login-section {
            padding: 80px 10%;
            background: #00152c;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            max-width: 480px;
            width: 100%;
            background: #002349;
            padding: 45px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        }
        
        .login-container h2 {
            color: #ffcb05;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        
        .login-container .desc {
            color: #ffffff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        
        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .tab-btn {
            flex: 1;
            padding: 12px;
            background: #00152c;
            color: #ffffff;
            border: 2px solid #003058;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .tab-btn:hover {
            border-color: #ffcb05;
        }
        
        .tab-btn.active {
            background: #ffcb05;
            color: #002349;
            border-color: #ffcb05;
        }
        
        .form-tab {
            display: none;
        }
        
        .form-tab.active {
            display: block;
        }
        
        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        .alert-error {
            background: #ff4444;
            color: white;
        }
        
        .alert-success {
            background: #28a745;
            color: white;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #444;
            border-radius: 8px;
            background: #001832;
            color: #ffffff;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #ffcb05;
            box-shadow: 0 0 8px rgba(255, 203, 5, 0.3);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #ffcb05;
            color: #002349;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-submit:hover {
            background: #ffd700;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 203, 5, 0.4);
        }
        
        .back-link {
            text-align: center;
            margin-top: 25px;
        }
        
        .back-link a {
            color: #ffcb05;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .back-link a:hover {
            color: #ffd700;
        }
    </style>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>
    
    <section class="login-section">
        <div class="login-container">
            <h2>🎬 Bioskop Kita</h2>
            <p class="desc">Silakan login atau daftar untuk melanjutkan</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="showTab('login')">Login</button>
                <button class="tab-btn" onclick="showTab('register')">Daftar</button>
            </div>
            
            <!-- Form Login -->
            <form method="POST" class="form-tab active" id="login-tab">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" name="login" class="btn-submit">Login</button>
            </form>
            
            <!-- Form Register -->
            <form method="POST" class="form-tab" id="register-tab">
                <div class="form-group">
                    <label for="register-nama">Nama Lengkap</label>
                    <input type="text" id="register-nama" name="nama" placeholder="Nama lengkap Anda" required>
                </div>
                <div class="form-group">
                    <label for="register-email">Email</label>
                    <input type="email" id="register-email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-group">
                    <label for="register-confirm">Konfirmasi Password</label>
                    <input type="password" id="register-confirm" name="confirm_password" placeholder="Ulangi password" required>
                </div>
                <button type="submit" name="register" class="btn-submit">Daftar</button>
            </form>
            
            <div class="back-link">
                <a href="/bioskop_kita/views/main/index.php">← Kembali ke Beranda</a>
            </div>
        </div>
    </section>
    
    <?php include '../../includes/footer.php'; ?>
    
    <script>
        function showTab(tab) {
            const loginTab = document.querySelector('.tab-btn:first-child');
            const registerTab = document.querySelector('.tab-btn:last-child');
            const loginForm = document.getElementById('login-tab');
            const registerForm = document.getElementById('register-tab');
            
            if (tab === 'login') {
                loginTab.classList.add('active');
                registerTab.classList.remove('active');
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
            } else {
                loginTab.classList.remove('active');
                registerTab.classList.add('active');
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
            }
        }
    </script>
</body>
</html>
