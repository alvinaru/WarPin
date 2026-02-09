<?php
	session_start();
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '".$_GET['id']."' ");
	$p = mysqli_fetch_object($produk);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>WarPin</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>
	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="index.php">WarPin</a></h1>
			<ul>
				<li><a href="produk.php">Produk</a></li>
			</ul>
		</div>
	</header>

	<!-- product detail -->
	<div class="section product-detail-section">
		<div class="container">
			<h3 class="section-title">Detail Produk</h3>
			<div class="product-detail-box">
				
				<!-- IMAGE -->
				<div class="product-image">
					<img src="produk/<?php echo $p->product_image ?>" alt="<?php echo $p->product_name ?>">
				</div>

				<!-- INFO -->
				<div class="product-info">
					<h2 class="product-name"><?php echo $p->product_name ?></h2>
					<h3 class="product-price">Rp. <?php echo number_format($p->product_price) ?></h3>
					<p class="product-description"><?php echo $p->product_description ?></p>

					<!-- BUTTONS -->
					<div class="product-buttons">
						<a href="tambah-keranjang.php?id=<?php echo $p->product_id ?>" class="btn btn-cart">
							Tambah ke Keranjang
						</a>
						<a href="https://api.whatsapp.com/send?phone=<?php echo $a->admin_telp ?>&text=Hai, saya tertarik dengan produk Anda." 
						target="_blank" class="btn btn-whatsapp">
							Hubungi via WhatsApp
						</a>
					</div>
				</div>

			</div>
		</div>
	</div>
						<!-- <img src="img/wa.png" width="50px"> -->
					</p>

				</div>
			</div>
		</div>
	</div>

	<!-- footer -->
	<div class="footer">
		<div class="container">
			<h4>Alamat</h4>
			<p><?php echo $a->admin_address ?></p>

			<h4>Email</h4>
			<p><?php echo $a->admin_email ?></p>

			<h4>No. Hp</h4>
			<p><?php echo $a->admin_telp ?></p>
			<small>Copyright &copy; 2025 - WarPin.</small>
		</div>
	</div>
</body>
</html>