<?php
require_once __DIR__ . '/../config/session.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Kiki Laundry' ?> — Kiki Laundry</title>
    <meta name="description" content="<?= $page_description ?? 'Layanan laundry profesional, cepat, dan terpercaya. Antar jemput gratis!' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/kiki_laundry/assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="/kiki_laundry/" class="nav-logo">
                <i class="fas fa-water"></i>
                <span>Kiki Laundry</span>
            </a>
            <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="nav-links" id="navbarMenu">
                <a href="/kiki_laundry/" class="nav-link <?= $current_page === 'index' ? 'active' : '' ?>">Beranda</a>
                <a href="/kiki_laundry/layanan.php" class="nav-link <?= $current_page === 'layanan' ? 'active' : '' ?>">Layanan</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/kiki_laundry/pemesanan.php" class="nav-link <?= $current_page === 'pemesanan' ? 'active' : '' ?>">Pemesanan</a>
                    <a href="/kiki_laundry/status.php" class="nav-link <?= $current_page === 'status' ? 'active' : '' ?>">Status Pesanan</a>
                <?php endif; ?>
                <div class="nav-auth">
                    <?php if (isLoggedIn()): ?>
                        <span class="nav-user flex flex-center gap-2" style="font-weight: 600; color: var(--text-secondary);"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['nama']) ?></span>
                        <a href="/kiki_laundry/auth/logout.php" class="btn btn-outline btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="/kiki_laundry/auth/login.php" class="btn btn-outline btn-sm">Masuk</a>
                        <a href="/kiki_laundry/auth/register.php" class="btn btn-primary btn-sm">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main>
