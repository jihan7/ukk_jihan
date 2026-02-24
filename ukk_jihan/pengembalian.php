<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE peminjaman_user
SET status='pengembalian'
WHERE id='$id'
");

header("Location: riwayat_peminjaman.php");
?>
