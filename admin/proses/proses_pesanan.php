<?php
require_once __DIR__ . '/../../includes/session.php';
requireRole('admin');
require_once __DIR__ . '/../../koneksi.php';

$action = $_POST['action'] ?? '';
$pesanan_id = intval($_POST['pesanan_id'] ?? 0);

if (!$pesanan_id) {
    setFlash('error', 'ID Pesanan tidak valid');
    header('Location: /kiki_laundry/admin/kelola_pesanan.php');
    exit;
}

switch ($action) {
    case 'update':
        $berat_aktual = floatval($_POST['berat_aktual'] ?? 0);
        $status = $_POST['status'] ?? 'menunggu';
        $total_harga = floatval($_POST['total_harga'] ?? 0);
        $status_bayar = $_POST['status_bayar'] ?? 'belum';
        $metode = $_POST['metode_bayar'] ?? 'tunai';
        
        $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET berat_aktual = ?, status = ?, total_harga = ?, updated_at = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'dsdi', $berat_aktual, $status, $total_harga, $pesanan_id);
        mysqli_stmt_execute($stmt);
        
        $check = mysqli_prepare($koneksi, "SELECT id FROM pembayaran WHERE pesanan_id = ?");
        mysqli_stmt_bind_param($check, 'i', $pesanan_id);
        mysqli_stmt_execute($check);
        $res = mysqli_stmt_get_result($check);
        
        if (mysqli_num_rows($res) > 0) {
            $pb_id = mysqli_fetch_assoc($res)['id'];
            $upd = mysqli_prepare($koneksi, "UPDATE pembayaran SET status = ?, metode_pembayaran = ?, jumlah_bayar = ?, updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($upd, 'ssdi', $status_bayar, $metode, $total_harga, $pb_id);
            mysqli_stmt_execute($upd);
        } else {
            $ins = mysqli_prepare($koneksi, "INSERT INTO pembayaran (pesanan_id, metode_pembayaran, jumlah_bayar, status) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, 'isds', $pesanan_id, $metode, $total_harga, $status_bayar);
            mysqli_stmt_execute($ins);
        }
        
        setFlash('success', 'Pesanan berhasil diperbarui');
        break;
        
    case 'update_status':
        $new_status = $_POST['new_status'] ?? '';
        if ($new_status) {
            $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status = ?, updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'si', $new_status, $pesanan_id);
            mysqli_stmt_execute($stmt);
            setFlash('success', 'Status pesanan diperbarui');
        }
        break;
        
    case 'delete':
        $stmt = mysqli_prepare($koneksi, "DELETE FROM pesanan WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $pesanan_id);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Pesanan dihapus');
        break;
}

header('Location: /kiki_laundry/admin/kelola_pesanan.php');
exit;
