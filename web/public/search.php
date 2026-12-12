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
<h1>Find a Store</h1>
<p class="sub">Search by shop name or category — for example "coffee", "Fashion" or "bank".</p>

<form class="panel" method="get" action="/search.php" role="search">
	<label for="q">Search</label>
	<div style="display:flex; gap:10px;">
		<input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Shop name or category" autofocus>
		<button class="btn" type="submit">Search</button>
	</div>
</form>

<?php if ($q !== ''): ?>
	<p class="sub">Results for <strong><?= $q ?></strong> — <?= count($results) ?> found.</p>
	<?php if (!$results): ?>
		<div class="notice">No stores matched your search. Try a shorter keyword.</div>
	<?php else: ?>
		<div class="board">
			<?php foreach ($results as $s): ?>
				<a class="store" href="/store.php?id=<?= (int)$s['id'] ?>">
					<h3><?= e($s['name']) ?></h3>
					<div class="meta"><span class="chip"><?= e($s['cat_name']) ?></span> Floor <?= e($s['floor_code']) ?> · <?= e($s['zone_name']) ?></div>
					<div class="meta"><?= e($s['description']) ?></div>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
<?php endif; ?>
<?php
page_footer();
