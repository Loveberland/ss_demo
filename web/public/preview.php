<?php
require_once '/var/www/includes/layout.php';

// Fetch a store's website so visitors can peek at it without leaving the kiosk.
$url = $_GET['url'] ?? '';

page_header('Website preview');
?>
<h1>Website preview</h1>
<?php if ($url): ?>
	<p class="lede">Showing content from <strong><?= e($url) ?></strong></p>
	<?php
	$body = @file_get_contents($url);
	if ($body === false) {
		echo '<div class="error">Could not load that address.</div>';
	} else {
		echo '<div class="panel"><pre style="white-space:pre-wrap;max-height:520px;overflow:auto">'
			. e(substr($body, 0, 6000)) . '</pre></div>';
	}
	?>
	<p><a class="btn ghost" href="javascript:history.back()">Back</a></p>
<?php else: ?>
	<div class="notice">No address given.</div>
<?php endif; ?>
<?php
page_footer();
