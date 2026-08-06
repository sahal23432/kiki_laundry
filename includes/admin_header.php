<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin', '/kiki_laundry/admin/login.php');
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin Panel' ?> — Kiki Laundry Admin</title>
    <meta name="description" content="Admin panel for Kiki Laundry">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/kiki_laundry/assets/css/style.css">
</head>
<body class="admin-layout">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="fas fa-water"></i>
            <span>Kiki Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="/kiki_laundry/admin/dashboard.php" class="sidebar-link <?= $current_page === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="/kiki_laundry/admin/kelola_pesanan.php" class="sidebar-link <?= $current_page === 'kelola_pesanan' ? 'active' : '' ?>">
                <i class="fas fa-clipboard-list"></i> Kelola Pesanan
            </a>
            <a href="/kiki_laundry/admin/kelola_layanan.php" class="sidebar-link <?= $current_page === 'kelola_layanan' ? 'active' : '' ?>">
                <i class="fas fa-concierge-bell"></i> Kelola Layanan
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="/kiki_laundry/admin/logout.php" class="sidebar-link logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="topbar-right">
                <span class="topbar-user"><i class="fas fa-user-shield"></i> <?= htmlspecialchars($_SESSION['nama']) ?></span>
            </div>
        </header>
        <div class="admin-content">
