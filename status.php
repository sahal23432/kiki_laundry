<?php
$page_title = 'Status Pesanan';
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/config/session.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];
?>

<section class="section container">
    <h1 class="text-3xl font-bold mb-6">Status Pesanan Anda</h1>
    
    <?php
    $flash = getFlash();
    if($flash) {
        echo "<div class='alert alert-{$flash['type']} mb-6 p-4 rounded bg-green-100 text-green-800 border border-green-200'>{$flash['message']}</div>";
    }
    ?>

    <?php
    // Stat counts
    $stmt = $koneksi->prepare("SELECT status, COUNT(*) as count FROM pesanan WHERE user_id = ? GROUP BY status");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $stats = ['Menunggu' => 0, 'Diproses' => 0, 'Selesai' => 0];
    $total = 0;
    while($row = $res->fetch_assoc()) {
        $stats[$row['status']] += $row['count'];
        $total += $row['count'];
    }
    ?>
    
    <div class="grid grid-4 gap-4 mb-8">
        <div class="card bg-blue-50 border border-blue-200 p-4 text-center">
            <div class="text-sm text-gray-500 font-bold uppercase">Total Pesanan</div>
            <div class="text-3xl font-bold text-blue-600"><?php echo $total; ?></div>
        </div>
        <div class="card bg-yellow-50 border border-yellow-200 p-4 text-center">
            <div class="text-sm text-gray-500 font-bold uppercase">Menunggu</div>
            <div class="text-3xl font-bold text-yellow-600"><?php echo $stats['Menunggu'] ?? 0; ?></div>
        </div>
        <div class="card bg-purple-50 border border-purple-200 p-4 text-center">
            <div class="text-sm text-gray-500 font-bold uppercase">Diproses</div>
            <div class="text-3xl font-bold text-purple-600"><?php echo $stats['Diproses'] ?? 0; ?></div>
        </div>
        <div class="card bg-green-50 border border-green-200 p-4 text-center">
            <div class="text-sm text-gray-500 font-bold uppercase">Selesai</div>
            <div class="text-3xl font-bold text-green-600"><?php echo $stats['Selesai'] ?? 0; ?></div>
        </div>
    </div>

    <div class="card p-6 overflow-hidden">
        <div class="table-responsive overflow-x-auto">
            <table class="table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-3">No. Trx</th>
                        <th class="p-3">Layanan</th>
                        <th class="p-3">Berat Est.</th>
                        <th class="p-3">Total Harga</th>
                        <th class="p-3">Status Pesanan</th>
                        <th class="p-3">Pembayaran</th>
                        <th class="p-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, l.nama_layanan, l.harga_per_kg,
                              (SELECT pb.status FROM pembayaran pb WHERE pb.pesanan_id = p.id ORDER BY pb.id DESC LIMIT 1) as status_bayar
                              FROM pesanan p 
                              JOIN layanan l ON p.layanan_id = l.id 
                              WHERE p.user_id = ? 
                              ORDER BY p.created_at DESC";
                    $stmt = $koneksi->prepare($query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $status_class = match($row['status']) {
                                'Menunggu' => 'badge-warning bg-yellow-100 text-yellow-800',
                                'Diproses' => 'badge-info bg-blue-100 text-blue-800',
                                'Selesai' => 'badge-success bg-green-100 text-green-800',
                                'Dibatalkan' => 'badge-danger bg-red-100 text-red-800',
                                default => 'badge bg-gray-100 text-gray-800'
                            };
                            
                            $bayar_status = $row['status_bayar'] ?? 'Belum Bayar';
                            $bayar_class = ($bayar_status == 'Lunas') ? 'badge-success bg-green-100 text-green-800' : 'badge-warning bg-yellow-100 text-yellow-800';
                            
                            $tanggal = date('d M Y H:i', strtotime($row['created_at']));
                            
                            echo "<tr class='border-b hover:bg-gray-50'>
                                <td class='p-3 font-mono text-sm'>#TRX-{$row['id']}</td>
                                <td class='p-3'>{$row['nama_layanan']}</td>
                                <td class='p-3'>{$row['berat_estimasi']} kg</td>
                                <td class='p-3 font-bold'>Rp " . number_format($row['total_harga'],0,',','.') . "</td>
                                <td class='p-3'><span class='px-2 py-1 rounded text-xs font-bold $status_class'>{$row['status']}</span></td>
                                <td class='p-3'><span class='px-2 py-1 rounded text-xs font-bold $bayar_class'>{$bayar_status}</span></td>
                                <td class='p-3 text-sm text-gray-500'>{$tanggal}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center p-8 text-gray-500'>
                            Belum ada pesanan.<br>
                            <a href='pemesanan.php' class='btn btn-primary mt-4 inline-block'>Buat Pesanan Sekarang</a>
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
