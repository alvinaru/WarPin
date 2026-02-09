<?php 
session_start();
include 'db.php';
if($_SESSION['status_login'] != true){
	echo '<script>window.location="login.php"</script>';
}

$query = mysqli_query($conn, "SELECT * FROM tb_admin WHERE admin_id = '".$_SESSION['id']."' ");
$d = mysqli_fetch_object($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil | WarPin</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
	<h2>WarPin</h2>
	<ul>
		<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
		<li class="active"><a href="profil.php"><i class="fa-solid fa-user"></i> Profil</a></li>
		<li><a href="data-kategori.php"><i class="fa-solid fa-list"></i> Kategori</a></li>
		<li><a href="data-produk.php"><i class="fa-solid fa-box"></i> Produk</a></li>
		<li><a href="data-pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
		<li><a href="keluar.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
	</ul>
</div>

<!-- MAIN -->
<div class="main">

	<div class="topbar">
		<h3>Profil Admin</h3>
	</div>

	<!-- PROFIL -->
	<div class="card">
		<h4>Ubah Profil</h4>
		<form method="POST" class="form-grid">
			<input type="text" name="nama" value="<?= $d->admin_name ?>" placeholder="Nama Lengkap" required>
			<input type="text" name="user" value="<?= $d->username ?>" placeholder="Username" required>
			<input type="text" name="hp" value="<?= $d->admin_telp ?>" placeholder="No HP" required>
			<input type="email" name="email" value="<?= $d->admin_email ?>" placeholder="Email" required>
			<textarea name="alamat" placeholder="Alamat" required><?= $d->admin_address ?></textarea>

			<button type="submit" name="submit" class="btn-primary">
				<i class="fa-solid fa-save"></i> Simpan Profil
			</button>
		</form>

		<?php
		if(isset($_POST['submit'])){
			$nama = ucwords($_POST['nama']);
			$user = $_POST['user'];
			$hp = $_POST['hp'];
			$email = $_POST['email'];
			$alamat = ucwords($_POST['alamat']);

			$update = mysqli_query($conn,"UPDATE tb_admin SET
				admin_name='$nama',
				username='$user',
				admin_telp='$hp',
				admin_email='$email',
				admin_address='$alamat'
				WHERE admin_id='$d->admin_id'");

			if($update){
				echo "<script>alert('Profil berhasil diubah');location='profil.php';</script>";
			}
		}
		?>
	</div>

	<!-- PASSWORD -->
	<div class="card">
		<h4>Ubah Password</h4>
		<form method="POST" class="form-grid">
			<input type="password" name="pass1" placeholder="Password Baru" required>
			<input type="password" name="pass2" placeholder="Konfirmasi Password" required>

			<button type="submit" name="ubah_password" class="btn-warning">
				<i class="fa-solid fa-key"></i> Ubah Password
			</button>
		</form>

		<?php
		if(isset($_POST['ubah_password'])){
			if($_POST['pass1'] != $_POST['pass2']){
				echo "<script>alert('Password tidak sama');</script>";
			}else{
				mysqli_query($conn,"UPDATE tb_admin SET password='".md5($_POST['pass1'])."' 
					WHERE admin_id='$d->admin_id'");
				echo "<script>alert('Password berhasil diubah');location='profil.php';</script>";
			}
		}
		?>
	</div>

</div>
</body>
</html>
