<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Cuidado de mayores | Multiservicios Elitec',
    'description' => 'Brindamos cuidado personalizado para mayores, garantizando bienestar y confianza. Contacta a Multiservicios Elitec para más información.',
    'path' => '/cuidado-de-mayores',
];

require __DIR__ . '/includes/layout-start.php';
page_hero(
    'Atención cercana y de confianza',
    'Ofrecemos un servicio de apoyo y cuidado de mayores pensado para aportar tranquilidad a las familias, con una atención cercana, responsable y adaptada a cada necesidad.',
    '/media/mayores-juego.webp',
    'Una persona en silla de ruedas y su cuidador juegan juntos.',
    'Cuidado de mayores'
);
?>
<section class="mx-auto grid max-w-6xl gap-8 px-5 pt-16 pb-12 sm:px-8 md:grid-cols-2 md:items-center md:gap-12 md:pt-20 md:pb-16">
  <img src="<?= e(url('/media/mayores-manzana.webp')) ?>" alt="Una cuidadora con uniforme le ofrece una manzana a una persona mayor." class="aspect-4/3 w-full rounded-card object-cover">
  <div class="grid gap-6 text-lg">
    <p>En Multiservicios Elitec contamos con un servicio de cuidado de mayores orientado a acompañar y atender a las personas que necesitan apoyo en su día a día. Trabajamos con un enfoque humano, cercano y responsable, dando importancia al bienestar, la tranquilidad y la confianza de cada familia.</p>
    <h2 class="font-display text-3xl">Un servicio adaptado a cada situación</h2>
    <p>Sabemos que cada persona y cada hogar tienen necesidades diferentes, por eso ofrecemos una atención flexible y personalizada. Nuestro objetivo es proporcionar apoyo con cercanía, compromiso y calidad en el servicio, adaptándonos a cada caso.</p>
    <p class="font-display text-2xl">Cuidado de mayores con cercanía, confianza y tranquilidad.</p>
    <p>Ofrecemos un servicio pensado para acompañar a las personas mayores con atención cercana, responsabilidad y confianza.</p>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
