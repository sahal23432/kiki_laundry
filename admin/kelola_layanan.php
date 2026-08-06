<?php
$page_title = 'Kelola Layanan';
require_once __DIR__ . '/../includes/admin_header.php';
require_once __DIR__ . '/../koneksi.php';

$query = "SELECT * FROM layanan ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container mt-3">
    <div class="card mb-3 flex-between">
        <h3 style="margin: 0;">Daftar Layanan</h3>
        <button class="btn btn-primary" onclick="openModal('modalTambah')"><i class="fas fa-plus"></i> Tambah Layanan</button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ikon</th>
                        <th>Nama Layanan</th>
                        <th>Deskripsi</th>
                        <th>Harga/Kg</th>
                        <th>Est. Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><i class="<?php echo htmlspecialchars($row['ikon']); ?>" style="font-size: 1.5rem;"></i></td>
                        <td><?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                        <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                        <td>Rp <?php echo number_format($row['harga_per_kg'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($row['estimasi_waktu']); ?></td>
                        <td>
                            <?php if ($row['status_aktif']): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="flex" style="gap: 5px;">
                                <button type="button" class="btn btn-primary btn-sm" onclick="openModal('modalEdit-<?php echo $row['id']; ?>')">Edit</button>
                                
                                <form action="/kiki_laundry/admin/proses/proses_layanan.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="layanan_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-warning btn-sm">Toggle</button>
                                </form>
                                
                                <form action="/kiki_laundry/admin/proses/proses_layanan.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus layanan ini?');">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="layanan_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div id="modalEdit-<?php echo $row['id']; ?>" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
                        <div class="modal card" style="width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
                            <div class="flex-between mb-3">
                                <h3>Edit Layanan</h3>
                                <button type="button" class="btn btn-sm btn-danger" onclick="closeModal('modalEdit-<?php echo $row['id']; ?>')">&times;</button>
                            </div>
                            <form action="/kiki_laundry/admin/proses/proses_layanan.php" method="POST">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="layanan_id" value="<?php echo $row['id']; ?>">
                                
                                <div class="form-group mb-3">
                                    <label>Nama Layanan</label>
                                    <input type="text" name="nama_layanan" class="form-control" value="<?php echo htmlspecialchars($row['nama_layanan']); ?>" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" required><?php echo htmlspecialchars($row['deskripsi']); ?></textarea>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Harga per Kg (Rp)</label>
                                    <input type="number" name="harga_per_kg" class="form-control" value="<?php echo $row['harga_per_kg']; ?>" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Estimasi Waktu</label>
                                    <input type="text" name="estimasi_waktu" class="form-control" value="<?php echo htmlspecialchars($row['estimasi_waktu']); ?>" required placeholder="Misal: 2-3 Hari">
                                </div>
                                <div class="form-group mb-3">
                                    <label>Ikon (FontAwesome Class)</label>
                                    <input type="text" name="ikon" class="form-control" value="<?php echo htmlspecialchars($row['ikon']); ?>" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100" style="width: 100%;">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tambah Modal -->
<div id="modalTambah" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
    <div class="modal card" style="width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
        <div class="flex-between mb-3">
            <h3>Tambah Layanan Baru</h3>
            <button type="button" class="btn btn-sm btn-danger" onclick="closeModal('modalTambah')">&times;</button>
        </div>
        <form action="/kiki_laundry/admin/proses/proses_layanan.php" method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="form-group mb-3">
                <label>Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>
            <div class="form-group mb-3">
                <label>Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Estimasi Waktu</label>
                <input type="text" name="estimasi_waktu" class="form-control" required placeholder="Misal: 2-3 Hari">
            </div>
            <div class="form-group mb-3">
                <label>Ikon (FontAwesome Class)</label>
                <input type="text" name="ikon" class="form-control" required placeholder="fas fa-tshirt">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan</button>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
</script>

        </div><!-- admin-content -->
    </div><!-- admin-main -->
    <script src="/kiki_laundry/assets/js/main.js"></script>
</body>
</html>
