<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Política de privacidad',
    'description' => 'Política de privacidad',
    'path' => '/politica-de-privacidad',
];

require __DIR__ . '/includes/layout-start.php';
?>
<article class="mx-auto max-w-3xl px-4 py-14">
  <h1 class="font-display text-4xl">Política de privacidad</h1>
  <div class="mt-8 grid gap-6">
    <?php foreach (privacy_blocks() as $block): ?>
      <section>
        <h2 class="font-display text-2xl"><?= e($block['title']) ?></h2>
        <p class="mt-2 text-lg"><?= e($block['text']) ?></p>
      </section>
    <?php endforeach; ?>
  </div>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
