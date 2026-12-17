<?php
session_start();
error_reporting(0);
$_SESSION=[];
if($_POST['clogin']){

  $temail=$_POST['temail'];
  $tpass=md5($_POST['tpass']);

  require_once 'config.php';
  $db=new Database();

  $ada=$db->countWhere("user",[
    'alamat_email'=>$temail,
    'pass'=>$tpass
  ]);

  if($ada>0){
    $d=$db->get("user",['alamat_email'=>$temail]);
    $role=$d['role'];

    $_SESSION[$role]=true;
	$_SESSION['email']=$temail; //agar user/index bisa nangkep
    echo "<script>alert('Berhasil login sebagai $role');
	window.location.href = '".$role."/'; 
	</script>"; // suambungkan ke role pake header bawaan js
    // header("location: ./$role");
  }else{
    echo "<script>alert('Username atau Password salah!');</script>";
  }
	// $adaE=$db->countWhere("user",[
	// 	'alamat_email'=>$temail,
	// 	// 'pass'=>$tpass
	// ]);
	// $adaP=$db->countWhere("user",[
	// 	'alamat_email'=>$temail,
	// 	'pass'=>$tpass
	// ]);
	// if($adaE==0){
	// 	echo "<script>alert('Email salah!')</script>";
	// }
	// elseif($adaP==0){
	// 	echo "<script>alert('Password salah!')</script>";
	// }
	// else{
	// 	$d=$db->get("user",['user'=>$temail]);
	// 	$role=$d['role'];
	// 	$_SESSION[$role]=true;
	// 	header("location : ./$role");
	// 	// exit;
	// }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Sign up page demo for the free AdminKit Bootstrap 5 admin template. A responsive registration form for your dashboard.">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="shortcut icon" href="./assets/img/icon-simpul/simpul_icon.png" />

	<link rel="canonical" href="https://demo-mit.adminkit.io/pages-sign-up" />

	<title>Sign Up | SIMPUL</title>

	<!-- Color mode before the first paint (src/js/head.js). Vite leaves vite-ignore tags as they are; vite.config.js builds the file. -->
	<script src="/assets/js/head.js"></script>

	<script type="module" crossorigin src="./assets/js/app.js"></script>
	<link rel="stylesheet" crossorigin href="./assets/css/app.css">
  <link rel="preload" href="./assets/fonts/inter-latin-400-normal-C38fXH4l.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="./assets/fonts/inter-latin-600-normal-LgqL8muc.woff2" as="font" type="font/woff2" crossorigin>
</head>

<body>
  <header>
	<nav class="navbar navbar-expand-sm bg-light navbar-light py-1 fixed-top">
		<div class="container-fluid">
			<a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="index.php">
				<img src="./assets/img/icon-simpul/simpul_icon.png" alt="logo-simpul" height="24">
					<span class="fw-bold">SIMPUL</span>
				
				</a>
				<span class="navbar-text">Sistem Informasi Pengelolaan Sekretariat HMPS Informatika</span>
		</div>
	</nav>
  </header>

	<main class="d-flex w-100 reveal-cards">
		<div class="container d-flex flex-column">
			<div class="row gx-0 vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">
						
						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
									<div class="text-center mt-4">
										<img src="./assets/img/icon-simpul/simpul_icon.png" alt="icon-simpul" height="80">
										<h1 class="fw-bold"> SIMPUL</h1>
										<!-- mb-0 : jadi kecil
										 small : lebih kecil
										 text-muted : ketebalan warna (fw-normal/fw-semibold/text-dark)
										 d-md-inline
										  -->
										<p class="mb-0 small text-muted  ">
											Sistem Informasi Pengelolaan sekreteriat HMPS Informatika.
										</p>
									</div>
									<form method="POST">
										<!-- <div class="mb-3">
											<label class="form-label">Full name</label>
											<input class="form-control form-control-lg" type="text" name="name" placeholder="Enter your name" />
										</div> -->
										<div class="mb-3">
											<label class="form-label fw-semibold">Email</label>
											<input name="temail"class="form-control form-control-lg" type="email" name="email" placeholder="nim@mhs.uinsaizu.ac.id" />
										</div>
										<div class="mb-3">
											<label class="form-label fw-semibold">Password</label>
											<input name = "tpass"class="form-control form-control-lg" type="password" name="password" placeholder="Masukkan password" />
											<span class=" mb-0 small text-muted">Password anda telah <strong>terenkripsi</strong></span>
										</div>
										<div class="d-grid gap-2 mt-3">
											<input type="submit"  class="btn btn-lg btn-primary" name="clogin" value="Masuk ke sistem">
										</div>
									</form>
								</div>
							</div>
						</div>
						<!-- <p class="text-center mb-3">
							Already have account? <a href="pages-sign-in.html">Log In</a>
						</p> -->
					</div>
				</div>
			</div>
		</div>
	</main>
  <footer class="bg-white border-top py-2 mt-auto text-center fixed-bottom">
	<div class="container-fluid">
		<p class="mb-0 small text-muted align-center">
			&copy; 2026 SIMPUL &mdash; Putra Gading Ramadhan
		</p>
	</div>
  </footer>

</body>

</html>