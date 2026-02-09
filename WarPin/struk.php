<?php
	session_start();
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	if(!isset($_SESSION['receipt_data'])){
		header('Location: produk.php');
		exit();
	}

	$receipt_data = $_SESSION['receipt_data'];
	unset($_SESSION['receipt_data']);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Struk Pembelian - WarPin</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>
	<header>
		<div class="container">
			<h1><a href="index.php">WarPin</a></h1>
			<ul>
				<li><a href="produk.php">Produk</a></li>
				<li><a href="keranjang.php">Keranjang (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
			</ul>
		</div>
	</header>

	<div class="section">
		<div class="container">
			<div class="receipt-container">
				<div class="receipt-header">
					<h2>WarPin</h2>
					<p><?php echo $a->admin_address ?></p>
					<p>Email: <?php echo $a->admin_email ?> | Telp: <?php echo $a->admin_telp ?></p>
					<h3>BUKTI PEMBELIAN</h3>
					<p>Tanggal: <?php echo date('d/m/Y H:i:s', strtotime($receipt_data['tanggal'])); ?></p>
				</div>

				<div class="receipt-details">
					<p><strong>Nama Pelanggan:</strong> <?php echo $receipt_data['nama_pelanggan']; ?></p>
					<p><strong>No. Transaksi:</strong> <?php echo $receipt_data['transaction_id']; ?></p>
				</div>

				<div class="receipt-items">
					<?php
					$total_all = 0;
					foreach($receipt_data['items'] as $item){
						$total = $item['product_price'] * $item['quantity'];
						$total_all += $total;
					?>
					<div class="receipt-item">
						<div>
							<strong><?php echo $item['product_name']; ?></strong><br>
							Rp. <?php echo number_format($item['product_price']); ?> x <?php echo $item['quantity']; ?>
						</div>
						<div>Rp. <?php echo number_format($total); ?></div>
					</div>
					<?php } ?>
				</div>

				<div class="receipt-total">
					Total: Rp. <?php echo number_format($total_all); ?>
				</div>

				<button onclick="window.print()" class="btn-print">Cetak Struk</button>
				<a href="produk.php" class="back-link">Kembali ke Produk</a>
			</div>
		</div>
	</div>

	<footer class="footer">
		<div class="container">
			<h4>Alamat</h4>
			<p><?php echo $a->admin_address ?></p>
			<h4>Email</h4>
			<p><?php echo $a->admin_email ?></p>
			<h4>No. Hp</h4>
			<p><?php echo $a->admin_telp ?></p>
			<small>Copyright &copy; 2025 - WarPin.</small>
		</div>
	</footer>
</body>
</html>
