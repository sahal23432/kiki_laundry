<?php
$page_title = 'Laporan';
require_once __DIR__ . '/../includes/owner_header.php';
require_once __DIR__ . '/../koneksi.php';

$periode = $_GET['periode'] ?? 'bulan_ini';
$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

$date_filter = "1=1";
$params = [];
$types = '';

switch ($periode) {
    case 'hari_ini':
        $date_filter = "DATE(p.created_at) = CURDATE()";
        $periode_label = "Hari Ini (" . date('d M Y') . ")";
        break;
    case '7_hari':
        $date_filter = "p.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
        $periode_label = "7 Hari Terakhir";
        break;
    case '30_hari':
        $date_filter = "p.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $periode_label = "30 Hari Terakhir";
        break;
    case 'bulan_ini':
        $date_filter = "MONTH(p.created_at) = MONTH(CURDATE()) AND YEAR(p.created_at) = YEAR(CURDATE())";
        $periode_label = "Bulan Ini (" . date('F Y') . ")";
        break;
    case 'bulan_lalu':
        $date_filter = "MONTH(p.created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(p.created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
        $periode_label = "Bulan Lalu";
        break;
    case 'custom':
        $date_filter = "DATE(p.created_at) BETWEEN ? AND ?";
        $params = [$start, $end];
        $types = 'ss';
        $periode_label = date('d M Y', strtotime($start)) . " - " . date('d M Y', strtotime($end));
        break;
}

// Summary queries
$query_summary = "SELECT 
    COALESCE(SUM(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE 0 END), 0) as total_omset,
    COUNT(p.id) as total_pesanan,
    SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as pesanan_selesai,
    COALESCE(AVG(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE NULL END), 0) as avg_omset
    FROM pesanan p 
    WHERE " . str_replace("p.created_at", "p.created_at", $date_filter);

if (!empty($params)) {
    $stmt = mysqli_prepare($koneksi, $query_summary);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result_summary = mysqli_stmt_get_result($stmt);
} else {
    $result_summary = mysqli_query($koneksi, $query_summary);
}
$summary = mysqli_fetch_assoc($result_summary);

?>

<style>
@media print {
    .no-print { display: none !important; }
    .admin-sidebar { display: none !important; }
    .admin-topbar { display: none !important; }
    .admin-main { margin-left: 0 !important; }
    .print-header { display: block !important; text-align: center; margin-bottom: 20px; }
    body { background: white; color: black; }
    .card { border: none; box-shadow: none; }
}
.print-header { display: none; }
</style>

<div class="print-header">
    <h1>Kiki Laundry — Laporan</h1>
    <p>Periode: <?= htmlspecialchars($periode_label) ?></p>
</div>

