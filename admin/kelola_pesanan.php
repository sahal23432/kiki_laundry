<?php
$page_title = 'Kelola Pesanan';
require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../koneksi.php';

// Handle konfirmasi from URL
if (isset($_GET['action']) && $_GET['action'] === 'konfirmasi' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status = 'diproses' WHERE id = ? AND status = 'menunggu'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pesanan berhasil dikonfirmasi.'];
    header('Location: /kiki_laundry/admin/kelola_pesanan.php');
    exit;
}

$where = "1=1";
$params = [];
$types = '';

if (!empty($_GET['status']) && $_GET['status'] !== 'semua') {
    $where .= " AND p.status = ?";
    $params[] = $_GET['status'];
    $types .= 's';
}
if (!empty($_GET['search'])) {
    $where .= " AND (u.nama LIKE ? OR u.no_hp LIKE ? OR p.id = ?)";
    $search = '%' . $_GET['search'] . '%';
    $search_id = intval($_GET['search']);
    $params[] = $search;
    $params[] = $search;
    $params[] = $search_id;
    $types .= 'ssi';
}

$query = "SELECT p.*, u.nama as nama_pelanggan, u.no_hp, u.email, l.nama_layanan, l.harga_per_kg,
          (SELECT pb.status FROM pembayaran pb WHERE pb.pesanan_id = p.id ORDER BY pb.id DESC LIMIT 1) as status_bayar
          FROM pesanan p 
          JOIN users u ON p.user_id = u.id 
          JOIN layanan l ON p.layanan_id = l.id 
          WHERE $where 
          ORDER BY p.created_at DESC";

$stmt = mysqli_prepare($koneksi, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="container mt-3">
    <div class="card mb-3">
        <form method="GET" class="flex-between">
            <div class="flex" style="gap: 1rem;">
                <select name="status" class="form-control" style="width: auto;">
                    <option value="semua">Semua Status</option>
                    <option value="menunggu" <?php echo (isset($_GET['status']) && $_GET['status'] == 'menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="diproses" <?php echo (isset($_GET['status']) && $_GET['status'] == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="selesai" <?php echo (isset($_GET['status']) && $_GET['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                    <option value="dibatalkan" <?php echo (isset($_GET['status']) && $_GET['status'] == 'dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
                <input type="text" name="search" class="form-control" placeholder="Cari nama / no HP / ID" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" style="width: 250px;">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Berat Est.</th>
                        <th>Berat Aktual</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>Bayar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['nama_pelanggan']); ?><br>
                            <small style="color: #64748B;"><?php echo htmlspecialchars($row['no_hp']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                        <td><?php echo $row['berat_estimasi']; ?> kg</td>
                        <td><?php echo $row['berat_aktual'] ? $row['berat_aktual'].' kg' : '-'; ?></td>
                        <td>
                            <?php
                            $badge = 'info';
                            if($row['status'] == 'menunggu') $badge = 'warning';
                            if($row['status'] == 'selesai') $badge = 'success';
                            if($row['status'] == 'dibatalkan') $badge = 'danger';
                            ?>
                            <span class="badge badge-<?php echo $badge; ?>"><?php echo ucfirst($row['status']); ?></span>
                        </td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if ($row['status_bayar'] == 'lunas'): ?>
                                <span class="badge badge-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <div class="flex" style="gap: 5px;">
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('modal-<?php echo $row['id']; ?>')">Edit</button>
                                
                                <?php if ($row['status'] === 'menunggu'): ?>
                                <form action="/kiki_laundry/admin/proses/proses_pesanan.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="pesanan_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="new_status" value="diproses">
                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi</button>
                                </form>
                                <?php endif; ?>

                                <?php if ($row['status'] === 'diproses'): ?>
                                <form action="/kiki_laundry/admin/proses/proses_pesanan.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="pesanan_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="new_status" value="selesai">
                                    <button type="submit" class="btn btn-success btn-sm">Selesai</button>
                                </form>
                                <?php endif; ?>
                                
                                <?php if ($row['status'] !== 'selesai' && $row['status'] !== 'dibatalkan'): ?>
                                <form action="/kiki_laundry/admin/proses/proses_pesanan.php" method="POST" style="display:inline;" onsubmit="return confirm('Batalkan pesanan ini?');">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="pesanan_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="new_status" value="dibatalkan">
                                    <button type="submit" class="btn btn-danger btn-sm">Batal</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Modal Edit <?php echo $row['id']; ?> -->
                    <div id="modal-<?php echo $row['id']; ?>" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
                        <div class="modal card" style="width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                            <div class="flex-between mb-3">
                                <h3>Edit Pesanan #<?php echo $row['id']; ?></h3>
                                <button type="button" class="btn btn-sm btn-danger" onclick="closeModal('modal-<?php echo $row['id']; ?>')">&times;</button>
                            </div>
                            <form action="/kiki_laundry/admin/proses/proses_pesanan.php" method="POST">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="pesanan_id" value="<?php echo $row['id']; ?>">
                                
                                <div class="form-group mb-3">
                                    <label>Status Pesanan</label>
                                    <select name="status" class="form-control">
                                        <option value="menunggu" <?php echo $row['status']=='menunggu'?'selected':''; ?>>Menunggu</option>
                                        <option value="diproses" <?php echo $row['status']=='diproses'?'selected':''; ?>>Diproses</option>
                                        <option value="selesai" <?php echo $row['status']=='selesai'?'selected':''; ?>>Selesai</option>
                                        <option value="dibatalkan" <?php echo $row['status']=='dibatalkan'?'selected':''; ?>>Dibatalkan</option>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Berat Aktual (kg)</label>
                                    <input type="number" step="0.1" name="berat_aktual" class="form-control" value="<?php echo $row['berat_aktual'] ?: $row['berat_estimasi']; ?>" id="berat-<?php echo $row['id']; ?>" onchange="updateTotal(<?php echo $row['id']; ?>, <?php echo $row['harga_per_kg']; ?>)">
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Total Harga (Rp)</label>
                                    <input type="number" name="total_harga" class="form-control" value="<?php echo $row['total_harga']; ?>" id="total-<?php echo $row['id']; ?>">
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Status Pembayaran</label>
                                    <select name="status_bayar" class="form-control">
                                        <option value="belum" <?php echo $row['status_bayar']=='belum'?'selected':''; ?>>Belum Lunas</option>
                                        <option value="lunas" <?php echo $row['status_bayar']=='lunas'?'selected':''; ?>>Lunas</option>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label>Metode Pembayaran</label>
                                    <select name="metode_bayar" class="form-control">
                                        <option value="tunai">Tunai</option>
                                        <option value="transfer">Transfer</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
function updateTotal(id, harga_per_kg) {
    const berat = parseFloat(document.getElementById('berat-'+id).value) || 0;
    const total = berat * harga_per_kg;
    document.getElementById('total-'+id).value = total;
}
</script>

        </div><!-- admin-content -->
    </div><!-- admin-main -->
    <script src="/kiki_laundry/assets/js/main.js"></script>
</body>
</html>
