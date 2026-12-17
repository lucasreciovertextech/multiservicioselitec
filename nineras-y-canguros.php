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
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:items-center md:gap-12 md:pt-20 md:pb-16">
  <div>
    <p class="text-lg">En Multiservicios Elitec ofrecemos un servicio de niñeras y canguros pensado para familias que necesitan apoyo en el cuidado infantil con confianza, cercanía y responsabilidad. Nos adaptamos a las necesidades de cada hogar para ofrecer una atención flexible y personalizada, siempre orientada al bienestar, la tranquilidad y el cuidado de los más pequeños.</p>
    <p class="mt-6 text-lg">Cada familia tiene necesidades distintas, por eso nos adaptamos a cada situación para ofrecer un servicio flexible y de confianza.</p>
  </div>
  <img src="<?= e(url('/media/ninos-2.webp')) ?>" alt="Un cuidador y un niño están sentados en una alfombra, coloreando juntos." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<section class="bg-ink text-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl md:text-4xl">Nuestros servicios</h2>
    <ul class="mt-8 grid gap-5 sm:grid-cols-2">
      <?php foreach (childcare_items() as $item): ?>
        <li class="rounded-card border border-white/10 bg-ink-soft p-8">
          <span class="block h-1 w-12 rounded-full bg-ember" aria-hidden="true"></span>
          <h3 class="mt-5 font-display text-3xl text-ember"><?= e($item['title']) ?></h3>
          <p class="mt-3 text-lg text-sky"><?= e($item['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
