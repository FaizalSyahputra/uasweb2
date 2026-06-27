<?php
include 'koneksi.php';

$kategori = mysqli_query($koneksi,"SELECT * FROM kategori");

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $stok_minimum = $_POST['stok_minimum'];
    $id_kategori = $_POST['id_kategori'];

    mysqli_query($koneksi,"
    INSERT INTO barang
    (nama_barang,harga,stok,stok_minimum,id_kategori)
    VALUES
    ('$nama','$harga','$stok','$stok_minimum','$id_kategori')
    ");

    echo "<script>
    alert('Barang berhasil ditambahkan');
    window.location='barang.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Barang</title>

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

<a href="barang.php" class="active">
<i class='bx bx-package'></i>
Barang
</a>

<a href="kategori.php">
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

<h2 class="mb-4">Tambah Barang</h2>

<div class="table-box">

<div class="form-box">

<form method="POST">

<div class="mb-3">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok Minimum</label>

<input
type="number"
name="stok_minimum"
class="form-control"
required>

</div>

<div class="mb-4">

<label>Kategori</label>

<select
name="id_kategori"
class="form-select"
required>

<option value="">-- Pilih Kategori --</option>

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option value="<?= $k['id_kategori']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class='bx bx-save'></i>

Simpan

</button>

<a
href="barang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>