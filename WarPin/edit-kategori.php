<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
	echo '<script>window.location="login.php"</script>';
}

$kategori = mysqli_query($conn, "SELECT * FROM tb_category WHERE category_id='".$_GET['id']."'");
if(mysqli_num_rows($kategori) == 0){
	echo '<script>window.location="data-kategori.php"</script>';
}
$k = mysqli_fetch_object($kategori);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Kategori | WarPin</title>

	<link rel="stylesheet" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

	<style>
		/* tambahan khusus biar footer nempel bawah */
		body{
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}
		.section{
			flex: 1;
		}
	</style>
</head>
<body>

<header>
	<div class="container">
		<h1><a href="dashboard.php">WarPin</a></h1>
	</div>
</header>

<div class="section">
	<div class="container">
		<h3>Edit Data Kategori</h3>
		<div class="box">
			<form method="POST">
				<input type="text" name="nama" class="input-control" value="<?= $k->category_name ?>" required>

				<button type="submit" name="submit" class="btn">
					<i class="fa-solid fa-save"></i> Simpan
				</button>
			</form>

			<?php
			if (isset($_POST['submit'])) {
				$nama = ucwords($_POST['nama']);

				$update = mysqli_query($conn,
					"UPDATE tb_category SET category_name='$nama'
					 WHERE category_id='$k->category_id'");

				if ($update) {
					echo '<script>alert("Edit data berhasil");window.location="data-kategori.php"</script>';
				} else {
					echo 'Gagal: '.mysqli_error($conn);
				}
			}
			?>
		</div>
	</div>
</div>

<footer>
	<div class="container">
		<small>Copyright &copy; 2025 - WarPin.</small>
	</div>
</footer>

</body>
</html>
