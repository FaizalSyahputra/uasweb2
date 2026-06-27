<?php
include 'koneksi.php';
$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

$data = mysqli_query($koneksi,"
SELECT
barang.*,
kategori.nama_kategori
FROM barang
JOIN kategori
ON barang.id_kategori = kategori.id_kategori
WHERE
barang.nama_barang LIKE '%$cari%'
OR kategori.nama_kategori LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Barang</title>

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

    <a href="barang.php" class="active">
        <i class='bx bx-package'></i> Barang
    </a>

    <a href="kategori.php">
        <i class='bx bx-category'></i> Kategori
    </a>

    <a href="transaksi.php">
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

<h2>Data Barang</h2>

<a href="tambah_barang.php" class="btn btn-primary">
<i class='bx bx-plus'></i>
Tambah Barang
</a>

</div>
<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari barang..."
value="<?= $cari ?>">

<button class="btn btn-primary">

<i class='bx bx-search'></i>

Cari

</button>

</div>

</form>
<div class="table-box">

<table>

<thead>

<tr>

<th>ID</th>

<th>Nama Barang</th>

<th>Harga</th>

<th>Stok</th>

<th>Stok Minimum</th>

<th>Kategori</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_barang']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td>Rp <?= number_format($row['harga']); ?></td>

<td><?= $row['stok']; ?></td>

<td><?= $row['stok_minimum']; ?></td>

<td><?= $row['nama_kategori']; ?></td>

<td>

<a href="edit_barang.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a
href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus barang ini?')">

<i class='bx bx-trash'></i>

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