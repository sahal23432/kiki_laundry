<?php
require_once __DIR__ . '/../../includes/session.php';
requireRole('admin');
require_once __DIR__ . '/../../koneksi.php';

$action = $_POST['action'] ?? '';
$layanan_id = intval($_POST['layanan_id'] ?? 0);

switch ($action) {
    case 'tambah':
        $nama = $_POST['nama_layanan'] ?? '';
        $desk = $_POST['deskripsi'] ?? '';
        $harga = floatval($_POST['harga_per_kg'] ?? 0);
        $estimasi = $_POST['estimasi_waktu'] ?? '';
        $ikon = $_POST['ikon'] ?? '';
        
        $stmt = mysqli_prepare($koneksi, "INSERT INTO layanan (nama_layanan, deskripsi, harga_per_kg, estimasi_waktu, ikon) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssdss', $nama, $desk, $harga, $estimasi, $ikon);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Layanan berhasil ditambahkan');
        break;
        
    case 'edit':
        $nama = $_POST['nama_layanan'] ?? '';
        $desk = $_POST['deskripsi'] ?? '';
        $harga = floatval($_POST['harga_per_kg'] ?? 0);
        $estimasi = $_POST['estimasi_waktu'] ?? '';
        $ikon = $_POST['ikon'] ?? '';
        
        $stmt = mysqli_prepare($koneksi, "UPDATE layanan SET nama_layanan = ?, deskripsi = ?, harga_per_kg = ?, estimasi_waktu = ?, ikon = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssdssi', $nama, $desk, $harga, $estimasi, $ikon, $layanan_id);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Layanan berhasil diperbarui');
        break;
        
    case 'toggle':
        $stmt = mysqli_prepare($koneksi, "UPDATE layanan SET status_aktif = NOT status_aktif WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $layanan_id);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Status layanan diubah');
        break;
        
    case 'hapus':
        $stmt = mysqli_prepare($koneksi, "DELETE FROM layanan WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $layanan_id);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Layanan dihapus');
        break;
}

header('Location: /kiki_laundry/admin/kelola_layanan.php');
exit;
