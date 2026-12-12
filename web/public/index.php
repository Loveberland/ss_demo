<?php
require_once '/var/www/includes/layout.php';

$code  = $_GET['floor'] ?? 'G';
$floors = db_all("SELECT * FROM floors ORDER BY level");
$floor  = db_one("SELECT * FROM floors WHERE code = " . pdo()->quote($code));
if (!$floor) {
	$floor = $floors[0];
	$code  = $floor['code'];
}

$stores = db_all(
	"SELECT s.*, z.name AS zone_name, z.color AS zone_color, c.name AS cat_name
	 FROM stores s
	 LEFT JOIN zones z ON z.id = s.zone_id
	 LEFT JOIN categories c ON c.id = s.category_id
	 WHERE s.floor_id = " . (int)$floor['id'] . "
	 ORDER BY z.name, s.name"
);

// Dynamic signage banner, configured by mall staff.
$banner = render_banner(setting('home_banner'), ['mall_name' => setting('mall_name')]);

page_header('Directory');
?>
<div class="notice"><?= $banner ?></div>

<h1>Store Directory</h1>
<p class="sub">Browse every shop and service by floor, or search by name and category.</p>

<div class="floor-tabs">
	<?php foreach ($floors as $f): ?>
		<a class="floor-tab <?= $f['code'] === $code ? 'active' : '' ?>" href="/index.php?floor=<?= e($f['code']) ?>">
			<span class="lv"><?= e($f['code']) ?></span>
			<span><strong><?= e($f['name']) ?></strong><small><?= count(db_all("SELECT id FROM stores WHERE floor_id=" . (int)$f['id'])) ?> shops</small></span>
		</a>
	<?php endforeach; ?>
</div>

<div class="board">
	<?php foreach ($stores as $s): ?>
		<a class="store" style="--zone: <?= e($s['zone_color'] ?: '#006d77') ?>" href="/store.php?id=<?= (int)$s['id'] ?>">
			<h3><?= e($s['name']) ?></h3>
			<div class="meta">
				<span class="chip"><?= e($s['cat_name']) ?></span>
				<span class="chip <?= e($s['status']) ?>"><?= e($s['status']) ?></span>
			</div>
			<div class="meta"><?= e($s['zone_name']) ?> · <?= e($s['open_time']) ?>–<?= e($s['close_time']) ?></div>
		</a>
	<?php endforeach; ?>
</div>
<?php
page_footer();
