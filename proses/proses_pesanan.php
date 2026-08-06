<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/session.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /kiki_laundry/pemesanan.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$layanan_id = (int)$_POST['layanan_id'];
$berat_estimasi = (float)$_POST['berat_estimasi'];
$alamat_jemput = trim($_POST['alamat_jemput']);
$alamat_antar = trim($_POST['alamat_antar']);
$catatan = trim($_POST['catatan'] ?? '');

if (empty($layanan_id) || empty($berat_estimasi) || empty($alamat_jemput) || empty($alamat_antar)) {
    setFlash('error', 'Harap isi semua field yang wajib');
    header('Location: /kiki_laundry/pemesanan.php');
    exit;
}

// Get harga
$stmt = $koneksi->prepare("SELECT harga_per_kg FROM layanan WHERE id = ?");
$stmt->bind_param("i", $layanan_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    setFlash('error', 'Layanan tidak ditemukan');
    header('Location: /kiki_laundry/pemesanan.php');
    exit;
}

$layanan = $res->fetch_assoc();
$total_harga = $layanan['harga_per_kg'] * $berat_estimasi;

$status = 'Menunggu';

$stmt = $koneksi->prepare("INSERT INTO pesanan (user_id, layanan_id, berat_estimasi, total_harga, alamat_jemput, alamat_antar, catatan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iidsssss", $user_id, $layanan_id, $berat_estimasi, $total_harga, $alamat_jemput, $alamat_antar, $catatan, $status);

if ($stmt->execute()) {
    $pesanan_id = $stmt->insert_id;
    // Insert into pembayaran with status Belum Bayar
    $bayar_stmt = $koneksi->prepare("INSERT INTO pembayaran (pesanan_id, jumlah_bayar, status) VALUES (?, ?, 'Belum Bayar')");
    $jumlah_bayar = 0;
    $bayar_stmt->bind_param("id", $pesanan_id, $jumlah_bayar);
    $bayar_stmt->execute();

    setFlash('success', 'Pesanan berhasil dibuat! Tim kami akan segera menghubungi Anda.');
    header('Location: /kiki_laundry/status.php');
} else {
    setFlash('error', 'Terjadi kesalahan sistem, pesanan gagal dibuat.');
    header('Location: /kiki_laundry/pemesanan.php');
}
exit;
?>
