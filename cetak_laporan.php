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

<title>Cetak Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:40px;
    font-family:Arial, Helvetica, sans-serif;
}

h2{
    text-align:center;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:10px;
    text-align:center;
}

table th{
    background:#f2f2f2;
}

</style>

</head>

<body>

<h2>LAPORAN TRANSAKSI INVENTRA</h2>

<table>

<thead>

<tr>

<th>ID</th>

<th>Barang</th>

<th>Tanggal</th>

<th>Jenis</th>

<th>Jumlah</th>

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

</tr>

<?php } ?>

</tbody>

</table>

<script>
window.print();
</script>

</body>

</html>