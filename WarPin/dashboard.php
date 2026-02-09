<?php
session_start();
include 'db.php';
if($_SESSION['status_login'] != true){
	echo '<script>window.location="login.php"</script>';
}

$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_product"));
$total_purchases = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_pembelian"));
$total_revenue = mysqli_fetch_array(
	mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM tb_pembelian")
)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | WarPin</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
	<h2>WarPin</h2>
	<ul>
		<li class="active"><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
		<li><a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a></li>
		<li><a href="data-kategori.php"><i class="fa-solid fa-list"></i> Kategori</a></li>
		<li><a href="data-produk.php"><i class="fa-solid fa-box"></i> Produk</a></li>
		<li><a href="data-pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
		<li><a href="keluar.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
	</ul>
</div>

<!-- MAIN -->
<div class="main">

	<div class="topbar">
		<h3>Dashboard</h3>
	</div>

	<div class="stats">
		<div class="stat-box">
			<i class="fa-solid fa-box"></i>
			<h2><?= $total_products ?></h2>
			<p>Produk</p>
		</div>
		<div class="stat-box">
			<i class="fa-solid fa-cart-shopping"></i>
			<h2><?= $total_purchases ?></h2>
			<p>Pembelian</p>
		</div>
		<div class="stat-box">
			<i class="fa-solid fa-money-bill-wave"></i>
			<h2>Rp <?= number_format($total_revenue) ?></h2>
			<p>Pendapatan</p>
		</div>
	</div>

</div>
</body>
</html>
