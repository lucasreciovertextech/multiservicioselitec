<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
$post = preg_match('/^[a-z0-9-]+$/', $slug) === 1 ? post_by_slug($slug) : null;

if ($post === null) {
    http_response_code(404);
    $page = [
        'title' => 'Blog | Multiservicios Elitec',
        'description' => 'Artículo no encontrado.',
        'path' => '/blog',
    ];
    require __DIR__ . '/includes/layout-start.php';
    ?>
    <article class="mx-auto max-w-3xl px-4 py-12">
      <h1 class="font-display text-4xl">No encontramos este artículo</h1>
      <p class="mt-4 text-lg">El enlace no corresponde a ninguna entrada del blog.</p>
      <a href="<?= e(url('/blog')) ?>" class="mt-6 inline-flex font-bold text-aqua-deep">Volver al blog</a>
    </article>
    <?php
    require __DIR__ . '/includes/layout-end.php';
    return;
}

$page = [
    'title' => $post['title'] . ' | Multiservicios Elitec',
    'description' => $post['excerpt'],
    'path' => '/blog/' . $post['slug'],
];

require __DIR__ . '/includes/layout-start.php';
?>
<article class="mx-auto max-w-3xl px-4 py-12">
  <a href="<?= e(url('/blog')) ?>" class="text-sm font-bold text-aqua-deep">Blog</a>
  <h1 class="mt-3 font-display text-4xl leading-tight"><?= e($post['title']) ?></h1>
  <p class="mt-3 text-sm text-muted">
    <?php if ($post['author'] !== ''): ?>Por <?= e($post['author']) ?><?php endif; ?>
    <?php if ($post['author'] !== '' && $post['date'] !== ''): ?> · <?php endif; ?>
    <?= e($post['date']) ?>
  </p>
  <img src="<?= e(url($post['image'])) ?>" alt="<?= e($post['image_alt']) ?>" class="mt-6 aspect-video w-full rounded-card object-cover">
  <div class="mt-6 grid gap-4 text-lg">
    <?php foreach ($post['paragraphs'] as $paragraph): ?>
      <p><?= e($paragraph) ?></p>
    <?php endforeach; ?>
  </div>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
