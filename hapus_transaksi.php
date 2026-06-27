<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id_transaksi='$id'");
$row = mysqli_fetch_assoc($data);

if($row){

    if($row['jenis']=="Masuk"){
        mysqli_query($koneksi,"
        UPDATE barang
        SET stok = stok - ".$row['jumlah']."
        WHERE id_barang='".$row['id_barang']."'
        ");
    }else{
        mysqli_query($koneksi,"
        UPDATE barang
        SET stok = stok + ".$row['jumlah']."
        WHERE id_barang='".$row['id_barang']."'
        ");
    }

    mysqli_query($koneksi,"DELETE FROM transaksi WHERE id_transaksi='$id'");
}

header("Location: transaksi.php");
exit;
