<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /kiki_laundry/');
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        setFlash('error', 'Email dan password harus diisi');
        header('Location: /kiki_laundry/auth/login.php');
        exit;
    }

    $stmt = $koneksi->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: /kiki_laundry/admin/dashboard.php');
            } elseif ($user['role'] === 'owner') {
                header('Location: /kiki_laundry/owner/dashboard.php');
            } else {
                header('Location: /kiki_laundry/status.php');
            }
            exit;
        }
    }

    setFlash('error', 'Email atau password salah');
    header('Location: /kiki_laundry/auth/login.php');
    exit;
}

if ($action === 'register') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if (empty($nama) || empty($email) || empty($password) || empty($no_hp)) {
        setFlash('error', 'Semua field wajib diisi');
        header('Location: /kiki_laundry/auth/register.php');
        exit;
    }

    if ($password !== $konfirmasi) {
        setFlash('error', 'Konfirmasi password tidak cocok');
        header('Location: /kiki_laundry/auth/register.php');
        exit;
    }

    // Cek email unique
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        setFlash('error', 'Email sudah terdaftar');
        header('Location: /kiki_laundry/auth/register.php');
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $koneksi->prepare("INSERT INTO users (nama, email, password, no_hp, alamat, role) VALUES (?, ?, ?, ?, ?, 'pelanggan')");
    $stmt->bind_param("sssss", $nama, $email, $hashed_password, $no_hp, $alamat);
    
    if ($stmt->execute()) {
        // Auto-login
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'pelanggan';
        
        setFlash('success', 'Registrasi berhasil! Selamat datang.');
        header('Location: /kiki_laundry/status.php');
        exit;
    } else {
        setFlash('error', 'Terjadi kesalahan sistem');
        header('Location: /kiki_laundry/auth/register.php');
        exit;
    }
}
?>
