    <?php
include 'koneksi.php';

$data = mysqli_query($koneksi,"
SELECT
transaksi.*,
barang.nama_barang
FROM transaksi
JOIN barang
ON transaksi.id_barang = barang.id_barang
ORDER BY transaksi.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="sidebar">

<div class="logo">
INVENTRA
<span>Inventory System</span>
</div>

<div class="menu">

<a href="index.php">
<i class='bx bxs-dashboard'></i> Dashboard
</a>

<a href="barang.php">
<i class='bx bx-package'></i> Barang
</a>

<a href="kategori.php">
<i class='bx bx-category'></i> Kategori
</a>

<a href="transaksi.php" class="active">
<i class='bx bx-transfer'></i> Transaksi
</a>

<a href="laporan.php">
<i class='bx bx-file'></i> Laporan
</a>

<a href="logout.php">
<i class='bx bx-log-out'></i> Logout
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h2>Data Transaksi</h2>

<a href="tambah_transaksi.php" class="btn btn-primary">
<i class='bx bx-plus'></i>
Tambah Transaksi
</a>

</div>

<div class="table-box">

<table>

<thead>

<tr>

<th>ID</th>

<th>Barang</th>

<th>Tanggal</th>

<th>Jenis</th>

<th>Jumlah</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_transaksi']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td><?= $row['jenis']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td>

<a href="edit_transaksi.php?id=<?= $row['id_transaksi']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_transaksi.php?id=<?= $row['id_transaksi']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus transaksi ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>

</html>