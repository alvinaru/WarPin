<?php
	session_start();
	include 'db.php';

	$product_id = $_GET['id'];
	$quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

	// Get product details
	$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '$product_id' AND product_status = 1");
	if(mysqli_num_rows($produk) > 0){
		$p = mysqli_fetch_object($produk);

		// Initialize cart if not exists
		if(!isset($_SESSION['cart'])){
			$_SESSION['cart'] = array();
		}

		// Check if product already in cart
		$found = false;
		foreach($_SESSION['cart'] as &$item){
			if($item['product_id'] == $product_id){
				$item['quantity'] += $quantity;
				$found = true;
				break;
			}
		}

		// If not found, add new item
		if(!$found){
			$_SESSION['cart'][] = array(
				'product_id' => $p->product_id,
				'product_name' => $p->product_name,
				'product_price' => $p->product_price,
				'product_image' => $p->product_image,
				'quantity' => $quantity
			);
		}

		echo '<script>alert("Produk berhasil ditambahkan ke keranjang!")</script>';
		echo '<script>window.location="keranjang.php"</script>';
	}else{
		echo '<script>alert("Produk tidak ditemukan!")</script>';
		echo '<script>window.location="produk.php"</script>';
	}
?>
