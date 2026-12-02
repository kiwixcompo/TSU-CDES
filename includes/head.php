<?php
$pageTitle = $pageTitle ?? 'CDES | Taraba State University';
$pageDesc = $pageDesc ?? 'Directorate of Career Development and Employability Services, Taraba State University, Jalingo';
$basePrefix = $basePrefix ?? '';
$logoSrc = resolve_media_url($content['logoImage'] ?? '', $basePrefix);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= h($pageTitle) ?></title>
  <meta name="description" content="<?= h($pageDesc) ?>" />
  <?php if ($logoSrc !== ''): ?>
    <link rel="icon" href="<?= h($logoSrc) ?>" />
    <link rel="shortcut icon" href="<?= h($logoSrc) ?>" />
    <link rel="apple-touch-icon" href="<?= h($logoSrc) ?>" />
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            tsu: {
              navy: '#0b2545',
              blue: '#1d4ed8',
              emerald: '#059669',
            }
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="<?= h($basePrefix) ?>assets/css/styles.css" />
</head>
