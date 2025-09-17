<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produk_id     = $_POST['produk_id'];
    $nama_pembeli  = $_POST['nama_pembeli'];
    $alamat        = $_POST['alamat'];
    $jumlah        = $_POST['jumlah'];
    $tanggal       = date("Y-m-d H:i:s");

    // Ambil data produk
    $result = $koneksi->query("SELECT nama, harga FROM produk WHERE id = '$produk_id'");
    $row    = $result->fetch_assoc();
    $produk = $row['nama'];
    $harga  = $row['harga'];

    // Hitung total harga
    $total_harga = $harga * $jumlah;

    // Simpan ke tabel pesanan
    $sql = "INSERT INTO pesanan (produk_id, nama_pembeli, alamat, jumlah, total_harga, tanggal) 
            VALUES ('$produk_id', '$nama_pembeli', '$alamat', '$jumlah', '$total_harga', '$tanggal')";

    if ($koneksi->query($sql) === TRUE) {
        // Nomor WhatsApp tujuan (ganti dengan nomor kamu, format internasional tanpa +)
        $wa_nomor = "628123456789";

        // Format pesan
        $pesan = "Halo Admin, ada pesanan baru:%0A".
                 "Nama: $nama_pembeli%0A".
                 "Alamat: $alamat%0A".
                 "Produk: $produk%0A".
                 "Jumlah: $jumlah%0A".
                 "Total: Rp " . number_format($total_harga,0,",",".");

        // Redirect ke WhatsApp
        header("Location: https://wa.me/$wa_nomor?text=$pesan");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
}
?>
