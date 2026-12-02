<?php
/**
 * GitHub Push Webhook Handler for cPanel (No Node.js required)
 *
 * Setup on cPanel:
 * 1. Create a secret file OUTSIDE your web root:
 *      /home/tsuniver/.tsucdes-webhook-secret
 *    containing ONLY your webhook secret string (must match the Secret in GitHub).
 * 2. Ensure your repo is cloned in cPanel Git Version Control (e.g. /home/tsuniver/repositories/TSU-CDES).
 * 3. In GitHub -> Settings -> Webhooks:
 *      Payload URL: https://cdes.tsuniversity.edu.ng/git-webhook.php
 *      Content type: application/json
 *      Secret: <same secret as .tsucdes-webhook-secret>
 */

header('Content-Type: application/json');

// 1. Load secret from outside web root (never store secrets in git)
$homeCandidates = array_values(array_unique(array_filter([
    getenv('HOME') ?: null,
    dirname(__DIR__),
    dirname(__DIR__, 2),
    '/home/tsuniver',
])));

$secret = getenv('GITHUB_WEBHOOK_SECRET') ?: '';
$checkedSecretFiles = [];
if ($secret === '') {
    foreach ($homeCandidates as $dir) {
        $candidate = $dir . '/.tsucdes-webhook-secret';
        $checkedSecretFiles[] = $candidate;
        if (file_exists($candidate)) {
            $secret = trim(file_get_contents($candidate));
            if ($secret !== '') break;
        }
    }
}

if ($secret === '') {
    http_response_code(500);
    echo json_encode(['error' => 'Webhook secret not configured on server.', 'checked' => $checkedSecretFiles]);
    exit;
}

// 2. Verify GitHub HMAC-SHA256 signature
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

if (!$signature || !hash_equals($expected, $signature)) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

$event = $_SERVER['HTTP_X_GITHUB_EVENT'] ?? '';
if ($event === 'ping') {
    echo json_encode(['ok' => true, 'message' => 'Pong! Webhook is active.']);
    exit;
}

if ($event !== 'push') {
    echo json_encode(['ok' => true, 'ignored_event' => $event]);
    exit;
}

$data = json_decode($payload, true);
if (($data['ref'] ?? '') !== 'refs/heads/main') {
    echo json_encode(['ok' => true, 'ignored_ref' => $data['ref'] ?? null]);
    exit;
}

// 3. Locate the cloned cPanel repository
$candidates = [];
foreach ($homeCandidates as $dir) {
    $candidates[] = $dir . '/repositories/TSU-CDES';
    $candidates[] = $dir . '/repositories/tsu-cdes';
    $candidates[] = $dir . '/TSU-CDES';
}
$candidates = array_values(array_unique($candidates));

$repoDir = null;
foreach ($candidates as $dir) {
    if (is_dir($dir . '/.git')) {
        $repoDir = $dir;
        break;
    }
}

if (!$repoDir) {
    http_response_code(500);
    echo json_encode(['error' => 'Git repository not found on cPanel.', 'checked' => $candidates]);
    exit;
}

if (!function_exists('exec')) {
    http_response_code(500);
    echo json_encode(['error' => 'PHP exec() is disabled on this server. Use GitHub Actions FTP deploy instead.']);
    exit;
}

// 4. Pull latest commits from GitHub
$output = [];
$returnCode = 0;
exec('git -C ' . escapeshellarg($repoDir) . ' fetch origin main 2>&1 && git -C ' . escapeshellarg($repoDir) . ' reset --hard origin/main 2>&1', $output, $returnCode);

if ($returnCode !== 0) {
    http_response_code(500);
    echo json_encode(['error' => 'git pull failed', 'code' => $returnCode, 'output' => $output]);
    exit;
}

// 5. Sync built static files to web root (__DIR__)
function rrmdir(string $dir): void {
    if (!is_dir($dir)) return;
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getRealPath()) : unlink($item->getRealPath());
    }
    rmdir($dir);
}

function rcopy(string $src, string $dst): void {
    if (!file_exists($src)) return;
    if (is_dir($src)) {
        if (!is_dir($dst)) mkdir($dst, 0755, true);
        foreach (scandir($src) as $file) {
            if ($file === '.' || $file === '..') continue;
            rcopy("$src/$file", "$dst/$file");
        }
    } else {
        copy($src, $dst);
        chmod($dst, 0644);
    }
}

$webRoot = __DIR__;
foreach (['_next', 'admin', 'events', '404'] as $dir) {
    rrmdir("$webRoot/$dir");
    rcopy("$repoDir/$dir", "$webRoot/$dir");
}

foreach (['index.html', '404.html', 'index.txt', 'git-webhook.php'] as $file) {
    if (file_exists("$repoDir/$file")) {
        copy("$repoDir/$file", "$webRoot/$file");
        chmod("$webRoot/$file", 0644);
    }
}

echo json_encode([
    'ok' => true,
    'message' => 'Deployed main branch to ' . $webRoot,
    'git_output' => $output,
]);
