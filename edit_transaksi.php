<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$barang = mysqli_query($koneksi,"SELECT * FROM barang");
$data = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id_transaksi='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $id_barang = $_POST['id_barang'];
    $tanggal   = $_POST['tanggal'];
    $jumlah    = $_POST['jumlah'];
    $jenis     = $_POST['jenis'];

    mysqli_query($koneksi,"
    UPDATE transaksi SET
    id_barang='$id_barang',
    tanggal='$tanggal',
    jumlah='$jumlah',
    jenis='$jenis'
    WHERE id_transaksi='$id'
    ");

    echo "<script>
    alert('Transaksi berhasil diupdate');
    window.location='transaksi.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Transaksi</title>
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
<h2 class="mb-4">Edit Transaksi</h2>

<div class="table-box">
<div class="form-box">

<form method="POST">

<div class="mb-3">
<label>Barang</label>
<select name="id_barang" class="form-select">
<?php while($b=mysqli_fetch_assoc($barang)){ ?>
<option value="<?= $b['id_barang']; ?>" <?= ($b['id_barang']==$row['id_barang'])?'selected':''; ?>>
<?= $b['nama_barang']; ?>
</option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>" required>
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control" value="<?= $row['jumlah']; ?>" required>
</div>

<div class="mb-4">
<label>Jenis</label>
<select name="jenis" class="form-select">
<option value="Masuk" <?= ($row['jenis']=="Masuk")?"selected":""; ?>>Masuk</option>
<option value="Keluar" <?= ($row['jenis']=="Keluar")?"selected":""; ?>>Keluar</option>
</select>
</div>

<button type="submit" name="update" class="btn btn-warning">
<i class='bx bx-edit'></i> Update
</button>

<a href="transaksi.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>

</body>
</html>
