<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query($koneksi,"
    INSERT INTO kategori(nama_kategori)
    VALUES('$nama')
    ");

    echo "<script>
    alert('Kategori berhasil ditambahkan');
    window.location='kategori.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Kategori</title>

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

<a href="kategori.php" class="active">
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

<h2 class="mb-4">Tambah Kategori</h2>

<div class="table-box">

<div class="form-box">

<form method="POST">

<div class="mb-4">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class='bx bx-save'></i>

Simpan

</button>

<a
href="kategori.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>