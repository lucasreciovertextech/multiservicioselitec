<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Niñeras y Canguros | Multiservicios Elitec',
    'description' => 'Apoyo de confianza para el cuidado de niños, con un servicio cercano, responsable y adaptado a las necesidades de cada familia.',
    'path' => '/nineras-y-canguros',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Qué ofrecemos',
    'Apoyo de confianza para el cuidado de niños, con un servicio cercano, responsable y adaptado a las necesidades de cada familia.',
    '/media/ninos-1.webp',
    'Una persona está sentada en el suelo observando a un niño pequeño.',
    'Niñeras y canguros'
);
?>
<section class="mx-auto grid max-w-6xl gap-10 px-4 py-16 md:grid-cols-2 md:items-center">
  <div>
    <p class="text-lg">En Multiservicios Elitec ofrecemos un servicio de niñeras y canguros pensado para familias que necesitan apoyo en el cuidado infantil con confianza, cercanía y responsabilidad. Nos adaptamos a las necesidades de cada hogar para ofrecer una atención flexible y personalizada, siempre orientada al bienestar, la tranquilidad y el cuidado de los más pequeños.</p>
    <p class="mt-4 text-lg">Cada familia tiene necesidades distintas, por eso nos adaptamos a cada situación para ofrecer un servicio flexible y de confianza.</p>
  </div>
  <img src="<?= e(url('/media/ninos-2.webp')) ?>" alt="Un cuidador y un niño están sentados en una alfombra, coloreando juntos." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<section class="bg-surface">
  <div class="mx-auto max-w-6xl px-4 py-16">
    <h2 class="font-display text-3xl">Nuestros servicios</h2>
    <ul class="mt-8 grid gap-4 sm:grid-cols-2">
      <?php foreach (childcare_items() as $item): ?>
        <li class="rounded-card border border-line bg-paper p-5">
          <h3 class="font-display text-2xl"><?= e($item['title']) ?></h3>
          <p class="mt-2 text-muted"><?= e($item['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
