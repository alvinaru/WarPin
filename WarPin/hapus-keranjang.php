<?php
	session_start();

	if(isset($_GET['key'])){
		$key = $_GET['key'];
		if(isset($_SESSION['cart'][$key])){
			unset($_SESSION['cart'][$key]);
			// Reindex array
			$_SESSION['cart'] = array_values($_SESSION['cart']);
		}
	}

	header('Location: keranjang.php');
?>
