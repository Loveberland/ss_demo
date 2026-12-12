<?php
require_once '/var/www/includes/layout.php';
$u = require_login();

$msg = '';

if (isset($_GET['del'])) {
	db_run("DELETE FROM admins WHERE id = ?", [(int)$_GET['del']]);
	header('Location: /admin/accounts.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!empty($_POST['id'])) {
		// Update an existing account.
		if (!empty($_POST['password'])) {
			db_run("UPDATE admins SET full_name=?, role=?, status=?, password=md5(?) WHERE id=?",
				[$_POST['full_name'], $_POST['role'], $_POST['status'], $_POST['password'], (int)$_POST['id']]);
		} else {
			db_run("UPDATE admins SET full_name=?, role=?, status=? WHERE id=?",
				[$_POST['full_name'], $_POST['role'], $_POST['status'], (int)$_POST['id']]);
		}
		$msg = 'Account updated.';
	} else {
		db_run("INSERT INTO admins (username, password, full_name, role, status) VALUES (?, md5(?), ?, ?, ?)",
			[$_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'], $_POST['status']]);
		$msg = 'Account created.';
	}
}

$edit = isset($_GET['edit']) ? db_one("SELECT * FROM admins WHERE id = " . (int)$_GET['edit']) : null;
$admins = db_all("SELECT * FROM admins ORDER BY id");
$roles = ['editor', 'admin', 'superadmin'];

page_header('Admin · Accounts');
?>
<h1>Staff Accounts</h1>
<p class="sub">Create, edit, suspend and remove administrator accounts.</p>
<?php if ($msg): ?><div class="notice"><?= e($msg) ?></div><?php endif; ?>

<div class="panel">
	<h2><?= $edit ? ('Edit: ' . e($edit['username'])) : 'Create account' ?></h2>
	<form method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
		<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
		<?php if (!$edit): ?>
			<div><label>Username</label><input type="text" name="username" required></div>
		<?php endif; ?>
		<div><label>Full name</label><input type="text" name="full_name" value="<?= e($edit['full_name'] ?? '') ?>"></div>
		<div><label>Password <?= $edit ? '(leave blank to keep)' : '' ?></label><input type="text" name="password"></div>
		<div><label>Role</label><select name="role"><?php foreach ($roles as $r): ?><option <?= ($edit['role'] ?? 'editor')===$r?'selected':'' ?>><?= $r ?></option><?php endforeach; ?></select></div>
		<div><label>Status</label><select name="status"><?php foreach (['active','suspended'] as $s): ?><option <?= ($edit['status'] ?? 'active')===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
		<div style="grid-column:1/-1"><button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Create' ?></button>
		<?php if ($edit): ?> <a class="btn ghost" href="/admin/accounts.php">Cancel</a><?php endif; ?></div>
	</form>
</div>

<div class="panel">
	<h2>All accounts</h2>
	<table class="grid">
		<tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th><th>Status</th><th></th></tr>
		<?php foreach ($admins as $a): ?>
			<tr>
				<td><?= (int)$a['id'] ?></td>
				<td><?= e($a['username']) ?></td>
				<td><?= e($a['full_name']) ?></td>
				<td><?= e($a['role']) ?></td>
				<td><?= e($a['status']) ?></td>
				<td><a href="/admin/accounts.php?edit=<?= (int)$a['id'] ?>">Edit</a> · <a href="/admin/accounts.php?del=<?= (int)$a['id'] ?>">Delete</a></td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>
<?php
page_footer();
