<?php
require_once '/var/www/includes/db.php';

// Accept a visitor review for a store.
$storeId = (int)($_POST['store_id'] ?? 0);
$author  = trim($_POST['author'] ?? '');
$rating  = (int)($_POST['rating'] ?? 5);
$body    = trim($_POST['body'] ?? '');

if ($storeId && $author !== '' && $body !== '') {
	db_run(
		"INSERT INTO reviews (store_id, author, rating, body) VALUES (?, ?, ?, ?)",
		[$storeId, $author, $rating, $body]
	);
}

header('Location: /store.php?id=' . $storeId);
