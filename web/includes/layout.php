<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

function page_header($title = '') {
	$mall = setting('mall_name', 'Robinson Lifestyle Lat Krabang');
	$u = current_user();
	$full = $title ? ($title . ' · ' . $mall) : $mall;
	?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($full) ?></title>
	<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
	<a class="brand" href="/index.php">
		<span class="brand-mark">R</span>
		<span class="brand-text">
			<strong>Robinson Lifestyle</strong>
			<small>Lat Krabang · Indoor Wayfinding</small>
		</span>
	</a>
	<nav class="mainnav">
		<a href="/index.php">Directory</a>
		<a href="/search.php">Search</a>
		<a href="/map.php">Map</a>
		<a href="/qr.php">Scan QR</a>
		<a href="/navigate.php">Navigate</a>
		<?php if ($u): ?>
			<a class="nav-admin" href="/admin/index.php">Admin</a>
			<a href="/logout.php">Sign out</a>
		<?php else: ?>
			<a class="nav-admin" href="/login.php">Staff</a>
		<?php endif; ?>
	</nav>
</header>
<main class="wrap">
<?php
}

function page_footer() {
	?>
</main>
<footer class="footsign">
	<span>You Are Here · Robinson Lifestyle Lat Krabang</span>
	<span>Level G–1 · Open daily 10:00–22:00</span>
</footer>
</body>
</html>
<?php
}
