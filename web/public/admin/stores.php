<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$cats   = db_all("SELECT * FROM categories ORDER BY name");
$floors = db_all("SELECT * FROM floors ORDER BY level");
$zones  = db_all("SELECT * FROM zones ORDER BY name");
$nodes  = db_all("SELECT n.*, f.code fc FROM nodes n JOIN floors f ON f.id=n.floor_id ORDER BY f.level, n.label");
$msg = '';

// Delete.
if (isset($_GET['del'])) {
	db_run("DELETE FROM stores WHERE id = ?", [(int)$_GET['del']]);
	header('Location: /admin/stores.php');
	exit;
}

// Create / update.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$logo = $_POST['logo_path'] ?? null;

	// Store logo upload.
	if (!empty($_FILES['logo']['name'])) {
		$fn   = basename($_FILES['logo']['name']);
		$dest = '/var/www/html/uploads/' . $fn;
		if (move_uploaded_file($_FILES['logo']['tmp_name'], $dest)) {
			$logo = '/uploads/' . $fn;
		}
	}

	$fields = [
		$_POST['name'], (int)$_POST['category_id'], (int)$_POST['floor_id'], (int)$_POST['zone_id'],
		(int)$_POST['node_id'], $_POST['description'], $_POST['open_time'], $_POST['close_time'],
		$_POST['status'], $_POST['phone'], $_POST['website'], $logo,
	];

	if (!empty($_POST['id'])) {
		$fields[] = (int)$_POST['id'];
		db_run("UPDATE stores SET name=?, category_id=?, floor_id=?, zone_id=?, node_id=?, description=?,
		        open_time=?, close_time=?, status=?, phone=?, website=?, logo_path=? WHERE id=?", $fields);
		$msg = 'Store updated.';
	} else {
		db_run("INSERT INTO stores (name, category_id, floor_id, zone_id, node_id, description,
		        open_time, close_time, status, phone, website, logo_path)
		        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)", $fields);
		$msg = 'Store added.';
	}
}

$edit = null;
if (isset($_GET['edit'])) {
	$edit = db_one("SELECT * FROM stores WHERE id = " . (int)$_GET['edit']);
}
$stores = db_all("SELECT s.*, f.code fc FROM stores s LEFT JOIN floors f ON f.id=s.floor_id ORDER BY s.name");

page_header('Admin · Stores');
?>
<h1>Manage Stores</h1>
<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
	<h2><?= $edit ? 'Edit store' : 'Add store' ?></h2>
	<form method="post" action="/admin/stores.php" enctype="multipart/form-data">
		<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
		<input type="hidden" name="logo_path" value="<?= e($edit['logo_path'] ?? '') ?>">
		<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
			<div><label>Name</label><input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
			<div><label>Phone</label><input type="text" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
			<div><label>Category</label><select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($edit['category_id']??0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
			<div><label>Floor</label><select name="floor_id"><?php foreach ($floors as $f): ?><option value="<?= $f['id'] ?>" <?= ($edit['floor_id']??0)==$f['id']?'selected':'' ?>><?= e($f['name']) ?></option><?php endforeach; ?></select></div>
			<div><label>Zone</label><select name="zone_id"><?php foreach ($zones as $z): ?><option value="<?= $z['id'] ?>" <?= ($edit['zone_id']??0)==$z['id']?'selected':'' ?>><?= e($z['name']) ?></option><?php endforeach; ?></select></div>
			<div><label>Node</label><select name="node_id"><?php foreach ($nodes as $n): ?><option value="<?= $n['id'] ?>" <?= ($edit['node_id']??0)==$n['id']?'selected':'' ?>>[<?= e($n['fc']) ?>] <?= e($n['label']) ?></option><?php endforeach; ?></select></div>
			<div><label>Open</label><input type="text" name="open_time" value="<?= e($edit['open_time'] ?? '10:00') ?>"></div>
			<div><label>Close</label><input type="text" name="close_time" value="<?= e($edit['close_time'] ?? '22:00') ?>"></div>
			<div><label>Status</label><select name="status"><?php foreach (['open','closed','renovating'] as $s): ?><option <?= ($edit['status']??'open')===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
			<div><label>Website</label><input type="text" name="website" value="<?= e($edit['website'] ?? '') ?>"></div>
		</div>
		<label>Description</label>
		<textarea name="description" rows="2"><?= e($edit['description'] ?? '') ?></textarea>
		<label>Logo image</label>
		<input type="file" name="logo">
		<p style="margin-top:12px"><button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add store' ?></button>
		<?php if ($edit): ?> <a class="btn ghost" href="/admin/stores.php">Cancel</a><?php endif; ?></p>
	</form>
</div>

<div class="panel">
	<h2>All stores</h2>
	<table class="grid">
		<tr><th>Name</th><th>Floor</th><th>Status</th><th></th></tr>
		<?php foreach ($stores as $s): ?>
			<tr>
				<td><?= e($s['name']) ?></td>
				<td><?= e($s['fc']) ?></td>
				<td><?= e($s['status']) ?></td>
				<td>
					<a href="/admin/stores.php?edit=<?= (int)$s['id'] ?>">Edit</a> ·
					<a href="/admin/stores.php?del=<?= (int)$s['id'] ?>" onclick="return confirm('Delete this store?')">Delete</a>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>
<?php
page_footer();
