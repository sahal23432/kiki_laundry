<?php
$page_title = 'Owner Dashboard';
require_once __DIR__ . '/../includes/owner_header.php';
require_once __DIR__ . '/../koneksi.php';

// Total Omset Bulan Ini
$queryOmsetBulanIni = "SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE status = 'selesai' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
$resultOmset = mysqli_query($koneksi, $queryOmsetBulanIni);
$omsetBulanIni = mysqli_fetch_assoc($resultOmset)['total'];

// Total Pesanan Bulan Ini
$queryPesananBulanIni = "SELECT COUNT(*) as total FROM pesanan WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
$resultPesanan = mysqli_query($koneksi, $queryPesananBulanIni);
$pesananBulanIni = mysqli_fetch_assoc($resultPesanan)['total'];

// Pesanan Selesai Bulan Ini
$queryPesananSelesai = "SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
$resultSelesai = mysqli_query($koneksi, $queryPesananSelesai);
$pesananSelesai = mysqli_fetch_assoc($resultSelesai)['total'];

// Total Pelanggan
$queryPelanggan = "SELECT COUNT(*) as total FROM users WHERE role = 'pelanggan'";
$resultPelanggan = mysqli_query($koneksi, $queryPelanggan);
$totalPelanggan = mysqli_fetch_assoc($resultPelanggan)['total'];

// Chart Data (Last 7 days)
$queryChart = "SELECT DATE(created_at) as tanggal, COALESCE(SUM(total_harga), 0) as total 
          FROM pesanan 
          WHERE status = 'selesai' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
          GROUP BY DATE(created_at) 
          ORDER BY tanggal ASC";
$resultChart = mysqli_query($koneksi, $queryChart);
$daily_data = [];
$max = 0;
while ($row = mysqli_fetch_assoc($resultChart)) {
    $daily_data[] = $row;
    if ($row['total'] > $max) {
        $max = $row['total'];
    }
}
?>

<style>
.chart-container { padding: 24px; }
.chart-bar-group { display: flex; align-items: flex-end; justify-content: space-around; height: 250px; gap: 16px; border-bottom: 2px solid var(--border-color, #e2e8f0); padding-bottom: 8px; }
.chart-bar-wrapper { display: flex; flex-direction: column; align-items: center; gap: 8px; flex: 1; }
.chart-bar { background: linear-gradient(to top, #EF4444, #F87171); border-radius: 8px 8px 0 0; width: 100%; max-width: 60px; min-height: 4px; transition: height 0.5s ease; }
.chart-value { font-size: 11px; font-weight: 600; color: var(--text-muted, #64748b); white-space: nowrap; }
.chart-label { font-size: 12px; color: var(--text-muted, #64748b); font-family: 'JetBrains Mono', monospace; }
</style>

<div class="grid grid-4" style="margin-bottom: 24px;">
    <div class="stat-card card">
        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-content">
            <h3>Total Omset Bulan Ini</h3>
            <div class="stat-value">Rp <?= number_format($omsetBulanIni, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
        <div class="stat-content">
            <h3>Total Pesanan (Bulan Ini)</h3>
            <div class="stat-value"><?= number_format($pesananBulanIni, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-content">
            <h3>Pesanan Selesai</h3>
            <div class="stat-value"><?= number_format($pesananSelesai, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-content">
            <h3>Total Pelanggan</h3>
            <div class="stat-value"><?= number_format($totalPelanggan, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <h2 class="card-title">Omset 7 Hari Terakhir</h2>
    </div>
    <div class="chart-container">
        <div class="chart-bar-group">
            <?php foreach ($daily_data as $day): ?>
            <div class="chart-bar-wrapper">
                <span class="chart-value">Rp <?= number_format($day['total'], 0, ',', '.') ?></span>
                <div class="chart-bar" style="height: <?= ($max > 0) ? ($day['total'] / $max * 200) : 0 ?>px;"></div>
                <span class="chart-label"><?= date('d/m', strtotime($day['tanggal'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom: 24px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Pesanan per Layanan</h2>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Jumlah Pesanan</th>
                        <th>Omset</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $queryLayanan = "SELECT l.nama_layanan, COUNT(p.id) as jumlah, COALESCE(SUM(p.total_harga), 0) as omset
                            FROM layanan l 
                            LEFT JOIN pesanan p ON l.id = p.layanan_id AND p.status = 'selesai' 
                            AND MONTH(p.created_at) = MONTH(CURDATE())
                            GROUP BY l.id 
                            ORDER BY jumlah DESC";
                    $resultLayanan = mysqli_query($koneksi, $queryLayanan);
                    while ($row = mysqli_fetch_assoc($resultLayanan)):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td>Rp <?= number_format($row['omset'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Pesanan Terbaru</h2>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $queryTerbaru = "SELECT p.*, u.nama as nama_pelanggan, l.nama_layanan 
                            FROM pesanan p 
                            JOIN users u ON p.user_id = u.id 
                            JOIN layanan l ON p.layanan_id = l.id 
                            ORDER BY p.created_at DESC LIMIT 5";
                    $resultTerbaru = mysqli_query($koneksi, $queryTerbaru);
                    while ($row = mysqli_fetch_assoc($resultTerbaru)):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                        <td>Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $row['status'] == 'selesai' ? 'success' : ($row['status'] == 'batal' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

        </div><!-- admin-content -->
    </div><!-- admin-main -->
    <script src="/kiki_laundry/assets/js/main.js"></script>
</body>
</html>
