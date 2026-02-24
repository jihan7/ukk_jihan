<?php
include 'koneksi.php';

$id_barang = $_POST['id_barang'];
$nama_barang = $_POST['nama_barang'];
$stok = $_POST['stok'];
$harga_barang = $_POST['harga_barang'];

mysqli_query($conn,"INSERT INTO barang VALUES('','$id_barang','$nama_barang','$stok','$harga_barang')");

header("location:halaman_admin.php?modul=produk");
?>

