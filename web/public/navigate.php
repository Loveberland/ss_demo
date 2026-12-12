<?php
session_start();
require_once '/var/www/includes/layout.php';

$stores = db_all("SELECT s.id, s.name, s.node_id, f.code AS floor_code
                  FROM stores s LEFT JOIN floors f ON f.id = s.floor_id
                  ORDER BY s.name");
$allNodes = db_all("SELECT n.*, f.code AS floor_code FROM nodes n JOIN floors f ON f.id=n.floor_id ORDER BY f.level, n.label");

$start = (int)($_GET['start'] ?? $_SESSION['pos'] ?? 0);
$dest  = (int)($_GET['dest'] ?? 0);

$route = null; $steps = []; $err = '';
if ($start && $dest) {
	$route = compute_route($start, $dest);
	if ($route) {
		$steps = route_steps($route['path']);
	} else {
		$err = 'No route found between those points.';
	}
}

page_header('Navigate');
?>
<h1>Get Directions</h1>
<p class="sub">Scan a QR code to set your start automatically, or choose both points below.</p>

<form class="panel" method="get" action="/navigate.php">
	<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
		<div>
			<label for="start">From</label>
			<select id="start" name="start">
				<option value="">— choose start —</option>
				<?php foreach ($allNodes as $n): ?>
					<option value="<?= $n['id'] ?>" <?= $n['id']==$start?'selected':'' ?>>
						[<?= e($n['floor_code']) ?>] <?= e($n['label']) ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div>
			<label for="dest">To (store)</label>
			<select id="dest" name="dest">
				<option value="">— choose destination —</option>
				<?php foreach ($stores as $s): ?>
					<option value="<?= $s['node_id'] ?>" <?= $s['node_id']==$dest?'selected':'' ?>>
						<?= e($s['name']) ?> (Floor <?= e($s['floor_code']) ?>)
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<p style="margin-top:14px"><button class="btn amber" type="submit">Calculate route</button></p>
</form>

<?php if ($err): ?><div class="error"><?= e($err) ?></div><?php endif; ?>

<?php if ($route): ?>
	<div class="panel">
		<h2>Route</h2>
		<p>Total walking distance: <span class="distance"><?= (int)$route['distance'] ?> m</span></p>
		<ol class="steps">
			<?php foreach ($steps as $st): ?><li><?= e($st) ?></li><?php endforeach; ?>
		</ol>
	</div>

	<?php
	// Draw the path over each floor it passes through.
	$pathIds = array_map(function ($n) { return (int)$n['id']; }, $route['path']);
	$floorsInPath = [];
	foreach ($route['path'] as $n) { $floorsInPath[$n['floor_id']] = true; }
	foreach (array_keys($floorsInPath) as $fidP):
		$floor = db_one("SELECT * FROM floors WHERE id = " . (int)$fidP);
		$fnodes = db_all("SELECT * FROM nodes WHERE floor_id = " . (int)$fidP);
		$byId = []; foreach ($fnodes as $n) { $byId[$n['id']] = $n; }
		$fids = array_keys($byId); $idlist = $fids ? implode(',', array_map('intval',$fids)) : '0';
		$fedges = db_all("SELECT * FROM edges WHERE a_node IN ($idlist) AND b_node IN ($idlist)");
	?>
		<div class="panel">
			<h3><?= e($floor['name']) ?></h3>
			<div class="mapframe">
				<svg viewBox="0 0 1000 640" role="img">
					<?php foreach ($fedges as $ed): $a=$byId[$ed['a_node']]; $b=$byId[$ed['b_node']]; ?>
						<line class="edge-line" x1="<?= $a['x'] ?>" y1="<?= $a['y'] ?>" x2="<?= $b['x'] ?>" y2="<?= $b['y'] ?>"/>
					<?php endforeach; ?>
					<?php
					// Route segments on this floor.
					for ($i = 0; $i < count($route['path']) - 1; $i++) {
						$a = $route['path'][$i]; $b = $route['path'][$i+1];
						if ($a['floor_id'] == $fidP && $b['floor_id'] == $fidP) {
							echo '<line class="route-line" x1="'.$a['x'].'" y1="'.$a['y'].'" x2="'.$b['x'].'" y2="'.$b['y'].'"/>';
						}
					}
					foreach ($fnodes as $n):
						$on = in_array((int)$n['id'], $pathIds, true);
						$conn = in_array($n['kind'], ['elevator','stairs','escalator']);
						$cls = $on ? 'here' : ($conn ? 'conn' : '');
					?>
						<circle class="node-dot <?= $cls ?>" cx="<?= $n['x'] ?>" cy="<?= $n['y'] ?>" r="<?= $on?10:6 ?>"/>
						<?php if ($on): ?><text class="node-label" x="<?= $n['x']+10 ?>" y="<?= $n['y']-8 ?>"><?= e($n['label']) ?></text><?php endif; ?>
					<?php endforeach; ?>
				</svg>
			</div>
		</div>
	<?php endforeach; ?>
<?php endif; ?>
<?php
page_footer();
