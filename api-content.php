<?php
/**
 * TSU CDES - Lightweight Content & Media Persistence Endpoint
 * Saves and serves site content (including compressed WebP images) to data/site-content.json
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$dataDir = __DIR__ . '/data';
$dataFile = $dataDir . '/site-content.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($dataFile)) {
        $raw = file_get_contents($dataFile);
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            echo json_encode(['ok' => true, 'exists' => true, 'content' => $decoded]);
            exit;
        }
    }
    echo json_encode(['ok' => true, 'exists' => false, 'content' => null]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $payload = json_decode($raw, true);

    if (!is_array($payload) || !isset($payload['content']) || !is_array($payload['content'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload']);
        exit;
    }

    if (!is_dir($dataDir)) {
        if (!@mkdir($dataDir, 0755, true)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to create data directory']);
            exit;
        }
    }

    $encoded = json_encode($payload['content'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($encoded === false || @file_put_contents($dataFile, $encoded, LOCK_EX) === false) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save site content']);
        exit;
    }

    echo json_encode(['ok' => true, 'saved' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
