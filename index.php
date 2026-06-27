<?php
session_start();

if(!isset($_SESSION['login'])){

    header("Location: login.php");

    exit;

}

include 'koneksi.php';

$total_barang = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM barang")
)['total'];

$total_kategori = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM kategori")
)['total'];

$total_transaksi = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM transaksi")
)['total'];

$stok_menipis = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT COUNT(*) AS total FROM barang WHERE stok<=stok_minimum")
)['total'];

$transaksi = mysqli_query($koneksi,"
SELECT transaksi.*, barang.nama_barang
FROM transaksi
JOIN barang
ON transaksi.id_barang = barang.id_barang
ORDER BY transaksi.id_transaksi DESC
LIMIT 5
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | INVENTRA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="sidebar">
    <div class="logo">
        INVENTRA
        <span>Inventory System</span>
    </div>
    <div class="menu">

    <a href="index.php" class="active">
        <i class='bx bxs-dashboard'></i> Dashboard
    </a>

    <a href="barang.php">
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
        <h2>Dashboard</h2>
    </div>

    <h1>Halo, Faizal 👋</h1>
    <p>Selamat datang di Sistem Informasi Inventory.</p>

    <div class="cards">

        <div class="card-box">
            <div class="icon blue"><i class='bx bx-package'></i></div>
            <div class="text">
                <h5>Total Barang</h5>
                <h2><?= $total_barang ?></h2>
                <span>Barang Terdaftar</span>
            </div>
        </div>

        <div class="card-box">
            <div class="icon pink"><i class='bx bx-category'></i></div>
            <div class="text">
                <h5>Total Kategori</h5>
                <h2><?= $total_kategori ?></h2>
                <span>Kategori Aktif</span>
            </div>
        </div>

        <div class="card-box">
            <div class="icon cyan"><i class='bx bx-transfer'></i></div>
            <div class="text">
                <h5>Total Transaksi</h5>
                <h2><?= $total_transaksi ?></h2>
                <span>Hari Ini</span>
            </div>
        </div>

        <div class="card-box">
            <div class="icon purple"><i class='bx bx-error-circle'></i></div>
            <div class="text">
                <h5>Stok Menipis</h5>
                <h2><?= $stok_menipis ?></h2>
                <span>Perlu Restock</span>
            </div>
        </div>

    </div>

    <div class="chart-container">
        <div class="chart-box">
            <h3>Transaksi Barang</h3>
            <canvas id="myChart"></canvas>
        </div>

        <div class="pie-box">
            <h3>Kategori Barang</h3>
            <canvas id="pieChart"></canvas>
        </div>
    </div>

    <div class="table-box">
        <div class="table-header">
            <h3>Transaksi Terbaru</h3>
            <a href="transaksi.php" class="btn-view">
            Lihat Semua
        </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Barang</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

        <?php while($d = mysqli_fetch_assoc($transaksi)){ ?>

    <tr>

    <td><?= $d['id_transaksi']; ?></td>

    <td><?= $d['nama_barang']; ?></td>

    <td><?= date('d-m-Y', strtotime($d['tanggal'])); ?></td>

    <td><?= $d['jumlah']; ?></td>

    <td>
        <span class="badge <?= strtolower($d['jenis']); ?>">
            <?= $d['jenis']; ?>
        </span>
    </td>

</tr>

<?php } ?>

</tbody>
        </table>
    </div>

</div>

<script>
new Chart(document.getElementById('myChart'),{
type:'line',
data:{
labels:['Sen','Sel','Rab','Kam','Jum','Sab'],
datasets:[
{label:'Masuk',data:[5,8,4,6,9,7],borderColor:'#3B82F6',fill:false},
{label:'Keluar',data:[3,5,2,4,7,5],borderColor:'#EC4899',fill:false}
]}
});

new Chart(document.getElementById('pieChart'),{
type:'doughnut',    
data:{
labels:['Elektronik','ATK'],
datasets:[{data:[70,30],backgroundColor:['#3B82F6','#EC4899']}]
}
});
</script>

</body>
</html>
