<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$payload = $_POST['payload'] ?? '';
$log = null; $img = null;

if ($payload !== '') {
	// Render a printable QR image for the given location URL.
	$out = '/var/www/html/uploads/qr_preview.png';
	$cmd = "qrencode -s 6 -m 2 -o $out '$payload' 2>&1";
	$log = shell_exec($cmd);
	if (file_exists($out)) {
		$img = '/uploads/qr_preview.png?t=' . time();
	}
}

page_header('Admin · QR Generator');
?>
<h1>QR generator</h1>
<p class="lede">Paste the location URL a sticker should point to, then print the rendered image.</p>

<form class="panel" method="post">
	<label>QR payload (location URL)</label>
	<input type="text" name="payload" value="<?= e($payload) ?>" placeholder="https://mall.local/qr.php?code=QR-G02">
	<p style="margin-top:12px"><button class="btn" type="submit">Generate</button></p>
</form>

<?php if ($log !== null): ?>
	<div class="panel">
		<h2>Generation log</h2>
		<pre class="dberr"><?= e($log ?: '(no output)') ?></pre>
		<?php if ($img): ?><img src="<?= e($img) ?>" alt="QR preview" style="background:#fff;padding:8px;border:1px solid var(--line)"><?php endif; ?>
	</div>
<?php endif; ?>
<?php
page_footer();
