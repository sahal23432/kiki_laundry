<?php
$page_title = 'Layanan Kami';
$page_description = 'Pilih layanan yang sesuai kebutuhan Anda di Kiki Laundry.';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section container">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">Layanan Kami</h1>
        <p class="text-gray-600 text-lg">Pilih layanan yang sesuai kebutuhan Anda</p>
    </div>

    <div class="grid grid-3 gap-6">
        <?php
        $query = "SELECT * FROM layanan WHERE status_aktif = 1 ORDER BY id ASC";
        $result = mysqli_query($koneksi, $query);
        
        if($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $icon = htmlspecialchars($row['ikon'] ?: 'fas fa-tshirt');
                $nama = htmlspecialchars($row['nama_layanan']);
                $deskripsi = htmlspecialchars($row['deskripsi']);
                $harga = number_format($row['harga_per_kg'], 0, ',', '.');
                $waktu = htmlspecialchars($row['estimasi_waktu']);
                
                echo "
                <div class='card service-card'>
                    <div class='service-icon mb-4 flex justify-center text-5xl text-primary'><i class='$icon'></i></div>
                    <h3 class='service-name text-2xl font-bold mb-3 text-center'>$nama</h3>
                    <p class='text-gray-600 mb-6 text-center'>$deskripsi</p>
                    <div class='service-price text-xl font-bold text-red-600 mb-3 text-center'>Rp $harga / kg</div>
                    <div class='service-time text-sm text-gray-500 mb-6 text-center'><i class='fas fa-clock mr-2'></i>$waktu</div>
                    <a href='pemesanan.php?layanan_id={$row['id']}' class='btn btn-primary btn-block text-center'>Pesan Layanan Ini</a>
                </div>
                ";
            }
        } else {
            echo "<p class='col-span-3 text-center text-gray-500'>Maaf, belum ada layanan yang tersedia saat ini.</p>";
        }
        ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
