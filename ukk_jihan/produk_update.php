<?php
include 'koneksi.php';

$id = $_POST['id'];
$id_barang = $_POST['id_barang'];
$nama_barang = $_POST['nama_barang'];
$stok = $_POST['stok'];
$harga_barang = $_POST['harga_barang'];

mysqli_query($koneksi,"UPDATE barang SET id_barang='$id_barang', nama_barang='$nama_barang', stok='$stok', harga_barang='$harga_barang' WHERE id_barang='$id_barang'");

header("location:halaman_admin.php?modul=produk");
?>
