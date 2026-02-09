<?php
	session_start();
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	// Handle checkout submission from cart
	if(isset($_POST['checkout_selected']) || isset($_POST['checkout_all'])){
		$items_to_checkout = [];
		if(isset($_POST['checkout_selected'])){
			$selected_keys = $_POST['selected'] ?? [];
			foreach($selected_keys as $key){
				if(isset($_SESSION['cart'][$key])){
					$items_to_checkout[$key] = $_SESSION['cart'][$key];
				}
			}
		} else {
			$items_to_checkout = $_SESSION['cart'];
		}
		// Store in session for display
		$_SESSION['checkout_items'] = $items_to_checkout;
		// Redirect to checkout page to display
		header('Location: checkout.php');
		exit();
	}

	// Handle final checkout
	if(isset($_POST['checkout'])){
		$nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
		$tanggal_pembelian = date('Y-m-d H:i:s');

		$items_to_checkout = $_SESSION['checkout_items'] ?? [];
		$transaction_id = 'TRX' . time() . rand(100, 999);

		foreach($items_to_checkout as $item){
			$product_id = $item['product_id'];
			$jumlah = $item['quantity'];
			$total_harga = $item['product_price'] * $jumlah;

			$query = "INSERT INTO tb_pembelian (product_id, jumlah, total_harga, tanggal_pembelian, nama_pelanggan) VALUES ('$product_id', '$jumlah', '$total_harga', '$tanggal_pembelian', '$nama_pelanggan')";
			mysqli_query($conn, $query);
		}

		// Store receipt data in session
		$_SESSION['receipt_data'] = [
			'transaction_id' => $transaction_id,
			'nama_pelanggan' => $nama_pelanggan,
			'tanggal' => $tanggal_pembelian,
			'items' => $items_to_checkout
		];

		// Remove from cart
		foreach($items_to_checkout as $key => $item){
			unset($_SESSION['cart'][$key]);
		}
		unset($_SESSION['checkout_items']);

		// Redirect to receipt page
		header('Location: struk.php');
		exit();
	}

	// Check if there are items to checkout
	if(!isset($_SESSION['checkout_items']) || count($_SESSION['checkout_items']) == 0){
		header('Location: keranjang.php');
		exit();
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Checkout - WarPin</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>
	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="index.php">WarpPin</a></h1>
			<ul>
				<li><a href="produk.php">Produk</a></li>
				<li><a href="keranjang.php">Keranjang (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
			</ul>
		</div>
	</header>

	<!-- checkout -->
<div class="section">
    <div class="container">
        <h3 style="text-align:center; margin-bottom:20px; color:#333;">Ringkasan Pesanan</h3>
        <div class="checkout-container">
            <!-- Ringkasan Pesanan -->
            <div class="checkout-summary">
                <?php
                    $total_all = 0;
                    foreach($_SESSION['checkout_items'] as $item){
                        $total = $item['product_price'] * $item['quantity'];
                        $total_all += $total;
                ?>
                <div class="checkout-item">
                    <img src="produk/<?php echo $item['product_image'] ?>" alt="<?php echo $item['product_name'] ?>">
                    <div class="item-details">
                        <h4><?php echo $item['product_name'] ?></h4>
                        <p>Rp. <?php echo number_format($item['product_price']) ?> x <?php echo $item['quantity'] ?> = <strong>Rp. <?php echo number_format($total) ?></strong></p>
                    </div>
                </div>
                <?php } ?>
                <div class="checkout-total">
                    <h3>Total Pembayaran: <span>Rp. <?php echo number_format($total_all) ?></span></h3>
                </div>
            </div>

            <!-- Form Checkout -->
            <div class="checkout-form">
                <h4>Detail Pelanggan</h4>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Lengkap:</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" placeholder="Masukkan nama Anda" required>
                    </div>
                    <input type="submit" name="checkout" value="Konfirmasi Pembelian" class="btn-checkout" onclick="return confirm('Apakah Anda yakin ingin membeli produk ini?')">
                </form>
            </div>
        </div>
    </div>
</div>


	<!-- footer -->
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
