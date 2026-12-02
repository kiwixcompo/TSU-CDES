<?php
/**
 * TSU CDES - Universal Deployment & Sync Agent
 * Safe, multi-action, self-contained remote handler (No Node.js required).
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Authorization, Content-Type, Accept, User-Agent, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

@ini_set('display_errors', 0);
@ini_set('memory_limit', '512M');
if (function_exists('set_time_limit')) @set_time_limit(300);

header('Content-Type: application/json; charset=utf-8');

try {
    $API_SECRET_KEY = 'TSU_CDES_Sync_Secret_2026';

    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$authHeader && function_exists('getallheaders')) {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    }

    $token = '';
    if (strpos($authHeader, 'Bearer ') === 0) {
        $token = trim(substr($authHeader, 7));
    } elseif (!empty($_POST['auth_token'])) {
        $token = trim($_POST['auth_token']);
    } elseif (!empty($_GET['auth_token'])) {
        $token = trim($_GET['auth_token']);
    }

    if (empty($token) || $token !== $API_SECRET_KEY) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Forbidden: Invalid or missing security token']);
        exit;
    }

    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    $raw = file_get_contents('php://input');
    if (!empty($raw)) {
        $input = json_decode($raw, true);
        if ($input && is_array($input)) {
            if (empty($action) && isset($input['action'])) {
                $action = $input['action'];
            }
            $_POST = array_merge($_POST, $input);
        }
    }

    $rootDir = dirname(__FILE__);

    switch ($action) {
        case 'ping':
            $diskFree = function_exists('disk_free_space') ? round(@disk_free_space($rootDir) / (1024 * 1024), 2) : 'N/A';
            echo json_encode([
                'success' => true,
                'message' => 'Agent online and reachable',
                'server' => [
                    'php_version' => PHP_VERSION,
                    'os' => PHP_OS,
                    'root_dir' => $rootDir,
                    'disk_free_mb' => $diskFree,
                    'zip_enabled' => class_exists('ZipArchive'),
                ]
            ]);
            break;

        case 'scan_files':
            $exclude = $_POST['exclude'] ?? ['.git', 'sessions', 'node_modules', 'error_log', basename(__FILE__)];
            if (is_string($exclude)) {
                $exclude = json_decode($exclude, true) ?: ['.git', 'node_modules'];
            }
            $exclude[] = basename(__FILE__);

            $files = [];
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($rootDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $item) {
                $subPath = str_replace('\\', '/', substr($item->getPathname(), strlen($rootDir) + 1));
                $skip = false;
                foreach ($exclude as $pat) {
                    if (empty($pat)) continue;
                    if ($pat === $subPath || strpos($subPath, rtrim($pat, '/') . '/') === 0 || fnmatch($pat, $subPath) || fnmatch($pat, basename($subPath))) {
                        $skip = true;
                        break;
                    }
                }
                if ($skip) continue;

                if ($item->isFile()) {
                    $files[$subPath] = [
                        'hash' => md5_file($item->getPathname()),
                        'size' => $item->getSize(),
                        'mtime' => $item->getMTime()
                    ];
                }
            }

            echo json_encode([
                'success' => true,
                'total_files' => count($files),
                'files' => $files
            ]);
            break;

        case 'download_archive':
            $file = basename($_GET['file'] ?? $_POST['file'] ?? '');
            $fullPath = $rootDir . '/' . $file;
            if (empty($file) || !file_exists($fullPath) || substr($file, -4) !== '.zip') {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Archive file not found or invalid']);
                exit;
            }
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $file . '"');
            header('Content-Length: ' . filesize($fullPath));
            readfile($fullPath);
            @unlink($fullPath);
            exit;

        case 'deploy_files':
            if (!isset($_FILES['payload']) || $_FILES['payload']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['success' => false, 'error' => 'No valid payload received']);
                exit;
            }
            if (!class_exists('ZipArchive')) {
                echo json_encode(['success' => false, 'error' => 'ZipArchive extension missing on server']);
                exit;
            }

            $zip = new ZipArchive();
            if ($zip->open($_FILES['payload']['tmp_name']) !== true) {
                echo json_encode(['success' => false, 'error' => 'Failed to open uploaded ZIP payload']);
                exit;
            }

            $extractedFiles = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $name = $stat['name'];
                $extractedFiles[] = $name;

                $normName = str_replace('\\', '/', $name);
                $targetFile = $rootDir . '/' . ltrim($normName, '/');

                if (substr($normName, -1) === '/') {
                    @mkdir($targetFile, 0755, true);
                    continue;
                }

                $targetDir = dirname($targetFile);
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }

                $fp = $zip->getStream($name);
                if ($fp) {
                    $outFp = @fopen($targetFile, 'wb');
                    if ($outFp) {
                        stream_copy_to_stream($fp, $outFp);
                        fclose($outFp);
                    }
                    fclose($fp);
                }
            }
            $zip->close();

            echo json_encode([
                'success' => true,
                'message' => 'Files deployed successfully',
                'count' => count($extractedFiles),
                'files' => $extractedFiles
            ]);
            break;

        case 'delete_files':
            $filesToDelete = $_POST['files'] ?? [];
            if (is_string($filesToDelete)) {
                $filesToDelete = json_decode($filesToDelete, true) ?: [];
            }

            $deleted = [];
            foreach ($filesToDelete as $relPath) {
                $fullPath = $rootDir . '/' . ltrim(str_replace(['..', '\\'], ['', '/'], $relPath), '/');
                if (file_exists($fullPath) && is_file($fullPath) && @unlink($fullPath)) {
                    $deleted[] = $relPath;
                }
            }

            echo json_encode(['success' => true, 'deleted' => $deleted]);
            break;

        case 'backup':
            if (!class_exists('ZipArchive')) {
                echo json_encode(['success' => false, 'error' => 'ZipArchive not available']);
                exit;
            }

            $backupName = 'snapshot_' . date('Y_m_d_H_i_s') . '.zip';
            $backupPath = $rootDir . '/' . $backupName;

            $zip = new ZipArchive();
            if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                echo json_encode(['success' => false, 'error' => 'Failed to create backup ZIP']);
                exit;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($rootDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            );

            $exclude = ['.git', 'sessions', 'node_modules', basename(__FILE__), $backupName];
            foreach ($iterator as $item) {
                $subPath = str_replace('\\', '/', substr($item->getPathname(), strlen($rootDir) + 1));
                $skip = false;
                foreach ($exclude as $pat) {
                    if ($pat === $subPath || strpos($subPath, $pat . '/') === 0 || fnmatch($pat, $subPath)) {
                        $skip = true;
                        break;
                    }
                }
                if ($skip) continue;

                if ($item->isFile()) {
                    $zip->addFile($item->getPathname(), $subPath);
                }
            }
            $zip->close();

            echo json_encode([
                'success' => true,
                'message' => 'Backup snapshot created',
                'backup_file' => $backupName,
                'size_mb' => round(filesize($backupPath) / (1024 * 1024), 2)
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'error' => "Unknown action: '{$action}'"]);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Fatal Error: ' . $e->getMessage()]);
}
