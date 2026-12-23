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

<h1>Store directory</h1>
<p class="lede">Browse every shop and service by floor, or search by name and category.</p>

<div class="floors">
	<?php foreach ($floors as $f): ?>
		<a class="floor <?= $f['code'] === $code ? 'is-active' : '' ?>" href="/index.php?floor=<?= e($f['code']) ?>">
			<span class="mark"><?= e($f['code']) ?></span>
			<span class="name"><?= e($f['name']) ?><small><?= count(db_all("SELECT id FROM stores WHERE floor_id=" . (int)$f['id'])) ?> shops</small></span>
		</a>
	<?php endforeach; ?>
</div>

<?php $zone = null; foreach ($stores as $s): ?>
	<?php if ($s['zone_name'] !== $zone): $zone = $s['zone_name']; ?>
		<?php if ($zone !== $stores[0]['zone_name']): ?></div><?php endif; ?>
		<div class="zone-head">
			<span class="swatch" style="--zone: <?= e($s['zone_color'] ?: '#73787f') ?>"></span>
			<span class="zone-name"><?= e($s['zone_name']) ?></span>
		</div>
		<div class="zone-group">
	<?php endif; ?>
		<a class="shop" href="/store.php?id=<?= (int)$s['id'] ?>">
			<span>
				<span class="shop-name"><?= e($s['name']) ?></span><br>
				<span class="shop-cat"><?= e($s['cat_name']) ?></span>
			</span>
			<span class="shop-right">
				<?= e($s['open_time']) ?>–<?= e($s['close_time']) ?>
				<?php if ($s['status'] !== 'open'): ?>
					<span class="status status--<?= e($s['status']) ?>"> · <?= e($s['status']) ?></span>
				<?php endif; ?>
			</span>
		</a>
<?php endforeach; ?>
<?php if ($stores): ?></div><?php endif; ?>
<?php
page_footer();
