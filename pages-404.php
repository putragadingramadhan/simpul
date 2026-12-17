<!-- ---
name: pages-404
title: 404
layout: auth.hbs
active: { auth: true, page-404: true }
meta_description: "404 error page demo for the free AdminKit Bootstrap 5 admin template. A responsive not-found page for your dashboard."
--- -->
<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./assets/img/simpul_icon.png" />
  <link rel="icon" href="./assets/img/icon-simpul/simpul_icon.png" />
  <link rel="stylesheet" href="./assets/css/app.css" />
  <link rel="icon" href="./assets/img/icon-simpul/simpul_icon.png"/>
  <title>404-Page Not Found | SIMPUL</title>
</head>
<body>
  <header>
	<nav class="navbar navbar-expand-sm bg-light navbar-light py-1">
		<div class="container-fluid">
			<a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="index.php">
				<img src="./assets/img/icon-simpul/simpul_icon.png" alt="logo-simpul" height="24">
					<span class="fw-bold">SIMPUL</span>
				
				</a>
				<span class="navbar-text">Sistem Informasi Pengelolaan Sekretariat HMPS Informatika</span>
		</div>
	</nav>
  </header>
  <div class="text-center" style="margin : 200px auto;">
    <h1 class="display-1 fw-bold">404</h1>
    <p class="h2">Page not found.</p>
    <p class="lead fw-normal mt-3 mb-4">The page you are looking for might have been removed.</p>
    <a href="./" class="btn btn-primary btn-lg">Return to website</a>
  </div>

  <footer class="bg-white border-top py-2 mt-auto text-center fixed-bottom">
	<div class="container-fluid">
		<p class="mb-0 small text-muted align-center">
			&copy; 2026 SIMPUL &mdash; Putra Gading Ramadhan
		</p>
	</div>
  </footer>

  <script src="./assets/js/app.js"></script>
</body>
</html>
