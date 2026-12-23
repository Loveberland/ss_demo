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
<h1>Admin console</h1>
<p class="lede">Signed in as <strong><?= e($u['username']) ?></strong> — role <?= e($u['role']) ?>.</p>

<a class="shop" href="/admin/stores.php"><span class="shop-name">Stores</span><span class="shop-right"><?= (int)$counts['stores'] ?> records · add, edit, delete</span></a>
<a class="shop" href="/admin/nodes.php"><span class="shop-name">Map &amp; nodes</span><span class="shop-right"><?= (int)$counts['nodes'] ?> nodes · paths &amp; connectors</span></a>
<a class="shop" href="/admin/qrcodes.php"><span class="shop-name">QR codes</span><span class="shop-right"><?= (int)$counts['qrcodes'] ?> stickers · bind to nodes</span></a>
<a class="shop" href="/admin/qrtools.php"><span class="shop-name">QR generator</span><span class="shop-right">Render printable QR images</span></a>
<a class="shop" href="/admin/settings.php"><span class="shop-name">Signage</span><span class="shop-right">Home banner &amp; mall name</span></a>
<a class="shop" href="/admin/accounts.php"><span class="shop-name">Accounts</span><span class="shop-right"><?= (int)$counts['admins'] ?> staff accounts</span></a>
<?php
page_footer();
