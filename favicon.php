<?php
require_once __DIR__ . '/includes/bootstrap.php';

$content = load_site_content();
$logo = trim((string)($content['logoImage'] ?? ''));

if ($logo !== '' && strpos($logo, 'http') !== 0 && strpos($logo, 'data:') !== 0) {
    $localPath = ROOT_DIR . '/' . ltrim($logo, './');
    if (file_exists($localPath)) {
        header('Content-Type: image/webp');
        header('Cache-Control: public, max-age=3600');
        readfile($localPath);
        exit;
    }
}

// Fallback crisp SVG CDES badge when external URL or default is active
header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="16" fill="#0b2545"/><text x="32" y="40" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#ffffff" text-anchor="middle">CDES</text></svg>';
