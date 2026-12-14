<?php
declare(sctrict_types=1);
function musicHandlePayload(array : $payload): void {
$event     = $payload['eventName'] ?? '';
$data      = $payload['data'] ?? [];
$song      = $data['song'] ?? [];
$processed = $song['processed'] ?? [];
$parsed    = $song['parsed'] ?? [];
$meta      = $song['metadata'] ?? [];

$file = __DIR__ . '/../../public/now-playing.json';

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
}
