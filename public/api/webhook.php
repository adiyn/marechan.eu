<?php
header('Content-Type: text/plain; charset=utf-8');

$secrets = require_once __DIR__ . '/../../config/secrets.php';
$isValid = false;
$type = 'unknown';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$receivedKey = $_POST['token'] ?? NULL;

if (!is_string($receivedKey)) {
    http_response_code(400);
    exit('Invalid format');
}

if (!isset($receivedKey) {
    http_response_code(403);
    exit('Missing token');
}

foreach ($secrets as $source) {
    if (isset($source['key']) && hash_equals($source['key'], $receivedKey)) {
        $isValid = true;
	$type = $source;
        break;
    }
}

$payload = json_decode($raw, true);
if (!is_array($payload)) {
    http_response_code(400);
    exit('Invalid JSON');
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
    http_response_code(400);
    exit('Invalid JSON');
}

if ($type === 'music') {
    require_once __DIR__ . '/../../src/music/music.php';
    musicHandlePayload($payload);
}

