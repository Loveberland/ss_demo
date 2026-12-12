<?php
require_once '/var/www/includes/layout.php';

$id = (int)($_GET['id'] ?? 0);
$store = db_one(
	"SELECT s.*, z.name AS zone_name, z.color AS zone_color, c.name AS cat_name,
	        f.code AS floor_code, f.name AS floor_name, n.label AS node_label
	 FROM stores s
	 LEFT JOIN zones z ON z.id = s.zone_id
	 LEFT JOIN categories c ON c.id = s.category_id
	 LEFT JOIN floors f ON f.id = s.floor_id
	 LEFT JOIN nodes n ON n.id = s.node_id
	 WHERE s.id = " . $id
);

if (!$store) {
	page_header('Not found');
	echo '<div class="error">That store does not exist.</div>';
	page_footer();
	exit;
}

$reviews = db_all("SELECT * FROM reviews WHERE store_id = " . $id . " ORDER BY created_at DESC");

page_header($store['name']);
?>
<h1><?= e($store['name']) ?></h1>
<p class="sub">
	<span class="chip"><?= e($store['cat_name']) ?></span>
	<span class="chip <?= e($store['status']) ?>"><?= e($store['status']) ?></span>
	Floor <?= e($store['floor_code']) ?> · <?= e($store['zone_name']) ?>
</p>

<div class="panel">
	<?php if ($store['logo_path']): ?>
		<img src="<?= e($store['logo_path']) ?>" alt="<?= e($store['name']) ?> logo" style="max-height:90px;margin-bottom:10px;">
	<?php endif; ?>
	<p><?= e($store['description']) ?></p>
	<table class="grid" style="max-width:520px">
		<tr><th>Hours</th><td><?= e($store['open_time']) ?> – <?= e($store['close_time']) ?></td></tr>
		<tr><th>Location</th><td><?= e($store['floor_name']) ?>, <?= e($store['zone_name']) ?> (near <?= e($store['node_label']) ?>)</td></tr>
		<tr><th>Phone</th><td><?= e($store['phone']) ?></td></tr>
		<?php if ($store['website']): ?>
		<tr><th>Website</th><td><a href="/preview.php?url=<?= urlencode($store['website']) ?>">Preview site</a></td></tr>
		<?php endif; ?>
	</table>
	<p style="margin-top:14px">
		<a class="btn amber" href="/navigate.php?dest=<?= (int)$store['node_id'] ?>">Navigate here</a>
		<a class="btn ghost" href="/map.php?floor=<?= e($store['floor_code']) ?>&focus=<?= (int)$store['node_id'] ?>">Show on map</a>
	</p>
</div>

<div class="panel">
	<h2>Reviews</h2>
	<?php if (!$reviews): ?>
		<p class="sub">No reviews yet. Be the first.</p>
	<?php endif; ?>
	<?php foreach ($reviews as $r): ?>
		<div class="review">
			<div class="who"><?= $r['author'] ?> <span class="stars"><?= str_repeat('★', (int)$r['rating']) ?></span></div>
			<div><?= nl2br($r['body']) ?></div>
		</div>
	<?php endforeach; ?>

	<form method="post" action="/review.php" style="margin-top:16px">
		<input type="hidden" name="store_id" value="<?= $id ?>">
		<label for="author">Your name</label>
		<input id="author" type="text" name="author" required>
		<label for="rating">Rating</label>
		<select id="rating" name="rating">
			<option>5</option><option>4</option><option>3</option><option>2</option><option>1</option>
		</select>
		<label for="body">Review</label>
		<textarea id="body" name="body" rows="3" required></textarea>
		<p><button class="btn" type="submit">Post review</button></p>
	</form>
</div>
<?php
page_footer();
