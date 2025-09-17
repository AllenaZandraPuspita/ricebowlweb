<?php
$koneksi = new mysqli("localhost", "root", "", "db_ricebowl");
$pesanan = $koneksi->query("SELECT p.id, pr.nama AS produk, p.nama_pembeli, p.alamat, p.jumlah, p.tanggal 
                            FROM pesanan p 
                            JOIN produk pr ON p.produk_id = pr.id 
                            ORDER BY p.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Pesanan Rice Bowl</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .menu-admin { margin-bottom: 20px; }
        .menu-admin a {
            display: inline-block;
            padding: 8px 12px;
            margin-right: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .menu-admin a:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>📋 Panel Admin Rice Bowl</h1>

    <div class="menu-admin">
        <a href="tambah_produk.php">➕ Tambah Produk</a>
        <a href="kelola_produk.php">📦 Kelola Produk</a>
        <a href="index.php">⬅️ Kembali ke Menu Pembeli</a>
    </div>

    <h2>Daftar Pesanan</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Produk</th>
            <th>Nama Pembeli</th>
            <th>Alamat</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
        </tr>
        <?php while($row = $pesanan->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['produk']; ?></td>
                <td><?php echo $row['nama_pembeli']; ?></td>
                <td><?php echo $row['alamat']; ?></td>
                <td><?php echo $row['jumlah']; ?></td>
                <td><?php echo $row['tanggal']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
