<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Sobre nosotros Multiservicio | Multiservicios Elitec',
    'description' => 'Multiservicios Elitec ofrece limpieza, cuidado de mayores y niños. Contáctanos para soluciones adaptadas a tus necesidades.',
    'path' => '/sobre-nosotros',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Más de 10 años ofreciendo servicios de calidad',
    'Para hogares, comunidades y empresas. Un proyecto familiar que ha crecido con esfuerzo, confianza y compromiso.',
    '/media/about-cocina.webp',
    'Una habitación moderna de planta abierta con una isla de cocina blanca.',
    'Sobre nosotros'
);
?>
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:gap-12 md:pt-20 md:pb-16">
  <div>
    <h2 class="font-display text-3xl">Una historia familiar que sigue creciendo</h2>
    <div class="mt-6 grid gap-6 text-lg">
      <p>Multiservicios Elitec nació hace más de 10 años como una empresa familiar dedicada inicialmente a las reformas. Con el tiempo, y gracias a la confianza de nuestros clientes, el proyecto fue evolucionando para dar respuesta a nuevas necesidades del día a día.</p>
      <p>Lo que comenzó de la mano del padre de la familia hoy continúa con la hija, que ha tomado el relevo manteniendo la misma esencia: cercanía, compromiso y un firme cuidado por la calidad del servicio.</p>
      <p>Ese crecimiento natural, impulsado por las peticiones de los clientes, nos ha permitido ampliar nuestros servicios y convertirnos en una empresa multiservicio capaz de adaptarse a cada situación.</p>
    </div>
  </div>
  <img src="<?= e(url('/media/about-obra.webp')) ?>" alt="Una habitación en obras con paredes sin revestir y sin terminar." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<section class="bg-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl">Nuestros valores</h2>
    <ul class="mt-8 grid gap-4 md:grid-cols-2">
      <?php foreach (about_values() as $value): ?>
        <li class="rounded-card border border-line bg-paper p-7">
          <h3 class="font-display text-2xl"><?= e($value['title']) ?></h3>
          <p class="mt-4 text-muted"><?= e($value['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<section class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
  <h2 class="font-display text-3xl">De las reformas a un servicio más completo</h2>
  <div class="mt-6 grid max-w-3xl gap-6 text-lg">
    <p>Nuestros inicios estuvieron centrados en el sector de las reformas, pero la experiencia diaria con nuestros clientes nos llevó a crecer de forma natural. Muchas personas y empresas necesitaban más apoyo en su día a día, y fue así como ampliamos nuestra actividad hacia servicios de limpieza, empleados del hogar, cuidado de mayores, niñeras y canguros, así como mantenimiento y pequeñas reparaciones.</p>
    <p>Hoy seguimos trabajando con la misma filosofía con la que empezó todo: ofrecer soluciones útiles, cercanas y de calidad.</p>
    <p>Actualmente ofrecemos nuestros servicios en <?= e(cities_line(', ')) ?>, adaptándonos a las necesidades de particulares, comunidades y empresas en cada zona.</p>
    <p>En Multiservicios Elitec creemos que un buen servicio no solo consiste en hacer bien el trabajo, sino en hacerlo con atención, responsabilidad y cercanía. Más que un multiservicio, un equipo en el que confiar.</p>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
