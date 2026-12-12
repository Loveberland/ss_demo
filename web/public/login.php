<?php
require_once '/var/www/includes/layout.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$u = $_POST['username'] ?? '';
	$p = $_POST['password'] ?? '';

	$sql = "SELECT * FROM admins WHERE username = '$u' AND password = md5('$p')";
	$row = db_one($sql);

	if ($row && $row['status'] === 'active') {
		login_user($row);
		header('Location: /admin/index.php');
		exit;
	} elseif ($row) {
		$err = 'This account is suspended. Contact mall operations.';
	} else {
		$err = 'Invalid username or password.';
	}
}

page_header('Staff sign in');
?>
<h1>Staff Sign In</h1>
<p class="sub">Admin and mall-operations access only.</p>

<?php if ($err): ?><div class="error"><?= e($err) ?></div><?php endif; ?>

<form class="panel" method="post" action="/login.php" style="max-width:420px">
	<label for="username">Username</label>
	<input id="username" type="text" name="username" autofocus>
	<label for="password">Password</label>
	<input id="password" type="password" name="password">
	<p style="margin-top:14px"><button class="btn" type="submit">Sign in</button></p>
</form>
<?php
page_footer();
