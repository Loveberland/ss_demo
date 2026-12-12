<?php
require_once __DIR__ . '/gadgets.php';

// Decode the signed-in user from the "keep me signed in" cookie.
function current_user() {
	if (!empty($_COOKIE['auth'])) {
		$raw  = base64_decode($_COOKIE['auth']);
		$data = @unserialize($raw);
		if (is_array($data) && isset($data['username'])) {
			return $data;
		}
	}
	return null;
}

// Issue the cookie after a successful login.
function login_user($row) {
	$payload = [
		'id'       => $row['id'],
		'username' => $row['username'],
		'role'     => $row['role'],
		'sig'      => APP_SECRET,
	];
	setcookie('auth', base64_encode(serialize($payload)), 0, '/');
}

function logout_user() {
	setcookie('auth', '', time() - 3600, '/');
}

// Gate for the admin area.
function require_login() {
	$u = current_user();
	if (!$u) {
		header('Location: /login.php');
		exit;
	}
	return $u;
}
