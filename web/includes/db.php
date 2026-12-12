<?php
require_once __DIR__ . '/config.php';

// Single shared PDO handle.
function pdo() {
	static $pdo = null;
	if ($pdo === null) {
		$dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);
		$pdo = new PDO($dsn, DB_USER, DB_PASS, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		]);
	}
	return $pdo;
}

// Run a query and return all rows. On error the offending SQL is shown to help
// during development.
function db_all($sql) {
	try {
		return pdo()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $ex) {
		echo '<pre class="dberr">SQL error: ' . $ex->getMessage() . "\nQuery: " . $sql . '</pre>';
		return [];
	}
}

function db_one($sql) {
	$rows = db_all($sql);
	return $rows ? $rows[0] : null;
}

// Parameterised helpers for the parts that take structured input.
function db_run($sql, $params = []) {
	$st = pdo()->prepare($sql);
	$st->execute($params);
	return $st;
}