<div class="card no-print" style="margin-bottom: 24px;">
    <div class="card-body">
        <form method="GET" action="" class="flex" style="gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="periode">Periode</label>
                <select name="periode" id="periode" class="form-control">
                    <option value="hari_ini" <?= $periode == 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="7_hari" <?= $periode == '7_hari' ? 'selected' : '' ?>>7 Hari Terakhir</option>
                    <option value="30_hari" <?= $periode == '30_hari' ? 'selected' : '' ?>>30 Hari Terakhir</option>
                    <option value="bulan_ini" <?= $periode == 'bulan_ini' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="bulan_lalu" <?= $periode == 'bulan_lalu' ? 'selected' : '' ?>>Bulan Lalu</option>
                    <option value="custom" <?= $periode == 'custom' ? 'selected' : '' ?>>Custom</option>
                </select>
            </div>
            <div id="customDates" class="flex" style="gap: 16px; display: <?= $periode == 'custom' ? 'flex' : 'none' ?>;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="start">Tanggal Mulai</label>
                    <input type="date" name="start" id="start" class="form-control" value="<?= htmlspecialchars($start) ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="end">Tanggal Akhir</label>
                    <input type="date" name="end" id="end" class="form-control" value="<?= htmlspecialchars($end) ?>">
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
                <button type="button" class="btn btn-outline" onclick="window.print()">Cetak</button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-4" style="margin-bottom: 24px;">
    <div class="stat-card card">
        <div class="stat-content">
            <h3>Total Omset</h3>
            <div class="stat-value text-primary">Rp <?= number_format($summary['total_omset'], 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-content">
            <h3>Total Pesanan</h3>
            <div class="stat-value"><?= number_format($summary['total_pesanan'], 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-content">
            <h3>Pesanan Selesai</h3>
            <div class="stat-value"><?= number_format($summary['pesanan_selesai'], 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="stat-card card">
        <div class="stat-content">
            <h3>Rata-rata per Pesanan</h3>
            <div class="stat-value">Rp <?= number_format($summary['avg_omset'], 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <h2 class="card-title">Rekapitulasi Omset</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jumlah Pesanan</th>
                    <th>Selesai</th>
                    <th>Omset</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_rekap = "SELECT DATE(p.created_at) as tanggal, 
                        COUNT(p.id) as jumlah_pesanan,
                        SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as selesai,
                        COALESCE(SUM(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE 0 END), 0) as omset
                        FROM pesanan p 
                        WHERE $date_filter
                        GROUP BY DATE(p.created_at) 
                        ORDER BY tanggal DESC";
                if (!empty($params)) {
                    $stmt = mysqli_prepare($koneksi, $query_rekap);
                    mysqli_stmt_bind_param($stmt, $types, ...$params);
                    mysqli_stmt_execute($stmt);
                    $result_rekap = mysqli_stmt_get_result($stmt);
                } else {
                    $result_rekap = mysqli_query($koneksi, $query_rekap);
                }
                
                $total_omset_rekap = 0;
                $total_pesanan_rekap = 0;
                $total_selesai_rekap = 0;
                
                while ($row = mysqli_fetch_assoc($result_rekap)):
                    $total_omset_rekap += $row['omset'];
                    $total_pesanan_rekap += $row['jumlah_pesanan'];
                    $total_selesai_rekap += $row['selesai'];
                ?>
                <tr>
                    <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['jumlah_pesanan'] ?></td>
                    <td><?= $row['selesai'] ?></td>
                    <td>Rp <?= number_format($row['omset'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background: rgba(0,0,0,0.02);">
                    <td>TOTAL</td>
                    <td><?= $total_pesanan_rekap ?></td>
                    <td><?= $total_selesai_rekap ?></td>
                    <td>Rp <?= number_format($total_omset_rekap, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <h2 class="card-title">Volume per Layanan</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Jumlah Pesanan</th>
                    <th>Total Kg</th>
                    <th>Omset</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $filter_layanan = str_replace("p.created_at", "p.created_at", $date_filter);
                $query_volume = "SELECT l.nama_layanan, 
                        COUNT(p.id) as jumlah,
                        COALESCE(SUM(p.berat_aktual), SUM(p.berat_estimasi)) as total_kg,
                        COALESCE(SUM(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE 0 END), 0) as omset
                        FROM layanan l 
                        LEFT JOIN pesanan p ON l.id = p.layanan_id AND $filter_layanan
                        GROUP BY l.id 
                        ORDER BY jumlah DESC";
                        
                if (!empty($params)) {
                    $stmt = mysqli_prepare($koneksi, $query_volume);
                    // Need to duplicate params if used multiple times or carefully manage bindings. Since we use $filter_layanan once in JOIN condition.
                    mysqli_stmt_bind_param($stmt, $types, ...$params);
                    mysqli_stmt_execute($stmt);
                    $result_volume = mysqli_stmt_get_result($stmt);
                } else {
                    $result_volume = mysqli_query($koneksi, $query_volume);
                }
                
                while ($row = mysqli_fetch_assoc($result_volume)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= number_format($row['total_kg'], 1, ',', '.') ?> kg</td>
                    <td>Rp <?= number_format($row['omset'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('periode').addEventListener('change', function() {
    const custom = document.getElementById('customDates');
    custom.style.display = this.value === 'custom' ? 'flex' : 'none';
});
</script>

        </div><!-- admin-content -->
    </div><!-- admin-main -->
    <script src="/kiki_laundry/assets/js/main.js"></script>
</body>
</html>
