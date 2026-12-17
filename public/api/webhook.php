<?php
header('Content-Type: text/plain; charset=utf-8');

$secrets = require_once __DIR__ . '/../../config/secrets.php';
$isValid = false;
$type = 'unknown';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$receivedKey = $_GET['token'] ?? NULL;

if (!is_string($receivedKey)) {
    http_response_code(400);
    exit('Invalid format');
}

foreach ($secrets as $name => $source) {
    if (isset($source['key']) && hash_equals($source['key'], $receivedKey)) {
        $isValid = true;
	$type = $name;
        break;
    }
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
    http_response_code(400);
    exit('Invalid JSON');
}

if ($type === 'music') {
    require_once __DIR__ . '/../../src/activity/music.php';
    musicHandlePayload($payload);
}

