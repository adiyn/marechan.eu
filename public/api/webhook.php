<?php
header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/../../config/secrets.php';

$SECRET = $SECRETS['music']['key'];

if (($_GET['token'] ?? '') !== $SECRET) {
    http_response_code(403);

    exit('Forbidden');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
    http_response_code(400);
    exit('Invalid JSON');
}

$event     = $payload['eventName'] ?? '';
$data      = $payload['data'] ?? [];
$song      = $data['song'] ?? [];
$processed = $song['processed'] ?? [];
$parsed    = $song['parsed'] ?? [];
$meta      = $song['metadata'] ?? [];

$file = __DIR__ . '/now-playing.json';

$default = ['total_listens' => 0, 'tracks' => []];
$current = file_exists($file)
    ? (json_decode(file_get_contents($file), true) ?: $default)
    : $default;

$title  = $processed['track']  ?? $parsed['track']  ?? $payload['title']  ?? null;
$artist = $processed['artist'] ?? $parsed['artist'] ?? $payload['artist'] ?? null;
$album  = $processed['album']  ?? $parsed['album']  ?? $payload['album']  ?? '';
$cover  = $parsed['trackArt']  ?? $meta['trackArtUrl'] ?? $payload['cover'] ?? '';
$url    = $parsed['originUrl'] ?? $meta['trackUrl']    ?? $payload['url']   ?? '';

if (!$title && !$artist) {
    exit('Ignored');
}

$title  = $title  ?: 'Unknown';
$artist = $artist ?: 'Unknown';
$key    = md5(strtolower(trim($artist) . '-' . trim($title)));

if ($event === 'scrobble') {
    $current['total_listens'] = ($current['total_listens'] ?? 0) + 1;
    $current['tracks'][$key]  = ($current['tracks'][$key] ?? 0) + 1;
}

$isCachedScrobble = ($event === 'scrobble' && isset($data['currentlyPlaying']) && $data['currentlyPlaying'] === false);

if (!$isCachedScrobble) {
    $current['now_playing'] = [
        'is_playing' => ($event !== 'paused'),
        'title'      => $title,
        'artist'     => $artist,
        'album'      => $album,
        'cover'      => $cover,
        'url'        => $url,
        'play_count' => $current['tracks'][$key] ?? 1,
        'updated_at' => time(),
    ];
}

if (file_put_contents($file, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(500);
    exit('Write failed');
}

echo 'OK';
