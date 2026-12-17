<?php

declare(strict_types=1);

$GLOBALS['page'] = $page;
$title = (string) ($page['title'] ?? 'Multiservicios Elitec');
$description = (string) ($page['description'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <?php if ($description !== ''): ?>
    <meta name="description" content="<?= e($description) ?>">
  <?php endif; ?>
  <meta name="theme-color" content="#1a2632">
  <link rel="icon" type="image/svg+xml" href="<?= e(url('/favicon.svg')) ?>">
  <link rel="stylesheet" href="<?= e(url('/css/styles.css')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Besley:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700&display=swap">
  <script>
    try {
      if (localStorage.getItem("elitec-cookies") !== null) {
        document.documentElement.classList.add("cookies-set");
      }
    } catch (err) {}
  </script>
</head>
<body>
  <div class="min-h-screen bg-paper text-ink">
    <?php require __DIR__ . '/header.php'; ?>
    <main id="contenido">
