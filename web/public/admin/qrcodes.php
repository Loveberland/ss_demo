<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$nodes = db_all("SELECT n.*, f.code fc FROM nodes n JOIN floors f ON f.id=n.floor_id ORDER BY f.level, n.label");
$msg = '';

if (isset($_GET['del'])) { db_run("DELETE FROM qrcodes WHERE id=?", [(int)$_GET['del']]); header('Location:/admin/qrcodes.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!empty($_POST['id'])) {
		db_run("UPDATE qrcodes SET code=?, node_id=?, label=? WHERE id=?",
			[$_POST['code'], (int)$_POST['node_id'], $_POST['label'], (int)$_POST['id']]);
		$msg = 'QR code updated.';
	} else {
		db_run("INSERT INTO qrcodes (code, node_id, label) VALUES (?,?,?)",
			[$_POST['code'], (int)$_POST['node_id'], $_POST['label']]);
		$msg = 'QR code added.';
	}
}

$edit = isset($_GET['edit']) ? db_one("SELECT * FROM qrcodes WHERE id=" . (int)$_GET['edit']) : null;
$qrs  = db_all("SELECT q.*, n.label nl FROM qrcodes q JOIN nodes n ON n.id=q.node_id ORDER BY q.code");

page_header('Admin · QR Codes');
?>
<h1>QR Codes</h1>
<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
	<h2><?= $edit ? 'Edit QR code' : 'Add QR code' ?></h2>
	<form method="post" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;align-items:end">
		<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
		<div><label>Code</label><input type="text" name="code" value="<?= e($edit['code'] ?? '') ?>" required></div>
		<div><label>Node</label><select name="node_id"><?php foreach ($nodes as $n): ?><option value="<?= $n['id'] ?>" <?= ($edit['node_id']??0)==$n['id']?'selected':'' ?>>[<?= e($n['fc']) ?>] <?= e($n['label']) ?></option><?php endforeach; ?></select></div>
		<div><label>Label</label><input type="text" name="label" value="<?= e($edit['label'] ?? '') ?>"></div>
		<div><button class="btn" type="submit"><?= $edit ? 'Save' : 'Add' ?></button></div>
	</form>
</div>

<div class="panel">
	<h2>All QR codes</h2>
	<table class="grid">
		<tr><th>Code</th><th>Node</th><th>Label</th><th></th></tr>
		<?php foreach ($qrs as $q): ?>
			<tr><td><?= e($q['code']) ?></td><td><?= e($q['nl']) ?></td><td><?= e($q['label']) ?></td>
			<td><a href="/admin/qrcodes.php?edit=<?= (int)$q['id'] ?>">Edit</a> · <a href="/admin/qrcodes.php?del=<?= (int)$q['id'] ?>">Delete</a></td></tr>
		<?php endforeach; ?>
	</table>
</div>
<?php
page_footer();
