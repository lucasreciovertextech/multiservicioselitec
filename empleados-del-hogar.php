<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Empleados del Hogar | Multiservicios Elitec',
    'description' => 'Ofrecemos servicios de limpieza y apoyo en el hogar. Contáctanos para una atención personalizada y de confianza.',
    'path' => '/empleados-del-hogar',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Apoyo para el día a día del hogar',
    'Ofrecemos un servicio de empleados del hogar pensado para apoyar en las tareas del día a día, con atención cercana, confianza y adaptación a las necesidades de cada familia.',
    '/media/hogar-oficina.webp',
    'En una oficina luminosa y moderna, una persona con delantal y guantes limpia una mesa de madera con un paño.',
    'Empleados del hogar'
);
?>
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:items-center md:gap-12 md:pt-20 md:pb-16">
  <div class="grid gap-6 text-lg">
    <p>En Multiservicios Elitec contamos con servicio de empleados del hogar para familias que necesitan ayuda en la organización y mantenimiento de su vivienda.</p>
    <p>Ofrecemos un apoyo pensado para facilitar las tareas diarias y aportar comodidad, confianza y tranquilidad en el entorno del hogar.</p>
    <h2 class="font-display text-3xl">Un servicio adaptado a cada familia</h2>
    <p>Cada hogar tiene sus propias rutinas y necesidades, por eso ofrecemos un servicio flexible y personalizado. Nuestro objetivo es proporcionar apoyo con cercanía, responsabilidad y calidad, adaptándonos a cada situación para dar una respuesta práctica y de confianza.</p>
    <p class="font-display text-2xl">Apoyo cercano y de confianza para el cuidado del hogar.</p>
  </div>
  <img src="<?= e(url('/media/hogar-platos.webp')) ?>" alt="Una persona sonriente, con delantal puesto, lava los platos." class="aspect-4/3 w-full rounded-card object-cover">
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
