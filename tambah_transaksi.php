<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$barang = mysqli_query($koneksi,"SELECT * FROM barang");

if(isset($_POST['simpan'])){

    $id_barang = $_POST['id_barang'];
    $id_user   = 1;
    $tanggal   = $_POST['tanggal'];
    $jumlah    = $_POST['jumlah'];
    $jenis     = $_POST['jenis'];

    mysqli_query($koneksi,"
    INSERT INTO transaksi
    (id_barang,id_user,tanggal,jumlah,jenis)
    VALUES
    ('$id_barang','$id_user','$tanggal','$jumlah','$jenis')
    ");

    if($jenis=="Masuk"){
        mysqli_query($koneksi,"UPDATE barang SET stok = stok + $jumlah WHERE id_barang='$id_barang'");
    }else{
        mysqli_query($koneksi,"UPDATE barang SET stok = stok - $jumlah WHERE id_barang='$id_barang'");
    }

    echo "<script>alert('Transaksi berhasil ditambahkan');window.location='transaksi.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Transaksi</title>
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
<a href="index.php"><i class='bx bxs-dashboard'></i> Dashboard</a>
<a href="barang.php"><i class='bx bx-package'></i> Barang</a>
<a href="kategori.php"><i class='bx bx-category'></i> Kategori</a>
<a href="transaksi.php" class="active"><i class='bx bx-transfer'></i> Transaksi</a>
<a href="laporan.php"><i class='bx bx-file'></i> Laporan</a>
<a href="logout.php"><i class='bx bx-log-out'></i> Logout</a>
</div>
</div>

<div class="main">
<h2 class="mb-4">Tambah Transaksi</h2>

<div class="table-box">
<div class="form-box">

<form method="POST">

<div class="mb-3">
<label>Barang</label>
<select name="id_barang" class="form-select" required>
<?php while($b=mysqli_fetch_assoc($barang)){ ?>
<option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?></option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control" required>
</div>

<div class="mb-4">
<label>Jenis</label>
<select name="jenis" class="form-select">
<option value="Masuk">Masuk</option>
<option value="Keluar">Keluar</option>
</select>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
<i class='bx bx-save'></i> Simpan
</button>

<a href="transaksi.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>

</body>
</html>
