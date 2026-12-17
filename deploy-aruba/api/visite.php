<?php
/**
 * Fiori di Luce — contatore visite anonimo
 * GET /api/visite?conta=0|1  →  {"total":N,"oggi":N}
 *
 * Non registra IP, cookie o identificativi: solo due numeri aggregati.
 * Il file dati è protetto da .htaccess nella cartella /data.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$dataDir = dirname(__DIR__) . '/data';
$file = $dataDir . '/visite.json';

if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}

$count = isset($_GET['conta']) ? $_GET['conta'] !== '0' : true;
$today = (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');

$fp = @fopen($file, 'c+');
if ($fp === false) {
    http_response_code(500);
    echo json_encode(['total' => 0, 'oggi' => 0]);
    exit;
}

flock($fp, LOCK_EX);
$raw = stream_get_contents($fp);
$data = json_decode((string) $raw, true);
if (!is_array($data)) {
    $data = ['total' => 0, 'giorni' => []];
}
if (!isset($data['giorni']) || !is_array($data['giorni'])) {
    $data['giorni'] = [];
}

if ($count) {
    $data['total'] = (int) ($data['total'] ?? 0) + 1;
    $data['giorni'][$today] = (int) ($data['giorni'][$today] ?? 0) + 1;

    // mantiene solo gli ultimi 400 giorni
    ksort($data['giorni']);
    if (count($data['giorni']) > 400) {
        $data['giorni'] = array_slice($data['giorni'], -400, null, true);
    }
}

ftruncate($fp, 0);
rewind($fp);
fwrite($fp, json_encode($data));
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode([
    'total' => (int) ($data['total'] ?? 0),
    'oggi' => (int) ($data['giorni'][$today] ?? 0),
]);
