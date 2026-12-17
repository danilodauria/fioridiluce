<?php
/**
 * Fiori di Luce — richieste di prenotazione e contatto
 * POST /api/prenotazioni  (JSON)  →  {"ok":true,"rif":"FDL-..."}
 *
 * - valida i campi e il consenso privacy
 * - blocca gli invii automatici con honeypot + limite per IP
 * - salva in /data/prenotazioni.jsonl (protetto da .htaccess)
 * - invia una notifica email a info@fioridiluce.org
 *
 * Configura qui sotto l'indirizzo che deve ricevere le richieste.
 */
declare(strict_types=1);

const DESTINATARIO = 'info@fioridiluce.org';
const MITTENTE = 'no-reply@fioridiluce.org'; // deve essere un indirizzo del dominio
const LIMITE_ORARIO = 10; // richieste massime per IP ogni 10 minuti

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

function risposta(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function pulisci($valore, int $max = 400): string
{
    $testo = is_string($valore) ? $valore : '';
    $testo = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $testo) ?? '';
    return trim(mb_substr($testo, 0, $max));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    risposta(405, ['ok' => false, 'errore' => 'Metodo non consentito']);
}

$dataDir = dirname(__DIR__) . '/data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}

$raw = file_get_contents('php://input');
if ($raw === false || strlen($raw) > 32768) {
    risposta(413, ['ok' => false, 'errore' => 'Richiesta troppo grande']);
}

$payload = json_decode($raw, true);
if (!is_array($payload)) {
    risposta(400, ['ok' => false, 'errore' => 'Richiesta non valida']);
}

// honeypot: i bot compilano il campo nascosto
if (pulisci($payload['website'] ?? '') !== '') {
    risposta(200, ['ok' => true, 'rif' => 'FDL-OK']);
}

// limite per IP (l'IP non viene salvato: solo un hash temporaneo)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'x';
$salt = date('Ymd');
$rateFile = $dataDir . '/rate-' . substr(hash('sha256', $salt . $ip), 0, 24) . '.json';
$now = time();
$rate = json_decode((string) @file_get_contents($rateFile), true);
$rate = is_array($rate) ? array_values(array_filter($rate, fn ($t) => $now - (int) $t < 600)) : [];
if (count($rate) >= LIMITE_ORARIO) {
    risposta(429, ['ok' => false, 'errore' => 'Troppe richieste. Riprova più tardi.']);
}
$rate[] = $now;
@file_put_contents($rateFile, json_encode($rate), LOCK_EX);

$tipo = in_array($payload['tipo'] ?? '', ['consulenza', 'evento', 'contatto'], true) ? $payload['tipo'] : 'contatto';
$nome = pulisci($payload['nome'] ?? '', 120);
$email = pulisci($payload['email'] ?? '', 180);
$messaggio = pulisci($payload['messaggio'] ?? '', 4000);
$evento = pulisci($payload['evento'] ?? '', 200);

$errori = [];
if (mb_strlen($nome) < 2) {
    $errori[] = 'nome';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errori[] = 'email';
}
if (mb_strlen($messaggio) < 3) {
    $errori[] = 'messaggio';
}
if (($payload['privacy'] ?? false) !== true) {
    $errori[] = 'privacy';
}
if ($tipo === 'evento' && $evento === '') {
    $errori[] = 'evento';
}

if ($errori) {
    risposta(400, ['ok' => false, 'errore' => 'Controlla i campi: ' . implode(', ', $errori), 'campi' => $errori]);
}

$rif = 'FDL-' . strtoupper(substr(base_convert((string) time(), 10, 36), -6)) . '-' . strtoupper(bin2hex(random_bytes(2)));

$record = [
    'rif' => $rif,
    'ts' => (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('c'),
    'tipo' => $tipo,
    'evento' => $evento,
    'nome' => $nome,
    'email' => $email,
    'telefono' => pulisci($payload['telefono'] ?? '', 40),
    'sede' => pulisci($payload['sede'] ?? '', 40),
    'data_preferita' => pulisci($payload['data_preferita'] ?? '', 12),
    'partecipanti' => pulisci((string) ($payload['partecipanti'] ?? ''), 3),
    'messaggio' => $messaggio,
    'marketing' => ($payload['marketing'] ?? false) === true,
    'privacy' => true,
    'pagina' => pulisci($payload['pagina'] ?? '', 200),
];

@file_put_contents($dataDir . '/prenotazioni.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);

$oggetto = 'Nuova richiesta dal sito — ' . strtoupper($tipo) . ' — ' . $nome;
$corpo = "Nuova richiesta dal sito fioridiluce.org\n\n"
    . "Riferimento: {$rif}\n"
    . "Tipo: {$tipo}\n"
    . "Evento: " . ($evento !== '' ? $evento : '—') . "\n"
    . "Nome: {$nome}\n"
    . "Email: {$email}\n"
    . "Telefono: " . ($record['telefono'] !== '' ? $record['telefono'] : '—') . "\n"
    . "Sede preferita: " . ($record['sede'] !== '' ? $record['sede'] : '—') . "\n"
    . "Data preferita: " . ($record['data_preferita'] !== '' ? $record['data_preferita'] : '—') . "\n"
    . "Partecipanti: " . ($record['partecipanti'] !== '' ? $record['partecipanti'] : '—') . "\n"
    . "Consenso marketing: " . ($record['marketing'] ? 'sì' : 'no') . "\n\n"
    . "Messaggio:\n{$messaggio}\n\n"
    . "— Messaggio generato automaticamente dal sito.\n";

$headers = "From: Fiori di Luce <" . MITTENTE . ">\r\n"
    . "Reply-To: {$nome} <{$email}>\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n";

@mail(DESTINATARIO, '=?UTF-8?B?' . base64_encode($oggetto) . '?=', $corpo, $headers);

risposta(201, ['ok' => true, 'rif' => $rif]);
