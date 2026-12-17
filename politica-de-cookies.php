<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Política de cookies',
    'description' => 'Política de cookies',
    'path' => '/politica-de-cookies',
];

require __DIR__ . '/includes/layout-start.php';
?>
<article class="mx-auto max-w-3xl px-4 py-14">
  <h1 class="font-display text-4xl">Política de cookies</h1>
  <p class="mt-4 text-lg">Esta página recoge las preferencias de cookies del sitio. Las cookies técnicas son necesarias para la navegación. El resto son opcionales.</p>
  <section class="mt-8 rounded-card border border-line bg-surface p-6">
    <h2 class="font-display text-2xl">Preferencias de cookies</h2>
    <p class="mt-2 text-muted">Estado actual: <span id="cookie-status">sin elegir</span>.</p>
    <div class="mt-4 flex flex-wrap gap-3">
      <button type="button" class="rounded-full bg-ink px-5 py-3 font-bold text-surface" data-cookie="accepted">Aceptar</button>
      <button type="button" class="rounded-full border border-line px-5 py-3 font-bold" data-cookie="rejected">Rechazar no esenciales</button>
    </div>
  </section>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
