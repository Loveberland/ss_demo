<?php
require_once '/var/www/includes/layout.php';

$q = $_GET['q'] ?? '';
$results = [];

if ($q !== '') {
	$sql = "SELECT s.id, s.name, s.description, s.open_time, s.close_time,
	               c.name AS cat_name, f.code AS floor_code, z.name AS zone_name
	        FROM stores s
	        LEFT JOIN categories c ON c.id = s.category_id
	        LEFT JOIN floors f ON f.id = s.floor_id
	        LEFT JOIN zones z ON z.id = s.zone_id
	        WHERE s.name ILIKE '%$q%' OR c.name ILIKE '%$q%'";
	$results = db_all($sql);
}

page_header('Search');
?>
<h1>Find a store</h1>
<p class="lede">Search by shop name or category — for example "coffee", "Fashion" or "bank".</p>

<form method="get" action="/search.php" role="search">
	<label for="q">Search</label>
	<div class="searchbar">
		<input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Shop name or category" autofocus>
		<button class="btn" type="submit">Search</button>
	</div>
</form>

<?php if ($q !== ''): ?>
	<p class="results-note">Results for <strong><?= $q ?></strong> — <?= count($results) ?> found.</p>
	<?php if (!$results): ?>
		<div class="notice">No stores matched your search. Try a shorter keyword.</div>
	<?php else: ?>
		<?php foreach ($results as $s): ?>
			<a class="shop" href="/store.php?id=<?= (int)$s['id'] ?>">
				<span>
					<span class="shop-name"><?= e($s['name']) ?></span><br>
					<span class="shop-cat"><?= e($s['cat_name']) ?> · Floor <?= e($s['floor_code']) ?> · <?= e($s['zone_name']) ?></span><br>
					<span class="shop-cat"><?= e($s['description']) ?></span>
				</span>
				<span class="shop-right"></span>
			</a>
		<?php endforeach; ?>
	<?php endif; ?>
<?php endif; ?>
<?php
page_footer();
