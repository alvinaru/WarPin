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
<title>Data Produk | WarPin</title>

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
		<li class="active"><a href="data-produk.php"><i class="fa-solid fa-box"></i> Produk</a></li>
		<li><a href="data-pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
		<li><a href="keluar.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
	</ul>
</div>

<!-- MAIN -->
<div class="main">

	<div class="topbar">
		<h3>Data Produk</h3>
	</div>

	<div class="card">

		<a href="tambah-produk.php" class="btn-add">
			<i class="fa-solid fa-plus"></i> Tambah Produk
		</a>

		<table>
			<thead>
				<tr>
					<th width="50">No</th>
					<th>Kategori</th>
					<th>Nama Produk</th>
					<th>Harga</th>
					<th>Gambar</th>
					<th>Status</th>
					<th width="140">Aksi</th>
				</tr>
			</thead>
			<tbody>
			<?php
			$no = 1;
			$produk = mysqli_query($conn, 
				"SELECT * FROM tb_product 
				 LEFT JOIN tb_category USING (category_id) 
				 ORDER BY product_id DESC"
			);

			if(mysqli_num_rows($produk) > 0){
				while($row = mysqli_fetch_array($produk)){
			?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= $row['category_name'] ?></td>
					<td><?= $row['product_name'] ?></td>
					<td>Rp <?= number_format($row['product_price']) ?></td>
					<td>
						<img src="produk/<?= $row['product_image'] ?>" class="img-product">
					</td>
					<td>
						<span class="<?= $row['product_status'] == 1 ? 'badge-active':'badge-nonactive' ?>">
							<?= $row['product_status'] == 1 ? 'Aktif':'Nonaktif' ?>
						</span>
					</td>
					<td>
						<a href="edit-produk.php?id=<?= $row['product_id'] ?>" class="btn-edit">
							<i class="fa-solid fa-pen"></i>
						</a>
						<a href="proses-hapus.php?idp=<?= $row['product_id'] ?>" 
						   onclick="return confirm('Yakin ingin hapus?')" 
						   class="btn-delete">
							<i class="fa-solid fa-trash"></i>
						</a>
					</td>
				</tr>
			<?php }} else { ?>
				<tr>
					<td colspan="7" style="text-align:center;">Tidak ada data</td>
				</tr>
			<?php } ?>
			</tbody>
		</table>

	</div>
</div>

</body>
</html>
