<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

http_response_code(404);

$page = [
    'title' => 'Página no encontrada | Multiservicios Elitec',
    'description' => 'No encontramos esta página.',
    'path' => '',
];

require __DIR__ . '/includes/layout-start.php';
?>
<article class="mx-auto max-w-3xl px-5 py-16 sm:px-8 md:py-20">
  <h1 class="font-display text-4xl">Página no encontrada</h1>
  <p class="mt-6 text-lg">El enlace no corresponde a ninguna página del sitio.</p>
  <a href="<?= e(url('/')) ?>" class="mt-8 inline-flex rounded-full bg-ember px-5 py-3 font-bold text-on-ember">Volver al inicio</a>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
