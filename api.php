<?php
/**
 * TSU CDES - Unified PHP API Endpoint
 * Handles content persistence, WebP image uploads, auth, and AI course-job syncing.
 */

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function get_json_body(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function require_admin(): void {
    if (!is_admin_authenticated()) {
        json_response(['ok' => false, 'error' => 'Unauthorized. Please log in as admin.'], 401);
    }
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$body = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_FILES)) {
    $body = get_json_body();
    if ($action === '' && isset($body['action'])) {
        $action = (string)$body['action'];
    }
}

switch ($action) {
    case 'login':
        $username = trim((string)($body['username'] ?? $_POST['username'] ?? ''));
        $password = (string)($body['password'] ?? $_POST['password'] ?? '');
        if (verify_admin_credentials($username, $password)) {
            $_SESSION['cdes_admin_auth'] = true;
            json_response(['ok' => true]);
        }
        json_response(['ok' => false, 'error' => 'Invalid username or password'], 401);
        break;

    case 'logout':
        $_SESSION['cdes_admin_auth'] = false;
        unset($_SESSION['cdes_admin_auth']);
        json_response(['ok' => true]);
        break;

    case 'get_content':
        json_response(['ok' => true, 'content' => load_site_content()]);
        break;

    case 'save_content':
        require_admin();
        $incoming = $body['content'] ?? $body;
        if (!is_array($incoming)) {
            json_response(['ok' => false, 'error' => 'Invalid content payload'], 400);
        }
        $current = load_site_content();
        $allowedKeys = [
            'mission', 'vision', 'services', 'contactEmail', 'contactPhone',
            'contactAddress', 'bannerImage', 'vcImage', 'directorImage',
            'logoImage', 'staff', 'events'
        ];
        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $incoming)) {
                $current[$key] = $incoming[$key];
            }
        }
        if (!save_site_content($current)) {
            json_response(['ok' => false, 'error' => 'Could not write site-content.json'], 500);
        }
        json_response(['ok' => true, 'content' => $current]);
        break;

    case 'upload_image':
        require_admin();
        ensure_storage_dirs();

        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            json_response(['ok' => false, 'error' => 'No image file received'], 400);
        }

        $tmpPath = $_FILES['image']['tmp_name'];
        $origName = $_FILES['image']['name'] ?? 'image';
        $field = preg_replace('/[^a-z0-9_-]/i', '', (string)($_POST['field'] ?? 'media'));
        if ($field === '') $field = 'media';

        $imgInfo = @getimagesize($tmpPath);
        $mime = $imgInfo['mime'] ?? ($_FILES['image']['type'] ?? '');
        if (!$imgInfo && strpos((string)$mime, 'image/webp') !== 0) {
            // Check RIFF....WEBP magic bytes if older PHP getimagesize doesn't recognize WebP
            $hdr = @file_get_contents($tmpPath, false, null, 0, 12);
            if (!$hdr || substr($hdr, 0, 4) !== 'RIFF' || substr($hdr, 8, 4) !== 'WEBP') {
                json_response(['ok' => false, 'error' => 'Invalid image file'], 400);
            }
            $mime = 'image/webp';
        }

        $filename = $field . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.webp';
        $destPath = UPLOADS_DIR . '/' . $filename;

        // If client sent non-WebP and GD WebP is available, convert & compress server-side too
        if ($mime !== 'image/webp' && function_exists('imagewebp')) {
            $srcImg = null;
            if ($mime === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
                $srcImg = @imagecreatefromjpeg($tmpPath);
            } elseif ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
                $srcImg = @imagecreatefrompng($tmpPath);
                if ($srcImg) {
                    imagepalettetotruecolor($srcImg);
                    imagealphablending($srcImg, true);
                    imagesavealpha($srcImg, true);
                }
            } elseif ($mime === 'image/gif' && function_exists('imagecreatefromgif')) {
                $srcImg = @imagecreatefromgif($tmpPath);
            }

            if ($srcImg) {
                $ok = @imagewebp($srcImg, $destPath, 80);
                imagedestroy($srcImg);
                if (!$ok) {
                    json_response(['ok' => false, 'error' => 'Failed to encode WebP on server'], 500);
                }
            } else {
                if (!@move_uploaded_file($tmpPath, $destPath)) {
                    json_response(['ok' => false, 'error' => 'Failed to store uploaded image'], 500);
                }
            }
        } else {
            if (!@move_uploaded_file($tmpPath, $destPath)) {
                json_response(['ok' => false, 'error' => 'Failed to store uploaded WebP image'], 500);
            }
        }

        @chmod($destPath, 0644);
        $relativeUrl = 'uploads/' . $filename;
        $savedBytes = @filesize($destPath) ?: 0;

        // Auto-save main content image slot if specified
        $contentSlots = ['logoImage', 'bannerImage', 'vcImage', 'directorImage'];
        if (in_array($field, $contentSlots, true)) {
            $current = load_site_content();
            $current[$field] = $relativeUrl;
            save_site_content($current);
        }

        json_response([
            'ok' => true,
            'url' => $relativeUrl,
            'filename' => $filename,
            'size_bytes' => $savedBytes,
        ]);
        break;

    case 'add_staff':
        require_admin();
        $name = trim((string)($body['name'] ?? ''));
        $title = trim((string)($body['title'] ?? ''));
        $image = trim((string)($body['image'] ?? ''));
        if ($name === '' || $title === '' || $image === '') {
            json_response(['ok' => false, 'error' => 'All staff fields are required'], 400);
        }
        $current = load_site_content();
        $staffItem = [
            'id' => (string)(time() . rand(100, 999)),
            'name' => $name,
            'title' => $title,
            'image' => $image,
        ];
        $current['staff'][] = $staffItem;
        save_site_content($current);
        json_response(['ok' => true, 'staff' => $staffItem, 'all_staff' => $current['staff']]);
        break;

    case 'delete_staff':
        require_admin();
        $id = (string)($body['id'] ?? '');
        $current = load_site_content();
        $current['staff'] = array_values(array_filter($current['staff'], fn($s) => (string)($s['id'] ?? '') !== $id));
        save_site_content($current);
        json_response(['ok' => true, 'all_staff' => $current['staff']]);
        break;

    case 'add_event':
        require_admin();
        $title = trim((string)($body['title'] ?? ''));
        $date = trim((string)($body['date'] ?? ''));
        $description = trim((string)($body['description'] ?? ''));
        $image = trim((string)($body['image'] ?? ''));
        if ($title === '' || $date === '' || $description === '') {
            json_response(['ok' => false, 'error' => 'Title, date, and description are required'], 400);
        }
        $current = load_site_content();
        $eventItem = [
            'id' => (string)(time() . rand(100, 999)),
            'title' => $title,
            'date' => $date,
            'description' => $description,
            'image' => $image,
        ];
        $current['events'][] = $eventItem;
        save_site_content($current);
        json_response(['ok' => true, 'event' => $eventItem, 'all_events' => $current['events']]);
        break;

    case 'delete_event':
        require_admin();
        $id = (string)($body['id'] ?? '');
        $current = load_site_content();
        $current['events'] = array_values(array_filter($current['events'], fn($e) => (string)($e['id'] ?? '') !== $id));
        save_site_content($current);
        json_response(['ok' => true, 'all_events' => $current['events']]);
        break;

    case 'change_password':
        require_admin();
        $newPass = (string)($body['password'] ?? '');
        if (strlen($newPass) < 8) {
            json_response(['ok' => false, 'error' => 'Password must be at least 8 characters long'], 400);
        }
        if (!save_admin_password($newPass)) {
            json_response(['ok' => false, 'error' => 'Failed to save password'], 500);
        }
        json_response(['ok' => true, 'message' => 'Password updated successfully']);
        break;

    case 'get_course_jobs':
        $course = trim((string)($_GET['course'] ?? ''));
        $all = load_course_jobs();
        if ($course !== '') {
            if (isset($all[$course])) {
                json_response(['ok' => true, 'found' => true, 'entry' => $all[$course]]);
            }
            json_response(['ok' => true, 'found' => false, 'entry' => null]);
        }
        json_response(['ok' => true, 'courses' => $all]);
        break;

    case 'save_course_jobs':
        $course = trim((string)($body['course'] ?? ''));
        $jobs = $body['jobs'] ?? [];
        $provider = trim((string)($body['provider'] ?? 'ai'));
        if ($course === '' || !is_array($jobs) || count($jobs) === 0) {
            json_response(['ok' => false, 'error' => 'Invalid course or jobs payload'], 400);
        }
        // Sanitize job entries
        $cleanJobs = [];
        foreach (array_slice($jobs, 0, 8) as $j) {
            if (!is_array($j) || empty($j['title'])) continue;
            $cleanJobs[] = [
                'title' => (string)$j['title'],
                'type' => ((string)($j['type'] ?? '') === 'Government') ? 'Government' : 'Self-Employed/Skilled',
                'salaryRange' => (string)($j['salaryRange'] ?? '₦100,000 - ₦250,000'),
                'description' => (string)($j['description'] ?? ''),
            ];
        }
        if (empty($cleanJobs)) {
            json_response(['ok' => false, 'error' => 'No valid jobs found'], 400);
        }
        save_course_jobs($course, $cleanJobs, $provider);
        json_response(['ok' => true, 'saved' => true]);
        break;

    case 'clear_course_jobs':
        require_admin();
        $course = trim((string)($body['course'] ?? ''));
        if ($course === '') {
            ensure_storage_dirs();
            @file_put_contents(COURSE_JOBS_FILE, '{}', LOCK_EX);
        } else {
            $all = load_course_jobs();
            unset($all[$course]);
            @file_put_contents(COURSE_JOBS_FILE, json_encode($all, JSON_PRETTY_PRINT), LOCK_EX);
        }
        json_response(['ok' => true]);
        break;

    default:
        json_response(['ok' => false, 'error' => "Unknown action: {$action}"], 400);
        break;
}
