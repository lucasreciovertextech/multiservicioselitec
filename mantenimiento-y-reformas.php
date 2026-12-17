<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Mantenimiento y reformas | Multiservicios Elitec',
    'description' => 'Soluciones prácticas para el hogar, oficinas y comunidades: fontanería, electricidad, reparaciones y mantenimiento.',
    'path' => '/mantenimiento-y-reformas',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Un servicio práctico, rápido y de confianza',
    'Soluciones prácticas para el hogar, oficinas y comunidades: fontanería, electricidad, reparaciones y trabajos de mantenimiento con un servicio de calidad.',
    '/media/mant-casa.webp',
    'Casa blanca de dos plantas con andamios delante, situada en un patio soleado con árboles.',
    'Mantenimiento y reformas'
);
?>
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:items-center md:gap-12 md:pt-20 md:pb-16">
  <div class="grid gap-6 text-lg">
    <p>En Multiservicios Elitec realizamos trabajos de mantenimiento y reformas para ayudar a particulares, empresas y comunidades a resolver esas necesidades del día a día que requieren experiencia, cuidado y buenos resultados.</p>
    <p>Nos adaptamos a cada caso, ofreciendo soluciones útiles y un servicio cercano, profesional y enfocado en la calidad.</p>
    <p>Prestamos servicio en <?= e(cities_line(', ')) ?>.</p>
  </div>
  <img src="<?= e(url('/media/mant-bano.webp')) ?>" alt="Un baño en proceso de renovación con paredes de hormigón visto, una bañera blanca y escombros en el suelo cerca del inodoro." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<section class="bg-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl">¿En qué podemos ayudarte?</h2>
    <ul class="mt-8 grid gap-4 md:grid-cols-2">
      <?php foreach (maintenance_items() as $item): ?>
        <li class="rounded-card border border-line bg-paper p-7">
          <h3 class="font-display text-2xl"><?= e($item['title']) ?></h3>
          <p class="mt-4 text-muted"><?= e($item['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<section class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
  <h2 class="font-display text-3xl">Trabajos realizados</h2>
  <p class="mt-3 text-muted">Una selección de limpiezas, reformas y mantenimiento.</p>
  <div class="mt-8">
    <?php photo_grid(gallery()); ?>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
