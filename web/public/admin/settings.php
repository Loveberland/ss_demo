<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	db_run("UPDATE settings SET svalue = ? WHERE skey = 'mall_name'", [$_POST['mall_name'] ?? '']);
	db_run("UPDATE settings SET svalue = ? WHERE skey = 'home_banner'", [$_POST['home_banner'] ?? '']);
	$msg = 'Signage updated.';
}

$mall   = setting('mall_name');
$banner = setting('home_banner');
$preview = render_banner($banner, ['mall_name' => $mall]);

page_header('Admin · Signage');
?>
<h1>Home signage</h1>
<p class="lede">The banner supports placeholders like <code>{{ mall_name }}</code>.</p>
<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<form class="panel" method="post" style="max-width:640px">
	<label>Mall name</label>
	<input type="text" name="mall_name" value="<?= e($mall) ?>">
	<label>Home banner template</label>
	<textarea name="home_banner" rows="3"><?= e($banner) ?></textarea>
	<p style="margin-top:12px"><button class="btn" type="submit">Save</button></p>
</form>

<div class="panel">
	<h2>Live preview</h2>
	<div class="notice"><?= $preview ?></div>
</div>
<?php
page_footer();
