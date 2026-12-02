<?php
/** Same provider contract used by the Studio page and extension offscreen pipeline. */
if ($action === 'relay') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'POST required']);
        exit;
    }
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 40 * 1024 * 1024) {
        http_response_code(413);
        echo json_encode(['error' => 'Video payload exceeds 40 MB']);
        exit;
    }
    $raw = file_get_contents('php://input', false, null, 0, 40 * 1024 * 1024 + 1);
    if (strlen($raw) > 40 * 1024 * 1024) {
        http_response_code(413);
        echo json_encode(['error' => 'Video payload exceeds 40 MB']);
        exit;
    }
    $body = json_decode($raw, true);
    $kind = $body['kind'] ?? 'gen';
    $model = $body['model'] ?? ($kind === 'tts' ? 'gemini-3.8-flash-tts' : 'gemini-3.5-flash-lite');
    $payload = $body['payload'] ?? null;
    if (!is_array($body) || !in_array($kind, ['gen', 'tts'], true)
        || !is_string($model) || !preg_match('/^gemini-[A-Za-z0-9._-]{1,70}$/D', $model)
        || !is_array($payload) || empty($payload['contents']) || !is_array($payload['contents'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid Gemini request']);
        exit;
    }
    if (!$apiKey) {
        http_response_code(503);
        echo json_encode(['error' => 'Configure GEMINI_API_KEY on the server or enter your API key in Studio settings']);
        exit;
    }
    if (!function_exists('curl_init')) {
        http_response_code(503);
        echo json_encode(['error' => 'PHP cURL extension is required']);
        exit;
    }
    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . $apiKey],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 200,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $response = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($response === false || !$status) {
        http_response_code(502);
        echo json_encode(['error' => 'Cannot reach the AI provider. Try again.']);
        exit;
    }
    http_response_code($status);
    echo $response;
    exit;
}
