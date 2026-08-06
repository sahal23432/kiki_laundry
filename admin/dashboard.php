<?php
$page_title = 'Dashboard Admin';
require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../koneksi.php';

// Stats queries
$q1 = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM pesanan WHERE DATE(created_at) = CURDATE()");
$stat1 = mysqli_fetch_assoc($q1)['count'];

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM pesanan WHERE status = 'menunggu'");
$stat2 = mysqli_fetch_assoc($q2)['count'];

$q3 = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM pesanan WHERE status = 'diproses'");
$stat3 = mysqli_fetch_assoc($q3)['count'];

$q4 = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM pesanan WHERE status = 'selesai' AND DATE(updated_at) = CURDATE()");
$stat4 = mysqli_fetch_assoc($q4)['count'];
?>

<div class="container mt-3">
    <div class="grid-4 mb-3">
        <div class="stat-card card text-center">
            <div class="icon mb-2" style="color: #3B82F6; font-size: 2rem;"><i class="fas fa-calendar-day"></i></div>
            <div class="number" style="font-size: 2rem; font-weight: bold;"><?php echo $stat1; ?></div>
            <div class="label">Pesanan Hari Ini</div>
        </div>
        <div class="stat-card card text-center">
            <div class="icon mb-2" style="color: #F59E0B; font-size: 2rem;"><i class="fas fa-clock"></i></div>
            <div class="number" style="font-size: 2rem; font-weight: bold;"><?php echo $stat2; ?></div>
            <div class="label">Menunggu Konfirmasi</div>
        </div>
        <div class="stat-card card text-center">
            <div class="icon mb-2" style="color: #06B6D4; font-size: 2rem;"><i class="fas fa-spinner"></i></div>
            <div class="number" style="font-size: 2rem; font-weight: bold;"><?php echo $stat3; ?></div>
            <div class="label">Sedang Diproses</div>
        </div>
        <div class="stat-card card text-center">
            <div class="icon mb-2" style="color: #10B981; font-size: 2rem;"><i class="fas fa-check-circle"></i></div>
            <div class="number" style="font-size: 2rem; font-weight: bold;"><?php echo $stat4; ?></div>
            <div class="label">Selesai Hari Ini</div>
        </div>
    </div>

    <div class="card mt-3">
        <h3>Pesanan Menunggu Konfirmasi</h3>
        <?php
        $query = "SELECT p.*, u.nama as nama_pelanggan, u.no_hp, l.nama_layanan 
                  FROM pesanan p 
                  JOIN users u ON p.user_id = u.id 
                  JOIN layanan l ON p.layanan_id = l.id 
                  WHERE p.status = 'menunggu' 
                  ORDER BY p.created_at ASC";
        $result = mysqli_query($koneksi, $query);
        
        if (mysqli_num_rows($result) > 0):
        ?>
        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>No HP</th>
                        <th>Layanan</th>
                        <th>Berat Est.</th>
                        <th>Alamat Jemput</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                        <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                        <td><?php echo $row['berat_estimasi']; ?> kg</td>
                        <td><?php echo htmlspecialchars($row['alamat_jemput']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="/kiki_laundry/admin/kelola_pesanan.php?action=konfirmasi&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Konfirmasi</a>
                            <a href="/kiki_laundry/admin/kelola_pesanan.php?search=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center mt-3 mb-3">
            <i class="fas fa-check-circle" style="font-size: 3rem; color: #10B981; margin-bottom: 1rem; display:block;"></i>
            <p>Tidak ada pesanan menunggu konfirmasi</p>
        </div>
        <?php endif; ?>
    </div>
</div>

        </div><!-- admin-content -->
    </div><!-- admin-main -->
    <script src="/kiki_laundry/assets/js/main.js"></script>
</body>
</html>
