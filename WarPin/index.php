<?php
session_start();
include 'db.php';
$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
$a = mysqli_fetch_object($kontak);
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>WarPin</title>

	<link rel="stylesheet" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<header>
	<div class="container">
		<h1><a href="index.php">WarPin</a></h1>
		<ul>
			<li><a href="produk.php">Produk</a></li>
			<li><a href="keranjang.php">Keranjang (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a></li>
		</ul>
	</div>
</header>

<!-- SEARCH -->
<div class="search">
	<div class="container">
		<form action="produk.php">
			<input type="text" name="search" placeholder="Cari Produk">
			<input type="submit" value="Cari Produk">
		</form>
	</div>
</div>

<!-- KATEGORI (TANPA ICON) -->
<div class="section">
	<div class="container">
		<h3>Kategori</h3>

		<div class="box">
			<?php
			$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
			if(mysqli_num_rows($kategori) > 0){
				while($k = mysqli_fetch_array($kategori)){
			?>
				<a href="produk.php?kat=<?= $k['category_id'] ?>">
					<div class="col-5 kategori-box">
						<p><?= $k['category_name'] ?></p>
					</div>
				</a>
			<?php }} else { ?>
				<p>Kategori tidak ada</p>
			<?php } ?>
		</div>
	</div>
</div>

<!-- PRODUK TERBARU -->
<div class="section">
	<div class="container">
		<h3>Produk Terbaru</h3>

		<div class="product-grid">
			<?php
			$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_status = 1 ORDER BY product_id DESC LIMIT 8");
			if(mysqli_num_rows($produk) > 0){
				while($p = mysqli_fetch_array($produk)){
			?>
				<a href="detail-produk.php?id=<?= $p['product_id'] ?>">
					<div class="col-4">
						<img src="produk/<?= $p['product_image'] ?>" class="product-img">
						<p class="nama"><?= substr($p['product_name'],0,30) ?></p>
						<p class="harga">Rp. <?= number_format($p['product_price']) ?></p>
					</div>
				</a>
			<?php }} else { ?>
				<p>Produk tidak ada</p>
			<?php } ?>
		</div>
	</div>
</div>

<!-- FOOTER -->
<div class="footer">
	<div class="container">
		<h4>Alamat</h4>
		<p><?= $a->admin_address ?></p>

		<h4>Email</h4>
		<p><?= $a->admin_email ?></p>

		<h4>No. Hp</h4>
		<p><?= $a->admin_telp ?></p>

		<small>Copyright &copy; 2025 - WarPin.</small>
	</div>
</div>

</body>
</html>
