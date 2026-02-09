<?php 
session_start();
include 'db.php';
if($_SESSION['status_login'] != true){
	echo '<script>window.location="login.php"</script>';
}

$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id='".$_GET['id']."'");
if(mysqli_num_rows($produk) == 0){
	echo '<script>window.location="data-produk.php"</script>';
}
$p = mysqli_fetch_object($produk);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Produk | WarPin</title>

	<link rel="stylesheet" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>

	<style>
		body{
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}
		.section{
			flex: 1;
		}
		.form-group{
			margin-bottom: 15px;
		}
		.form-group label{
			font-weight: 600;
			display: block;
			margin-bottom: 6px;
		}
		.form-group input,
		.form-group select,
		.form-group textarea{
			width: 100%;
			padding: 10px;
			border-radius: 6px;
			border: 1px solid #ccc;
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
		<h3>Edit Data Produk</h3>

		<div class="box">
			<form method="POST" enctype="multipart/form-data">

				<div class="form-group">
					<label>Kategori</label>
					<select name="kategori" required>
						<option value="">-- Pilih --</option>
						<?php
						$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
						while($r = mysqli_fetch_array($kategori)){
						?>
						<option value="<?= $r['category_id'] ?>" <?= ($r['category_id'] == $p->category_id)?'selected':''; ?>>
							<?= $r['category_name'] ?>
						</option>
						<?php } ?>
					</select>
				</div>

				<div class="form-group">
					<label>Nama Produk</label>
					<input type="text" name="nama" value="<?= $p->product_name ?>" required>
				</div>

				<div class="form-group">
					<label>Harga</label>
					<input type="number" name="harga" value="<?= $p->product_price ?>" required>
				</div>

				<div class="form-group">
					<label>Gambar Saat Ini</label>
					<img src="produk/<?= $p->product_image ?>" width="120" style="display:block;margin-bottom:10px;border-radius:8px">
					<input type="hidden" name="foto" value="<?= $p->product_image ?>">
					<input type="file" name="gambar" accept="image/*">
				</div>

				<div class="form-group">
					<label>Deskripsi</label>
					<textarea name="deskripsi" id="deskripsi"><?= $p->product_description ?></textarea>
				</div>

				<div class="form-group">
					<label>Status</label>
					<select name="status">
						<option value="1" <?= ($p->product_status==1)?'selected':''; ?>>Aktif</option>
						<option value="0" <?= ($p->product_status==0)?'selected':''; ?>>Tidak Aktif</option>
					</select>
				</div>

				<button type="submit" name="submit" class="btn">
					<i class="fa-solid fa-save"></i> Update Produk
				</button>

			</form>

			<?php
			if(isset($_POST['submit'])){
				$kategori  = $_POST['kategori'];
				$nama      = $_POST['nama'];
				$harga     = $_POST['harga'];
				$deskripsi = $_POST['deskripsi'];
				$status    = $_POST['status'];
				$foto      = $_POST['foto'];

				$filename = $_FILES['gambar']['name'];
				$tmp_name = $_FILES['gambar']['tmp_name'];

				if($filename != ''){
					$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
					$allowed = ['jpg','jpeg','png','gif'];

					if(!in_array($ext, $allowed)){
						echo '<script>alert("Format gambar tidak diizinkan")</script>';
						exit;
					}

					$newname = 'produk_'.time().'.'.$ext;
					unlink('produk/'.$foto);
					move_uploaded_file($tmp_name, 'produk/'.$newname);
					$namagambar = $newname;
				}else{
					$namagambar = $foto;
				}

				$update = mysqli_query($conn,"UPDATE tb_product SET
					category_id='$kategori',
					product_name='$nama',
					product_price='$harga',
					product_description='$deskripsi',
					product_image='$namagambar',
					product_status='$status'
					WHERE product_id='$p->product_id'
				");

				if($update){
					echo '<script>alert("Produk berhasil diupdate");window.location="data-produk.php"</script>';
				}else{
					echo mysqli_error($conn);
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

<script>
	CKEDITOR.replace('deskripsi');
</script>

</body>
</html>
