<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$counts = [
	'stores'   => db_one("SELECT count(*) c FROM stores")['c'],
	'nodes'    => db_one("SELECT count(*) c FROM nodes")['c'],
	'qrcodes'  => db_one("SELECT count(*) c FROM qrcodes")['c'],
	'reviews'  => db_one("SELECT count(*) c FROM reviews")['c'],
	'admins'   => db_one("SELECT count(*) c FROM admins")['c'],
];

page_header('Admin');
?>
<h1>Admin Console</h1>
<p class="sub">Signed in as <strong><?= e($u['username']) ?></strong> — role <?= e($u['role']) ?>.</p>

<div class="board">
	<a class="store" href="/admin/stores.php"><h3>Stores</h3><div class="meta"><?= (int)$counts['stores'] ?> records · add, edit, delete</div></a>
	<a class="store" href="/admin/nodes.php"><h3>Map &amp; Nodes</h3><div class="meta"><?= (int)$counts['nodes'] ?> nodes · paths &amp; connectors</div></a>
	<a class="store" href="/admin/qrcodes.php"><h3>QR Codes</h3><div class="meta"><?= (int)$counts['qrcodes'] ?> stickers · bind to nodes</div></a>
	<a class="store" href="/admin/qrtools.php"><h3>QR Generator</h3><div class="meta">Render printable QR images</div></a>
	<a class="store" href="/admin/settings.php"><h3>Signage</h3><div class="meta">Home banner &amp; mall name</div></a>
	<a class="store" href="/admin/accounts.php"><h3>Accounts</h3><div class="meta"><?= (int)$counts['admins'] ?> staff accounts</div></a>
</div>
<?php
page_footer();
