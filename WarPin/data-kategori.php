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
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Data Kategori | WarPin</title>

	<link rel="stylesheet" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
	<h2>WarPin</h2>
	<ul>
		<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
		<li><a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a></li>
		<li class="active"><a href="data-kategori.php"><i class="fa-solid fa-list"></i> Kategori</a></li>
		<li><a href="data-produk.php"><i class="fa-solid fa-box"></i> Produk</a></li>
		<li><a href="data-pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
		<li><a href="keluar.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
	</ul>
</div>

<!-- MAIN CONTENT -->
<div class="main">
	<div class="topbar">
		<h3>Data Kategori</h3>
	</div>

	<div class="card">
		<a href="tambah-kategori.php" class="btn-add">
			<i class="fa-solid fa-plus"></i> Tambah Kategori
		</a>

		<table>
			<thead>
				<tr>
					<th width="60">No</th>
					<th>Nama Kategori</th>
					<th width="180">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$no = 1;
				$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
				if(mysqli_num_rows($kategori) > 0){
					while($row = mysqli_fetch_array($kategori)){
				?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= $row['category_name'] ?></td>
					<td>
						<a href="edit-kategori.php?id=<?= $row['category_id'] ?>" class="btn-edit">
							<i class="fa-solid fa-pen"></i>
						</a>
						<a href="proses-hapus.php?idk=<?= $row['category_id'] ?>" 
						   onclick="return confirm('Yakin ingin hapus?')" 
						   class="btn-delete">
							<i class="fa-solid fa-trash"></i>
						</a>
					</td>
				</tr>
				<?php }} else { ?>
				<tr>
					<td colspan="3" style="text-align:center;">Tidak ada data</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>

</body>
</html>
