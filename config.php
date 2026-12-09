<?php
if (file_exists(__DIR__ . '/secret.local.php')) {
    require_once __DIR__ . '/secret.local.php';
}

$apiKey = getenv('RAWG_API_KEY') ?: '';

define('RAWG_API_KEY', $apiKey);
define('RAWG_BASE_URL', 'https://api.rawg.io/api');