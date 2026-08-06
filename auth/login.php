<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/session.php';

if (isLoggedIn()) {
    header('Location: /kiki_laundry/status.php');
    exit;
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kiki Laundry</title>
    <!-- Assuming standard CSS linked here based on prompt -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Placeholder for actual design system classes */
        body { font-family: sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .auth-page { width: 100%; padding: 20px; box-sizing: border-box; }
        .auth-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
        .text-center { text-align: center; }
        .mb-4 { margin-bottom: 1rem; }
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
        .btn-primary { background: #0056b3; color: white; font-weight: bold; }
        .btn-block { width: 100%; display: block; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .alert-success { background: #dcfce3; color: #166534; border: 1px solid #86efac; }
        .links a { color: #0056b3; text-decoration: none; font-size: 0.9em; display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-card text-center">
            <h1 class="mb-4"><i class="fas fa-tshirt text-primary"></i> Kiki Laundry</h1>
            <h2 class="mb-4">Masuk ke Akun Anda</h2>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="/kiki_laundry/proses/proses_auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group text-left">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group text-left">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="form-group text-left" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat Saya</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>
            
            <div class="links mt-4">
                <a href="register.php">Belum punya akun? Daftar sekarang</a>
                <a href="/kiki_laundry/">Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <!-- Include validation.js as requested if available -->
    <script>
        // Stub for FormValidator if class is provided elsewhere
        class FormValidator {
            constructor(formId, config) {
                this.form = document.getElementById(formId);
                // Validation logic stub
            }
        }
        const validator = new FormValidator('loginForm', {
            email: { required: true, email: true },
            password: { required: true, minLength: 6 }
        });
    </script>
</body>
</html>
