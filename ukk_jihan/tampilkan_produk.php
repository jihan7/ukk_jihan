<?php
include 'koneksi.php';
$id_barang = $_GET['id_barang'];
$data = mysqli_query($conn,"SELECT * FROM barang WHERE id_barang='$id_barang'");
$d = mysqli_fetch_array($data);

?>
<h3 class="text-xl font-bold mb-4">Edit Produk</h3>
<form method="post" action="produk_update.php" class="bg-white p-6 rounded shadow">
    <input type="hidden" name="id_barang" value="<?php echo $d['id_barang']; ?>">
    <div class="mb-4">
        <label class="block text-gray-700">ID Barang</label>
        <input type="text" name="id_barang" value="<?php echo $d['id_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Nama Barang</label>
        <input type="text" name="nama" value="<?php echo $d['nama_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Stock</label>
        <input type="number" name="stok" value="<?php echo $d['stok']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Harga Barang</label>
        <input type="number" name="harga_barang" value="<?php echo $d['harga_barang']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
</form>