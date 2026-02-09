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
	<title>Tambah Kategori | WarPin</title>

	<link rel="stylesheet" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
</head>
<body>

<!-- HEADER (SAMA DENGAN EDIT) -->
<header>
	<div class="container">
		<h1><a href="dashboard.php">WarPin</a></h1>
	</div>
</header>

<!-- CONTENT -->
<div class="section">
	<div class="container">
		<h3>Tambah Data Kategori</h3>

		<div class="box">
			<form action="" method="POST">

				<div class="form-group">
					<label>Nama Kategori</label>
					<input type="text" name="nama" class="input-control"
					placeholder="Nama Kategori" required>
				</div>

				<input type="submit" name="submit" value="Simpan Kategori" class="btn">

			</form>

			<?php
			if(isset($_POST['submit'])){
				$nama = ucwords($_POST['nama']);

				$insert = mysqli_query($conn,
					"INSERT INTO tb_category VALUES (
						null,
						'".$nama."'
					)"
				);

				if($insert){
					echo '<script>alert("Kategori berhasil ditambahkan");window.location="data-kategori.php"</script>';
				}else{
					echo mysqli_error($conn);
				}
			}
			?>
		</div>
	</div>
</div>

<!-- FOOTER (SAMA DENGAN EDIT) -->
<footer>
	<div class="container">
		<small>Copyright &copy; 2025 - WarPin.</small>
	</div>
</footer>

</body>
</html>
