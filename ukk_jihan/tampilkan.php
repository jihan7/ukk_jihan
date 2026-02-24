<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
	<h2>Data Peminjaman User</h2>
	<a href="tambah.php">+ Tambah Data</a>
	<br/>
	<br/>
	<section>
	<table border="1" class="container mx-auto py-3 bg-[#BDE8F5] text-white rounded-lg">
		<tr>
			<th>NO</th>
			<th>Nama</th>
			<th>Alamat</th>
			<th>Telepon</th>
            <th>Tanggal Sewa</th>
            <th>Lama Sewa</th>
            <th>Total Bayar</th>
			<th>Status</th>
			<th>Aksi Status</th>
			<th>Aksi Data</th>
		</tr>

		<?php 
		include 'koneksi.php';
		$no = 1;
		$data = mysqli_query($conn,"select * from peminjaman_user");
		while($d = mysqli_fetch_array($data)){
			?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo $d['nama']; ?></td>
				<td><?php echo $d['alamat']; ?></td>
				<td><?php echo $d['telepon']; ?></td>
				<td><?php echo $d['tanggal_sewa']; ?></td>
				<td><?php echo $d['lama_sewa']; ?></td>
				<td><?php echo $d['total_bayar']; ?></td>
				<td><?php echo $d['ststus']; ?></td>
				

				<!-- aksi status -->
				<td>
				<?php
				if ($d['ststus'] == 'pending') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=setujui"> Setujui</a> |
					<a href="status.php?id=<?= $d['id']; ?>&aksi=tolak"> Tolak</a>
				<?php
				} elseif ($d['ststus'] == 'disetujui') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=dipinjam"> Pinjamkan</a>
				<?php
				} elseif ($d['ststus'] == 'dipinjam') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=pengembalian"> Ajukan Pengembalian</a>
				<?php
				} elseif ($d['ststus'] == 'pengembalian') {
				?>
					<a href="status.php?id=<?= $d['id']; ?>&aksi=dikembalikan">Konfirmasi</a>
				<?php
				} else {
					echo '-';
				}
				?>
				</td>

				<!-- data aksi -->
				<td>
					<a href="edit.php?id=<?= $d['id']; ?>"> Edit</a> |
					<a href="hapus.php?id=<?= $d['id']; ?>" 
					onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
				</td>

				</tr>
	
		<?php 
		}
		?>
	</table>
	</section>
</body>
</html>