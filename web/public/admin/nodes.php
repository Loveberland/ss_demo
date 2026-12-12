<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$floors = db_all("SELECT * FROM floors ORDER BY level");
$msg = '';

if (isset($_GET['del_node'])) { db_run("DELETE FROM edges WHERE a_node=? OR b_node=?", [(int)$_GET['del_node'],(int)$_GET['del_node']]); db_run("DELETE FROM nodes WHERE id=?", [(int)$_GET['del_node']]); header('Location:/admin/nodes.php'); exit; }
if (isset($_GET['del_edge'])) { db_run("DELETE FROM edges WHERE id=?", [(int)$_GET['del_edge']]); header('Location:/admin/nodes.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (($_POST['kind_of'] ?? '') === 'node') {
		db_run("INSERT INTO nodes (floor_id, label, kind, x, y) VALUES (?,?,?,?,?)",
			[(int)$_POST['floor_id'], $_POST['label'], $_POST['kind'], (int)$_POST['x'], (int)$_POST['y']]);
		$msg = 'Node added.';
	} elseif (($_POST['kind_of'] ?? '') === 'edge') {
		db_run("INSERT INTO edges (a_node, b_node, weight) VALUES (?,?,?)",
			[(int)$_POST['a_node'], (int)$_POST['b_node'], (int)$_POST['weight']]);
		$msg = 'Path added.';
	}
}

$nodes = db_all("SELECT n.*, f.code fc FROM nodes n JOIN floors f ON f.id=n.floor_id ORDER BY f.level, n.label");
$edges = db_all("SELECT e.*, a.label al, b.label bl FROM edges e JOIN nodes a ON a.id=e.a_node JOIN nodes b ON b.id=e.b_node ORDER BY e.id");

page_header('Admin · Map');
?>
<h1>Map, Nodes &amp; Paths</h1>
<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
	<h2>Add node</h2>
	<form method="post" style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px;align-items:end">
		<input type="hidden" name="kind_of" value="node">
		<div><label>Floor</label><select name="floor_id"><?php foreach ($floors as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['name']) ?></option><?php endforeach; ?></select></div>
		<div><label>Label</label><input type="text" name="label" required></div>
		<div><label>Kind</label><select name="kind"><?php foreach (['walk','entrance','elevator','stairs','escalator'] as $k): ?><option><?= $k ?></option><?php endforeach; ?></select></div>
		<div><label>X</label><input type="number" name="x" value="500"></div>
		<div><label>Y</label><input type="number" name="y" value="320"></div>
		<div style="grid-column:1/-1"><button class="btn" type="submit">Add node</button></div>
	</form>
</div>

<div class="panel">
	<h2>Add path (edge)</h2>
	<form method="post" style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;align-items:end">
		<input type="hidden" name="kind_of" value="edge">
		<div><label>From</label><select name="a_node"><?php foreach ($nodes as $n): ?><option value="<?= $n['id'] ?>">[<?= e($n['fc']) ?>] <?= e($n['label']) ?></option><?php endforeach; ?></select></div>
		<div><label>To</label><select name="b_node"><?php foreach ($nodes as $n): ?><option value="<?= $n['id'] ?>">[<?= e($n['fc']) ?>] <?= e($n['label']) ?></option><?php endforeach; ?></select></div>
		<div><label>Weight (m)</label><input type="number" name="weight" value="15"></div>
		<div style="grid-column:1/-1"><button class="btn" type="submit">Add path</button></div>
	</form>
</div>

<div class="panel">
	<h2>Nodes</h2>
	<table class="grid">
		<tr><th>Floor</th><th>Label</th><th>Kind</th><th>X,Y</th><th></th></tr>
		<?php foreach ($nodes as $n): ?>
			<tr><td><?= e($n['fc']) ?></td><td><?= e($n['label']) ?></td><td><?= e($n['kind']) ?></td><td><?= (int)$n['x'] ?>,<?= (int)$n['y'] ?></td>
			<td><a href="/admin/nodes.php?del_node=<?= (int)$n['id'] ?>" onclick="return confirm('Delete node and its paths?')">Delete</a></td></tr>
		<?php endforeach; ?>
	</table>
</div>

<div class="panel">
	<h2>Paths</h2>
	<table class="grid">
		<tr><th>From</th><th>To</th><th>Weight</th><th></th></tr>
		<?php foreach ($edges as $ed): ?>
			<tr><td><?= e($ed['al']) ?></td><td><?= e($ed['bl']) ?></td><td><?= (int)$ed['weight'] ?> m</td>
			<td><a href="/admin/nodes.php?del_edge=<?= (int)$ed['id'] ?>">Delete</a></td></tr>
		<?php endforeach; ?>
	</table>
</div>
<?php
page_footer();
