<?php
include 'koneksi.php';

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

$data = mysqli_query($koneksi,"
SELECT *
FROM kategori
WHERE nama_kategori LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Kategori</title>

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
<i class='bx bxs-dashboard'></i>
Dashboard
</a>

<a href="barang.php">
<i class='bx bx-package'></i>
Barang
</a>

<a href="kategori.php" class="active">
<i class='bx bx-category'></i>
Kategori
</a>

<a href="transaksi.php">
<i class='bx bx-transfer'></i>
Transaksi
</a>

<a href="laporan.php">
<i class='bx bx-file'></i>
Laporan
</a>

<a href="logout.php">
<i class='bx bx-log-out'></i>
Logout
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h2>Data Kategori</h2>

<a href="tambah_kategori.php" class="btn btn-primary">

<i class='bx bx-plus'></i>

Tambah Kategori

</a>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari kategori..."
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

<th>Nama Kategori</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_kategori']; ?></td>

<td><?= $row['nama_kategori']; ?></td>

<td>

<a href="edit_kategori.php?id=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_kategori.php?id=<?= $row['id_kategori']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus kategori?')">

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