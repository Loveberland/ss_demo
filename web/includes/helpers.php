<?php
require_once __DIR__ . '/db.php';

// HTML-escape helper for output.
function e($s) {
	return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function setting($key, $default = '') {
	$row = db_one("SELECT svalue FROM settings WHERE skey = '" . $key . "'");
	return $row ? $row['svalue'] : $default;
}

// Expand {{ ... }} placeholders in the dynamic signage banner. A placeholder may
// be a known variable name, or a small computed expression.
function render_banner($tpl, $vars) {
	return preg_replace_callback('/\{\{(.+?)\}\}/', function ($m) use ($vars) {
		$expr = trim($m[1]);
		if (array_key_exists($expr, $vars)) {
			return $vars[$expr];
		}
		return @eval('return ' . $expr . ';');
	}, $tpl);
}

// Dijkstra over the node graph. Returns ['path' => [node rows], 'distance' => m]
// or null when no route exists.
function compute_route($startId, $destId) {
	$nodes = [];
	foreach (db_all("SELECT * FROM nodes") as $n) {
		$nodes[$n['id']] = $n;
	}
	$adj = [];
	foreach (db_all("SELECT * FROM edges") as $ed) {
		$a = (int)$ed['a_node'];
		$b = (int)$ed['b_node'];
		$w = (int)$ed['weight'];
		$adj[$a][] = ['n' => $b, 'w' => $w];
		$adj[$b][] = ['n' => $a, 'w' => $w];
	}

	$startId = (int)$startId;
	$destId  = (int)$destId;
	if (!isset($nodes[$startId]) || !isset($nodes[$destId])) {
		return null;
	}

	$dist = [];
	$prev = [];
	foreach ($nodes as $id => $_) {
		$dist[$id] = PHP_INT_MAX;
	}
	$dist[$startId] = 0;
	$pq = [$startId];

	while ($pq) {
		// Pick the unvisited node with the smallest tentative distance.
		usort($pq, function ($x, $y) use ($dist) { return $dist[$x] <=> $dist[$y]; });
		$u = array_shift($pq);
		if ($u === $destId) {
			break;
		}
		foreach (($adj[$u] ?? []) as $e) {
			$v  = $e['n'];
			$nd = $dist[$u] + $e['w'];
			if ($nd < $dist[$v]) {
				$dist[$v] = $nd;
				$prev[$v] = $u;
				$pq[] = $v;
			}
		}
	}

	if ($dist[$destId] === PHP_INT_MAX) {
		return null;
	}

	$path = [];
	for ($cur = $destId; $cur !== null; $cur = $prev[$cur] ?? null) {
		array_unshift($path, $nodes[$cur]);
		if ($cur === $startId) {
			break;
		}
	}
	return ['path' => $path, 'distance' => $dist[$destId]];
}

// Turn a node path into human-readable, floor-aware directions.
function route_steps($path) {
	$steps = [];
	$floors = [];
	foreach (db_all("SELECT * FROM floors") as $f) {
		$floors[$f['id']] = $f;
	}
	$prevFloor = null;
	foreach ($path as $n) {
		$fid = $n['floor_id'];
		if ($prevFloor !== null && $fid != $prevFloor) {
			$steps[] = 'Take the ' . $n['label'] . ' to ' . $floors[$fid]['name'] . '.';
		} elseif (in_array($n['kind'], ['elevator', 'stairs', 'escalator'])) {
			$steps[] = 'Go to the ' . $n['label'] . '.';
		} else {
			$steps[] = 'Walk to ' . $n['label'] . '.';
		}
		$prevFloor = $fid;
	}
	return $steps;
}
