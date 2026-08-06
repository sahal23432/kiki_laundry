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
    <title>Daftar - Kiki Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px;}
        .auth-page { width: 100%; max-width: 500px; box-sizing: border-box; }
        .auth-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin: auto; }
        .text-center { text-align: center; }
        .mb-4 { margin-bottom: 1rem; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9em; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .btn { padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
        .btn-primary { background: #0056b3; color: white; font-weight: bold; }
        .btn-block { width: 100%; display: block; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
        .links a { color: #0056b3; text-decoration: none; font-size: 0.9em; display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <h1 class="text-center mb-4"><i class="fas fa-tshirt text-primary"></i> Kiki Laundry</h1>
            <h2 class="text-center mb-4">Daftar Akun Baru</h2>
            
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" action="/kiki_laundry/proses/proses_auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>No. Handphone</label>
                    <input type="tel" name="no_hp" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
            </form>
            
            <div class="links">
                <a href="login.php">Sudah punya akun? Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        class FormValidator {
            constructor(formId, config) {}
        }
        const validator = new FormValidator('registerForm', {
            nama: { required: true, minLength: 3 },
            email: { required: true, email: true },
            no_hp: { required: true, phone: true },
            password: { required: true, minLength: 6 },
            konfirmasi_password: { required: true, match: 'password' }
        });
    </script>
</body>
</html>
