<?php
include 'koneksi.php';

$result = $koneksi->query("SELECT pesanan.id, produk.nama, pesanan.jumlah, pesanan.total_harga, pesanan.tanggal 
                           FROM pesanan 
                           JOIN produk ON pesanan.produk_id = produk.id
                           ORDER BY pesanan.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <style>
        body { font-family: Arial; text-align: center; }
        table { margin: auto; border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Daftar Pesanan</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['jumlah']; ?></td>
            <td>Rp <?php echo number_format($row['total_harga'],0,",","."); ?></td>
            <td><?php echo $row['tanggal']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
