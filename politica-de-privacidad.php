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
<article class="mx-auto max-w-3xl px-5 py-12 sm:px-8 md:py-16">
  <h1 class="font-display text-4xl leading-snug">Política de privacidad</h1>
  <div class="mt-8 grid gap-6">
    <?php foreach (privacy_blocks() as $block): ?>
      <section>
        <h2 class="font-display text-2xl"><?= e($block['title']) ?></h2>
        <p class="mt-4 text-lg"><?= e($block['text']) ?></p>
      </section>
    <?php endforeach; ?>
  </div>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
