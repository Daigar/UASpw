<?php
// login.php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // MENGGUNAKAN NAMA TABEL BARU: users_isal_2230511093
    $stmt = $pdo->prepare("SELECT * FROM users_isal_2230511093 WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS Fotokopi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6; 
            display: flex; 
            align-items: center; 
            height: 100vh; 
        }
        .login-card { 
            max-width: 400px; 
            width: 100%; 
            margin: auto; 
            border-radius: 24px; 
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
        }
        .form-control-modern {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        .form-control-modern:focus {
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
            border-color: #86b7fe;
        }
        .btn-modern {
            border-radius: 12px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s;
        }
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.2);
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary mb-1">POS Fotokopi</h3>
            <p class="text-muted small">Silakan masuk ke akun Anda</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" style="border-radius: 12px; font-size: 0.9rem;"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label text-muted fw-bold small mb-1">Username</label>
                <input type="text" name="username" class="form-control form-control-modern" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted fw-bold small mb-1">Password</label>
                <div class="position-relative">
                    <input type="password" name="password" id="passwordField" class="form-control form-control-modern pe-5" placeholder="••••••••" required>
                    <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="togglePassword" style="cursor: pointer; font-size: 1.2rem;"></i>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-modern w-100">Masuk</button>
        </form>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('passwordField');

        togglePassword.addEventListener('click', function () {
            // Ubah tipe input antara text dan password
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            // Ubah ikon mata terbuka/tertutup
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>