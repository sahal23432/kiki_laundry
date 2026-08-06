<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] === 'owner') {
    header('Location: /kiki_laundry/owner/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../koneksi.php';
    require_once __DIR__ . '/../config/session.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ? AND role = 'owner'");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        header('Location: /kiki_laundry/owner/dashboard.php');
        exit;
    } else {
        $_SESSION['flash_error'] = 'Email atau password salah';
        header('Location: /kiki_laundry/owner/login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Login - Kiki Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/kiki_laundry/assets/css/style.css">
    <style>
        body {
            background-color: #0F172A;
            background-image: radial-gradient(circle at 50% -20%, #1E293B, #0F172A);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F8FAFC;
        }
        .auth-card {
            background-color: #1E293B;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        }
        .logo-container {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo-container i {
            font-size: 48px;
            color: #F59E0B; /* Golden/Premium accent */
            margin-bottom: 16px;
        }
        .logo-container h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: #F8FAFC;
        }
        .logo-container p {
            color: #94A3B8;
            font-size: 14px;
            margin-top: 8px;
        }
        .form-group label {
            color: #E2E8F0;
        }
        .form-control {
            background-color: #0F172A;
            border-color: #334155;
            color: #F8FAFC;
        }
        .form-control:focus {
            border-color: #F59E0B;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }
        .btn-primary {
            background-color: #EF4444; /* Primary Red */
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-primary:hover {
            background-color: #DC2626;
        }
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error {
            background-color: rgba(239, 68, 68, 0.1);
            color: #EF4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="logo-container">
            <i class="fas fa-crown"></i>
            <h1>Owner Dashboard</h1>
            <p>Akses tingkat tertinggi — Super Admin</p>
        </div>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-error">
                <?= $_SESSION['flash_error'] ?>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <form action="/kiki_laundry/owner/login.php" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="owner@kikilaundry.com">
            </div>
            <div class="form-group" style="margin-bottom: 24px;">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <div style="position: relative;">
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                    <button type="button" id="togglePassword" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94A3B8; cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
