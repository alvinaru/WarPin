<?php
session_start();
include 'db.php';
if($_SESSION['status_login'] != true){
	echo '<script>window.location="login.php"</script>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pembelian | WarPin</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
	<h2>WarPin</h2>
	<ul>
		<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
		<li><a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a></li>
		<li><a href="data-kategori.php"><i class="fa-solid fa-list"></i> Kategori</a></li>
		<li><a href="data-produk.php"><i class="fa-solid fa-box"></i> Produk</a></li>
		<li class="active"><a href="data-pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
		<li><a href="keluar.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
	</ul>
</div>

<!-- MAIN -->
<div class="main">

	<div class="topbar">
		<h3>Data Pembelian</h3>
	</div>

	<div class="card">

		<table>
			<thead>
				<tr>
					<th width="50">No</th>
					<th>Produk</th>
					<th>Jumlah</th>
					<th>Total Harga</th>
					<th>Tanggal</th>
					<th>Pelanggan</th>
					<th width="100">Aksi</th>
				</tr>
			</thead>
			<tbody>
			<?php
			$no = 1;
			$pembelian = mysqli_query($conn,
				"SELECT * FROM tb_pembelian 
				 LEFT JOIN tb_product USING (product_id)
				 ORDER BY pembelian_id DESC"
			);

			if(mysqli_num_rows($pembelian) > 0){
				while($row = mysqli_fetch_array($pembelian)){
			?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= $row['product_name'] ?></td>
					<td><?= $row['jumlah'] ?></td>
					<td>Rp <?= number_format($row['total_harga']) ?></td>
					<td><?= date('d M Y', strtotime($row['tanggal_pembelian'])) ?></td>
					<td><?= $row['nama_pelanggan'] ?></td>
					<td>
						<a href="proses-hapus.php?idb=<?= $row['pembelian_id'] ?>"
						   onclick="return confirm('Yakin ingin menghapus data ini?')"
						   class="btn-delete">
							<i class="fa-solid fa-trash"></i>
						</a>
					</td>
				</tr>
			<?php }} else { ?>
				<tr>
					<td colspan="7" style="text-align:center;">Tidak ada data pembelian</td>
				</tr>
			<?php } ?>
			</tbody>
		</table>

	</div>
</div>

</body>
</html>
