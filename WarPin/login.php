<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Bukawarung</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
</head>
<body>
<section id="bg-login">
  <div class="login-wrapper">
    
    <div class="login-card">
      <h2>Admin Login</h2>
      <p class="subtitle">Selamat datang kembali 👋</p>

      <form action="" method="POST">
        <div class="input-group">
          <span class="icon">👤</span>
          <input type="text" name="user" placeholder="Username" required>
        </div>

        <div class="input-group">
          <span class="icon">🔒</span>
          <input type="password" name="pass" placeholder="Password" required>
        </div>

        <button type="submit" name="submit" class="btn-login">
          Login
        </button>
      </form>
    </div>

  </div>

<?php 
	if(isset($_POST['submit'])){
		session_start();
		include 'db.php';

		$user = mysqli_real_escape_string($conn, $_POST['user']);
		$pass = mysqli_real_escape_string($conn, $_POST['pass']);

		$cek = mysqli_query($conn, "SELECT * FROM tb_admin 
			WHERE username = '".$user."' 
			AND password = '".MD5($pass)."'");

		if(mysqli_num_rows($cek) > 0){
			$d = mysqli_fetch_object($cek);
			$_SESSION['status_login'] = true;
			$_SESSION['a_global'] = $d;
			$_SESSION['id'] = $d->admin_id;
			echo '<script>window.location="dashboard.php"</script>';
		}else{
			echo '<script>alert("Username atau password salah!")</script>';
		}
	}
?>
</section>
</body>
</html>