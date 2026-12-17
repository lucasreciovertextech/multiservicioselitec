<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Blog | Multiservicios Elitec',
    'description' => 'Artículos del blog de Multiservicios Elitec.',
    'path' => '/blog',
];

require __DIR__ . '/includes/layout-start.php';
?>
<section class="bg-ink text-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h1 class="font-display text-4xl leading-snug md:text-5xl">Blog</h1>
  </div>
</section>
<section class="mx-auto grid max-w-6xl gap-6 px-5 py-12 sm:px-8 md:grid-cols-3 md:py-16">
  <?php foreach (posts() as $post): ?>
    <article class="overflow-hidden rounded-card border border-line bg-surface">
      <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['image_alt']) ?>" class="aspect-video w-full object-cover">
      <div class="p-7">
        <?php if ($post['date'] !== ''): ?>
          <p class="text-sm text-muted"><?= e($post['date']) ?></p>
        <?php endif; ?>
        <?php if ($post['author'] !== ''): ?>
          <p class="text-sm text-muted">Por <?= e($post['author']) ?></p>
        <?php endif; ?>
        <h2 class="mt-4 font-display text-2xl">
          <a href="<?= e(url('/blog/' . $post['slug'])) ?>" class="hover:text-aqua-deep"><?= e($post['title']) ?></a>
        </h2>
        <p class="mt-4 text-muted"><?= e($post['excerpt']) ?></p>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
