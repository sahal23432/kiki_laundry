<?php
$page_title = 'Beranda';
$page_description = 'Laundry Bersih, Hidup Tenang. Layanan laundry profesional dengan antar jemput gratis.';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content text-center">
        <h1 class="hero-title animate-slide-up stagger-1">Laundry Bersih, Hidup Tenang</h1>
        <p class="hero-subtitle animate-slide-up stagger-2">Layanan laundry profesional dengan antar jemput gratis. Bersih, wangi, dan tepat waktu.</p>
        <div class="hero-cta animate-slide-up stagger-3 flex flex-center gap-4 mt-8">
            <a href="pemesanan.php" class="btn btn-primary btn-lg">Pesan Sekarang</a>
            <a href="layanan.php" class="btn btn-outline btn-lg">Lihat Layanan</a>
        </div>
    </div>
</section>

<!-- Layanan Unggulan -->
<section class="section container">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold mb-4" data-animate="slide-up">Layanan Kami</h2>
        <p class="text-gray-600 max-w-2xl mx-auto" data-animate="slide-up">Solusi kebersihan untuk setiap kebutuhan Anda.</p>
    </div>
    <div class="grid grid-3 gap-6">
        <?php
        $query = "SELECT * FROM layanan WHERE status_aktif = 1 ORDER BY id ASC LIMIT 3";
        $result = mysqli_query($koneksi, $query);
        $delay = 1;
        if($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $icon = htmlspecialchars($row['ikon'] ?: 'fas fa-tshirt');
                $nama = htmlspecialchars($row['nama_layanan']);
                $deskripsi = htmlspecialchars(substr($row['deskripsi'], 0, 100) . '...');
                $harga = number_format($row['harga_per_kg'], 0, ',', '.');
                $waktu = htmlspecialchars($row['estimasi_waktu']);
                echo "
                <div class='card service-card animate-slide-up stagger-$delay' data-animate='slide-up'>
                    <div class='service-icon mb-4'><i class='$icon text-primary text-4xl'></i></div>
                    <h3 class='service-name text-xl font-bold mb-2'>$nama</h3>
                    <p class='text-gray-600 mb-4'>$deskripsi</p>
                    <div class='service-price text-lg font-bold text-red-600 mb-2'>Rp $harga / kg</div>
                    <div class='service-time text-sm text-gray-500 mb-4'><i class='fas fa-clock mr-2'></i>$waktu</div>
                    <a href='pemesanan.php?layanan_id={$row['id']}' class='btn btn-primary btn-block'>Pesan</a>
                </div>
                ";
                $delay++;
            }
        } else {
            echo "<p class='text-center col-span-3 text-gray-500'>Belum ada layanan yang tersedia.</p>";
        }
        ?>
    </div>
</section>

<!-- Cara Kerja -->
<section class="section bg-gray-50 steps-section">
    <div class="container">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4" data-animate="slide-up">Cara Kerja</h2>
            <p class="text-gray-600" data-animate="slide-up">Tiga langkah mudah untuk cucian bersih</p>
        </div>
        <div class="grid grid-3 gap-8 text-center">
            <div class="step-item" data-animate="slide-up">
                <div class="step-icon mb-4"><i class="fas fa-mobile-alt text-5xl text-primary"></i></div>
                <h3 class="text-xl font-bold mb-2">1. Pesan Online</h3>
                <p class="text-gray-600 step-content">Isi formulir pemesanan online, pilih layanan yang Anda butuhkan.</p>
            </div>
            <div class="step-item" data-animate="slide-up">
                <div class="step-icon mb-4"><i class="fas fa-truck text-5xl text-primary"></i></div>
                <h3 class="text-xl font-bold mb-2">2. Kami Jemput</h3>
                <p class="text-gray-600 step-content">Tim kami akan menjemput pakaian Anda di lokasi.</p>
            </div>
            <div class="step-item" data-animate="slide-up">
                <div class="step-icon mb-4"><i class="fas fa-check-circle text-5xl text-primary"></i></div>
                <h3 class="text-xl font-bold mb-2">3. Bersih & Antar</h3>
                <p class="text-gray-600 step-content">Pakaian bersih dan wangi kami antarkan kembali.</p>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Kiki Laundry -->
<section class="section container">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold mb-4" data-animate="slide-up">Kenapa Kiki Laundry</h2>
    </div>
    <div class="grid grid-4 gap-6 text-center">
        <div class="card" data-animate="slide-up">
            <i class="fas fa-shipping-fast text-4xl text-primary mb-4"></i>
            <h3 class="font-bold mb-2">Antar Jemput Gratis</h3>
        </div>
        <div class="card" data-animate="slide-up">
            <i class="fas fa-spray-can text-4xl text-primary mb-4"></i>
            <h3 class="font-bold mb-2">Pewangi Premium</h3>
        </div>
        <div class="card" data-animate="slide-up">
            <i class="fas fa-clock text-4xl text-primary mb-4"></i>
            <h3 class="font-bold mb-2">Tepat Waktu</h3>
        </div>
        <div class="card" data-animate="slide-up">
            <i class="fas fa-tag text-4xl text-primary mb-4"></i>
            <h3 class="font-bold mb-2">Harga Terjangkau</h3>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="section bg-red-600 text-white text-center">
    <div class="container" data-animate="slide-up">
        <h2 class="text-3xl font-bold mb-6">Siap mencuci? Pesan sekarang dan nikmati layanan terbaik!</h2>
        <a href="pemesanan.php" class="btn bg-white text-red-600 hover:bg-gray-100 btn-lg font-bold">Pesan Sekarang</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>