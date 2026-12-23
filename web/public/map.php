<?php
require_once '/var/www/includes/layout.php';

$code   = $_GET['floor'] ?? 'G';
$focus  = (int)($_GET['focus'] ?? 0);
$floors = db_all("SELECT * FROM floors ORDER BY level");
$floor  = db_one("SELECT * FROM floors WHERE code = " . pdo()->quote($code));
if (!$floor) { $floor = $floors[0]; $code = $floor['code']; }

$fid   = (int)$floor['id'];
$nodes = db_all("SELECT * FROM nodes WHERE floor_id = $fid");
$byId  = [];
foreach ($nodes as $n) { $byId[$n['id']] = $n; }
$ids   = array_keys($byId);
$idlist = $ids ? implode(',', array_map('intval', $ids)) : '0';

$edges = db_all("SELECT * FROM edges WHERE a_node IN ($idlist) AND b_node IN ($idlist)");
$stores = db_all("SELECT id, name, node_id FROM stores WHERE floor_id = $fid");
$facs   = db_all("SELECT name, node_id, kind FROM facilities WHERE floor_id = $fid");
$storeByNode = [];
foreach ($stores as $s) { $storeByNode[$s['node_id']][] = $s; }
$facByNode = [];
foreach ($facs as $f) { $facByNode[$f['node_id']][] = $f; }

page_header('Map · ' . $floor['name']);
?>
<h1>Floor map</h1>
<p class="lede">Tap a floor to switch levels. Dark points are lifts, stairs and escalators.</p>

<div class="floors">
	<?php foreach ($floors as $f): ?>
		<a class="floor <?= $f['code'] === $code ? 'is-active' : '' ?>" href="/map.php?floor=<?= e($f['code']) ?>">
			<span class="mark"><?= e($f['code']) ?></span>
			<span class="name"><?= e($f['name']) ?></span>
		</a>
	<?php endforeach; ?>
</div>

<div class="map-wrap">
	<svg viewBox="0 0 1000 640" role="img" aria-label="Map of <?= e($floor['name']) ?>">
		<?php foreach ($edges as $ed):
			$a = $byId[$ed['a_node']]; $b = $byId[$ed['b_node']]; ?>
			<line class="edge-line" x1="<?= $a['x'] ?>" y1="<?= $a['y'] ?>" x2="<?= $b['x'] ?>" y2="<?= $b['y'] ?>"/>
		<?php endforeach; ?>

		<?php foreach ($nodes as $n):
			$conn = in_array($n['kind'], ['elevator','stairs','escalator']);
			$here = ($focus && $n['id'] == $focus);
			$cls = $here ? 'here' : ($conn ? 'conn' : '');
			$labels = [];
			foreach (($storeByNode[$n['id']] ?? []) as $s) { $labels[] = $s['name']; }
			foreach (($facByNode[$n['id']] ?? []) as $f) { $labels[] = $f['name']; }
			$named = $labels || $here || $conn;
			if (!$labels) { $labels[] = $n['label']; }
		?>
			<circle class="node-dot <?= $cls ?>" cx="<?= $n['x'] ?>" cy="<?= $n['y'] ?>" r="<?= $here ? 12 : ($conn ? 9 : 6) ?>"/>
			<text class="node-label <?= $named ? 'named' : '' ?>" x="<?= $n['x'] + 12 ?>" y="<?= $n['y'] - 10 ?>"><?= e(implode(' / ', $labels)) ?></text>
		<?php endforeach; ?>
	</svg>
</div>

<?php
// Floor legend panel.
$view = $_GET['view'] ?? ('floors/' . $floor['code'] . '.php');
include '/var/www/includes/' . $view;

page_footer();
