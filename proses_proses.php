<?php
// Memanggil file koneksi
include 'koneksi.php';

// Menangkap data jika tombol submit ('pesan') ditekan
if(isset($_POST['pesan'])){
    $nama     = $_POST['nama_pelanggan'];
    $nohp     = $_POST['no_hp'];
    $layanan  = $_POST['layanan'];
    $berat    = $_POST['berat_estimasi'];
    $alamat   = $_POST['alamat'];

    // Query untuk menyimpan data ke tabel pesanan
    $query = "INSERT INTO pesanan (nama_pelanggan, no_hp, layanan, berat_estimasi, alamat) 
              VALUES ('$nama', '$nohp', '$layanan', '$berat', '$alamat')";
    
    $simpan = mysqli_query($koneksi, $query);

    if($simpan){
        echo "<script>
                alert('Pemesanan berhasil dilakukan! Kiki Laundry akan segera menghubungi Anda.');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Pemesanan gagal: " . mysqli_error($koneksi) . "');
                window.location='index.php';
              </script>";
    }
}
?>