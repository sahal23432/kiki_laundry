<?php
$page_title = 'Pesan Layanan';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/session.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];
$user_alamat = '';
$user_query = mysqli_query($koneksi, "SELECT alamat FROM users WHERE id = '$user_id'");
if($user_query && mysqli_num_rows($user_query) > 0) {
    $u = mysqli_fetch_assoc($user_query);
    $user_alamat = $u['alamat'];
}

$selected_layanan = isset($_GET['layanan_id']) ? (int)$_GET['layanan_id'] : 0;
?>

<section class="section container max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-center">Buat Pesanan Baru</h1>
    
    <div class="card p-6">
        <form action="/kiki_laundry/proses/proses_pesanan.php" method="POST">
            <div class="form-group mb-4">
                <label class="block font-bold mb-2">Jenis Layanan</label>
                <select name="layanan_id" id="layanan_id" class="form-control" required>
                    <option value="">-- Pilih Layanan --</option>
                    <?php
                    $layanan_query = "SELECT * FROM layanan WHERE status_aktif = 1";
                    $layanan_result = mysqli_query($koneksi, $layanan_query);
                    while($l = mysqli_fetch_assoc($layanan_result)) {
                        $sel = ($selected_layanan == $l['id']) ? 'selected' : '';
                        echo "<option value='{$l['id']}' data-harga='{$l['harga_per_kg']}' $sel>{$l['nama_layanan']} - Rp " . number_format($l['harga_per_kg'],0,',','.') . " / kg</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group mb-4">
                <label class="block font-bold mb-2">Berat Estimasi (kg)</label>
                <input type="number" name="berat_estimasi" id="berat_estimasi" class="form-control" min="1" step="0.5" required>
            </div>
            
            <div class="form-group mb-4">
                <label class="block font-bold mb-2">Alamat Jemput</label>
                <textarea name="alamat_jemput" id="alamat_jemput" class="form-control" rows="3" required><?php echo htmlspecialchars($user_alamat); ?></textarea>
            </div>
            
            <div class="form-group mb-4">
                <label class="block font-bold mb-2">Alamat Antar</label>
                <div class="mb-2 flex items-center">
                    <input type="checkbox" id="same_address" class="mr-2">
                    <label for="same_address" class="text-sm">Sama dengan alamat jemput</label>
                </div>
                <textarea name="alamat_antar" id="alamat_antar" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="form-group mb-6">
                <label class="block font-bold mb-2">Catatan (Opsional)</label>
                <textarea name="catatan" class="form-control" rows="2"></textarea>
            </div>
            
            <div class="bg-gray-100 p-4 rounded-lg mb-6 flex-between">
                <span class="font-bold text-lg">Estimasi Harga:</span>
                <span id="estimasiHarga" class="font-bold text-2xl text-red-600">Rp 0</span>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-lg">Kirim Pesanan</button>
        </form>
    </div>
</section>

<script>
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    const layananSelect = document.getElementById('layanan_id');
    const beratInput = document.getElementById('berat_estimasi');
    const estimasiHarga = document.getElementById('estimasiHarga');
    
    function updateHarga() {
        if(layananSelect.selectedIndex < 0) return;
        const selectedOption = layananSelect.options[layananSelect.selectedIndex];
        const harga = parseFloat(selectedOption.dataset.harga) || 0;
        const berat = parseFloat(beratInput.value) || 0;
        estimasiHarga.textContent = formatRupiah(harga * berat);
    }
    
    layananSelect.addEventListener('change', updateHarga);
    beratInput.addEventListener('input', updateHarga);
    
    // Checkbox sama dengan alamat jemput
    document.getElementById('same_address').addEventListener('change', function(e) {
        if(e.target.checked) {
            document.getElementById('alamat_antar').value = document.getElementById('alamat_jemput').value;
        }
    });

    // Run once on load if pre-selected
    updateHarga();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
