<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);

$kategori = mysqli_query($koneksi,"SELECT * FROM kategori");

if(isset($_POST['update'])){

    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $stok_minimum = $_POST['stok_minimum'];
    $id_kategori = $_POST['id_kategori'];

    mysqli_query($koneksi,"
    UPDATE barang SET
    nama_barang='$nama',
    harga='$harga',
    stok='$stok',
    stok_minimum='$stok_minimum',
    id_kategori='$id_kategori'
    WHERE id_barang='$id'
    ");

    echo "<script>
    alert('Data berhasil diubah');
    window.location='barang.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Barang</title>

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

<h2 class="mb-4">Edit Barang</h2>

<div class="table-box">

<div class="form-box">

<form method="POST">

<div class="mb-3">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
value="<?= $row['nama_barang']; ?>"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $row['harga']; ?>"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok']; ?>"
required>

</div>

<div class="mb-3">

<label>Stok Minimum</label>

<input
type="number"
name="stok_minimum"
class="form-control"
value="<?= $row['stok_minimum']; ?>"
required>

</div>

<div class="mb-4">

<label>Kategori</label>

<select
name="id_kategori"
class="form-select"
required>

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option
value="<?= $k['id_kategori']; ?>"
<?= ($row['id_kategori']==$k['id_kategori'])?'selected':''; ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class='bx bx-edit'></i>

Update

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