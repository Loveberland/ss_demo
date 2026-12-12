<?php
session_start();
require_once '/var/www/includes/layout.php';

$msg = '';
$code = $_GET['code'] ?? ($_POST['code'] ?? '');
if ($code !== '') {
	$row = db_one("SELECT q.code, q.label, n.id AS node_id, n.floor_id, n.label AS node_label
	               FROM qrcodes q JOIN nodes n ON n.id = q.node_id
	               WHERE q.code = " . pdo()->quote($code));
	if ($row) {
		$_SESSION['pos'] = (int)$row['node_id'];
		$_SESSION['pos_label'] = $row['node_label'];
		$msg = 'Location set: ' . $row['node_label'] . ' (' . $row['label'] . ').';
	} else {
		$msg = 'Unknown QR code.';
	}
}

$allCodes = db_all("SELECT code, label FROM qrcodes ORDER BY code");
$pos = $_SESSION['pos_label'] ?? null;

page_header('Scan QR');
?>
<h1>Scan a QR Code</h1>
<p class="sub">Each pillar and entrance has a QR sticker. Scan one to drop your "You Are Here" pin, then start navigating.</p>

<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
	<h2>Enter code</h2>
	<form method="get" action="/qr.php" style="display:flex;gap:10px;max-width:420px">
		<input type="text" name="code" placeholder="e.g. QR-G02" value="">
		<button class="btn" type="submit">Set position</button>
	</form>
</div>

<div class="panel">
	<h2>Or pick a nearby sticker</h2>
	<div class="board">
		<?php foreach ($allCodes as $c): ?>
			<a class="store" href="/qr.php?code=<?= urlencode($c['code']) ?>">
				<h3><?= e($c['code']) ?></h3>
				<div class="meta"><?= e($c['label']) ?></div>
			</a>
		<?php endforeach; ?>
	</div>
</div>

<?php if ($pos): ?>
	<div class="panel">
		<p>Current position: <strong><?= e($pos) ?></strong></p>
		<a class="btn amber" href="/navigate.php">Navigate from here</a>
	</div>
<?php endif; ?>
<?php
page_footer();
