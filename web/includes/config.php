<?php
// Application configuration. Values come from the environment in Docker,
// with sensible local fallbacks.
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_PORT', getenv('DB_PORT') ?: '5432');
define('DB_USER', getenv('DB_USER') ?: 'mallapp');
define('DB_PASS', getenv('DB_PASS') ?: 'mallapp_pw');
define('DB_NAME', getenv('DB_NAME') ?: 'malldb');

// Tag attached to the "keep me signed in" cookie.
define('APP_SECRET', 'r0b1ns0n-l4tkr4b4ng-2024');

// Base URL of the internal map-tile service (see the use-case "Map Server").
define('MAP_TILE_BASE', getenv('MAP_TILE_BASE') ?: 'http://tiles.internal/robinson');

date_default_timezone_set('Asia/Bangkok');
