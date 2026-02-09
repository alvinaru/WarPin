<?php
	session_start();
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	// Handle cart updates
	if(isset($_POST['update_cart'])){
		$key = $_POST['key'];
		$quantity = (int)$_POST['quantity'];
		if(isset($_SESSION['cart'][$key]) && $quantity > 0){
			$_SESSION['cart'][$key]['quantity'] = $quantity;
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Keranjang - WarPin</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<script>
		function updateQuantity(key, change) {
			var input = document.getElementById('quantity_' + key);
			var currentValue = parseInt(input.value);
			var newValue = currentValue + change;
			if (newValue >= 1) {
				input.value = newValue;
				// Auto submit the form
				var form = input.closest('form');
				form.submit();
			}
		}

		function validateQuantity(input) {
			if (input.value < 1) {
				input.value = 1;
			}
		}
	</script>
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
	
	<!-- cart -->
	<div class="section">
		<div class="container">
			<h3>Keranjang Belanja</h3>
			<?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){ ?>
				<div class="box">
					<form action="checkout.php" method="POST">
						<table border="1" cellspacing="0" class="table">
							<thead>
								<tr>
									<th width="60px">No</th>
									<th>Pilih</th>
									<th>Produk</th>
									<th>Harga</th>
									<th>Jumlah</th>
									<th>Total</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$no = 1;
									$total_all = 0;
									foreach($_SESSION['cart'] as $key => $item){
										$total = $item['product_price'] * $item['quantity'];
										$total_all += $total;
								?>
								<tr>
									<td><?php echo $no++ ?></td>
									<td><input type="checkbox" name="selected[]" value="<?php echo $key ?>" checked></td>
									<td>
										<div class="cart-item">
											<img src="produk/<?php echo $item['product_image'] ?>" width="80px">
											<div>
												<h4><?php echo $item['product_name'] ?></h4>
											</div>
										</div>
									</td>
									<td>Rp. <?php echo number_format($item['product_price']) ?></td>
									<td>
										<div style="display: flex; align-items: center; gap: 5px;">
											<button type="button" onclick="updateQuantity(<?php echo $key ?>, -1)" style="width: 25px; height: 25px; border: 1px solid #ccc; background: #f8f9fa; cursor: pointer;">-</button>
											<form action="" method="POST" style="display: inline;">
												<input type="hidden" name="update_cart" value="1">
												<input type="hidden" name="key" value="<?php echo $key ?>">
												<input type="number" id="quantity_<?php echo $key ?>" name="quantity" value="<?php echo $item['quantity'] ?>" min="1" style="width: 50px; text-align: center;" onchange="validateQuantity(this)">
											</form>
											<button type="button" onclick="updateQuantity(<?php echo $key ?>, 1)" style="width: 25px; height: 25px; border: 1px solid #ccc; background: #f8f9fa; cursor: pointer;">+</button>
										</div>
									</td>
									<td>Rp. <?php echo number_format($total) ?></td>
									<td>
										<a href="hapus-keranjang.php?key=<?php echo $key ?>" onclick="return confirm('Yakin hapus item ini?')" class="btn-delete">Hapus</a>
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
						<div class="total-price">
							<h3>Total: Rp. <?php echo number_format($total_all) ?></h3>
							<input type="submit" name="checkout_selected" value="Checkout Terpilih" class="btn btn-small">
							<input type="submit" name="checkout_all" value="Checkout Semua" class="btn btn-small">
						</div>
					</form>
				</div>
			<?php }else{ ?>
				<p>Keranjang kosong. <a href="produk.php">Belanja sekarang</a></p>
			<?php } ?>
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
