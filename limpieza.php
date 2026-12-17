<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Limpieza Profesional | Multiservicios Elitec',
    'description' => 'Ofrecemos limpieza de hogares, oficinas y comunidades. Calidad y atención al detalle en cada servicio. ¡Contáctanos para más información!',
    'path' => '/limpieza',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Limpieza profesional',
    'Ofrecemos servicios de limpieza para hogares, oficinas y comunidades, adaptándonos a cada espacio con un servicio profesional, cercano y orientado a la calidad.',
    '/media/limpieza-bano.webp',
    'Baño moderno con bañera blanca, lavabo de madera suspendido, espejo e inodoro blanco sobre paredes alicatadas.',
    'Limpieza'
);
?>
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:items-center md:gap-12 md:pt-20 md:pb-16">
  <div>
    <h2 class="font-display text-3xl">Servicios de limpieza adaptados a cada necesidad</h2>
    <p class="mt-4 text-lg">En Multiservicios Elitec realizamos servicios de limpieza en general para distintos tipos de espacios, ofreciendo soluciones prácticas y eficaces según cada necesidad. Contamos con experiencia en limpieza profunda, limpieza de oficinas, limpieza de comunidades, limpieza de cristales y limpiezas de fin de obra, siempre con un enfoque profesional y cuidando cada detalle para conseguir un buen resultado.</p>
    <ul class="mt-6 grid gap-2">
      <?php foreach (cleaning_types() as $item): ?>
        <li class="rounded-2xl bg-surface px-5 py-4 font-semibold"><?= e($item) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <img src="<?= e(url('/media/limpieza-pasillo.webp')) ?>" alt="Un largo pasillo con paredes moteadas de color gris claro." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<section class="bg-surface">
  <div class="mx-auto max-w-3xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl">Calidad, cuidado y atención al detalle</h2>
    <p class="mt-4 text-lg">Sabemos que cada espacio necesita un tipo de limpieza diferente, por eso adaptamos cada servicio a las características del lugar y a lo que necesita cada cliente.</p>
    <p class="mt-4 text-lg">Nuestro objetivo es ofrecer una limpieza de calidad, cuidada y responsable, tanto en trabajos puntuales como en servicios más habituales, aportando confianza, cercanía y buenos resultados en cada intervención.</p>
    <p class="mt-6 font-display text-2xl">Un servicio de limpieza profesional, cercano y de confianza.</p>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
