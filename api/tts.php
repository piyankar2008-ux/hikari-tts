<?php
require __DIR__ . '/../vendor/autoload.php';

use Afaya\EdgeTTS\Service\EdgeTTS;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$text  = $_GET['text']  ?? 'Hello! Hikari is online.';
$voice = $_GET['voice'] ?? 'en-GB-MaisieNeural';
$rate  = $_GET['rate']  ?? '+0%';
$pitch = $_GET['pitch'] ?? '+0Hz';

try {
    $tts = new EdgeTTS();
    $tts->synthesize($text, $voice, [
        'rate'  => $rate,
        'pitch' => $pitch,
    ]);

    header('Content-Type: audio/mpeg');
    echo $tts->toRaw();
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
