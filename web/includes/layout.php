<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

function page_header($title = '') {
	$mall = setting('mall_name', 'Robinson Lifestyle Lat Krabang');
	$u = current_user();
	$full = $title ? ($title . ' · ' . $mall) : $mall;
	$self = $_SERVER['PHP_SELF'] ?? '';
	$here = strpos($self, '/admin/') === false ? basename($self) : '';
	$nav = [
		'index.php'    => 'Directory',
		'search.php'   => 'Search',
		'map.php'      => 'Map',
		'qr.php'       => 'Scan QR',
		'navigate.php' => 'Directions',
	];
	?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($full) ?></title>
	<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
	<a class="wordmark" href="/index.php">
		<b>Robinson</b>
		<span>Lat Krabang · Wayfinding</span>
	</a>
	<nav class="nav">
		<?php foreach ($nav as $file => $label): ?>
			<a href="/<?= $file ?>" class="<?= $here === $file ? 'is-active' : '' ?>"><?= $label ?></a>
		<?php endforeach; ?>
		<?php if ($u): ?>
			<a class="staff" href="/admin/index.php">Admin</a>
			<a href="/logout.php">Sign out</a>
		<?php else: ?>
			<a class="staff" href="/login.php">Staff</a>
		<?php endif; ?>
	</nav>
</header>
<main class="wrap">
<?php
}

function page_footer() {
	?>
</main>
<footer class="site-footer">
	<span>Robinson Lifestyle Lat Krabang</span>
	<span>Open daily 10:00–22:00</span>
</footer>
</body>
</html>
<?php
}
