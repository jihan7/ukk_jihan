<?php
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if ($aksi == 'setujui') {
    $status = 'disetujui';
} elseif ($aksi == 'tolak') {
    $status = 'ditolak';
} elseif ($aksi == 'dipinjam') {
    $status = 'dipinjam';
} elseif ($aksi == 'pengembalian') {
    $status = 'pengembalian';
} elseif ($aksi == 'dikembalikan') {
    $status = 'dikembalikan';
}

mysqli_query($conn,"
UPDATE peminjaman_user
SET status='$status'
WHERE id='$id'
");

header("Location: data_peminjaman.php");
?>
