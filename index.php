<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Limpieza y Servicios | Multiservicios Elitec',
    'description' => 'Ofrecemos limpieza, cuidado de mayores y niños. Contáctanos para soluciones adaptadas a tus necesidades.',
    'path' => '/',
];

require __DIR__ . '/includes/layout-start.php';
$contact = site_contact();
?>
<section class="bg-ink text-surface">
  <div class="mx-auto max-w-6xl px-4 pt-14 pb-28 md:pt-20 md:pb-36">
    <p class="text-sm font-bold tracking-wide text-aqua"><?= e(cities_line(' · ')) ?></p>
    <h1 class="mt-4 max-w-3xl font-display text-4xl leading-tight font-semibold text-balance md:text-6xl">Cuidamos la casa y a quien vive en ella.</h1>
    <p class="mt-5 max-w-xl text-lg text-sky">Limpieza, empleados del hogar, cuidado de mayores, niñeras y pequeñas reformas. Un equipo familiar, cerca de tu casa.</p>
    <div class="mt-8 flex flex-wrap gap-3">
      <a href="<?= e($contact['phone_href']) ?>" class="inline-flex items-center gap-2 rounded-full bg-ember px-5 py-3 font-bold text-on-ember">
        <?= icon('phone', 'size-4') ?>
        Llamar al <?= e($contact['phone_display']) ?>
      </a>
      <a href="<?= e($contact['whatsapp_href']) ?>" class="inline-flex items-center gap-2 rounded-full border border-aqua px-5 py-3 font-bold text-aqua">
        <?= icon('whatsapp', 'size-4') ?>
        WhatsApp
      </a>
    </div>
  </div>
</section>

<div class="bg-paper">
  <div class="mx-auto max-w-6xl px-4">
    <img src="<?= e(url('/media/hero.webp')) ?>" alt="Cuidadora acompañando a una persona mayor y a un familiar en el salón de casa." class="-mt-16 aspect-[2/1] w-full rounded-card object-cover md:-mt-24">
  </div>
</div>

<section class="bg-paper" aria-label="Datos de la empresa">
  <dl class="mx-auto grid max-w-6xl gap-px border-b border-line px-4 py-10 sm:grid-cols-3">
    <div class="px-1 py-3">
      <dt class="text-sm font-semibold text-muted">Experiencia</dt>
      <dd class="mt-1 font-display text-3xl">Más de 10 años</dd>
    </div>
    <div class="px-1 py-3">
      <dt class="text-sm font-semibold text-muted">Origen</dt>
      <dd class="mt-1 font-display text-3xl">Empresa familiar</dd>
    </div>
    <div class="px-1 py-3">
      <dt class="text-sm font-semibold text-muted">Dónde</dt>
      <dd class="mt-1 font-display text-3xl">4 ciudades</dd>
    </div>
  </dl>
</section>

<section class="bg-surface">
  <div class="mx-auto max-w-6xl px-4 py-16">
    <div class="max-w-2xl">
      <h2 class="font-display text-3xl md:text-4xl">Elige el servicio</h2>
      <p class="mt-3 text-lg text-muted">Cada casa pide una cosa distinta. Entra en la que necesitas y te contamos cómo trabajamos.</p>
    </div>
    <ul class="mt-8 divide-y divide-line border-y border-line">
      <?php foreach (services() as $service): ?>
        <li>
          <a href="<?= e(url($service['href'])) ?>" class="group grid grid-cols-[5.5rem_1fr] items-center gap-4 py-4 md:grid-cols-12 md:py-5">
            <img src="<?= e(url($service['image'])) ?>" alt="" class="aspect-square w-full rounded-2xl object-cover md:col-span-3 md:aspect-video">
            <span class="md:col-span-7">
              <span class="block font-display text-2xl text-ink group-hover:text-aqua-deep"><?= e($service['title']) ?></span>
              <span class="mt-1 block text-sm text-muted md:text-base"><?= e($service['summary']) ?></span>
            </span>
            <span class="col-span-2 hidden items-center justify-end gap-2 font-bold text-aqua-deep md:col-span-2 md:inline-flex">
              Ver más <?= icon('arrow-right', 'size-4') ?>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-16 md:grid-cols-12">
  <img src="<?= e(url('/media/about-obra.webp')) ?>" alt="Una habitación en obras con paredes sin revestir y sin terminar." class="aspect-4/3 w-full rounded-card object-cover md:col-span-5">
  <div class="md:col-span-7">
    <p class="text-sm font-bold tracking-wide text-aqua-deep uppercase">Empresa familiar</p>
    <h2 class="mt-2 font-display text-3xl md:text-4xl">Más de 10 años de experiencia</h2>
    <p class="mt-4 text-lg">Multiservicios Elitec es una empresa familiar con más de 10 años de experiencia. Empezó como un proyecto de reformas y ha ido creciendo con el tiempo para adaptarse a las necesidades de sus clientes, ampliando sus servicios sin perder su esencia: cercanía, compromiso y calidad.</p>
    <a href="<?= e(url('/sobre-nosotros')) ?>" class="mt-6 inline-flex items-center gap-2 font-bold text-ember-deep">Conocer la historia <?= icon('arrow-right', 'size-4') ?></a>
  </div>
</section>

<section class="bg-paper-2">
  <div class="mx-auto max-w-6xl px-4 py-16">
    <h2 class="font-display text-3xl md:text-4xl">Cómo trabajamos</h2>
    <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach (home_values() as $value): ?>
        <li class="rounded-card border border-line bg-surface p-5">
          <h3 class="font-display text-2xl"><?= e($value['title']) ?></h3>
          <p class="mt-2 text-sm text-muted"><?= e($value['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-16">
  <h2 class="font-display text-3xl md:text-4xl">Dónde trabajamos</h2>
  <p class="mt-3 max-w-2xl text-muted">Nos adaptamos a hogares, oficinas, comunidades y familias en estas ciudades.</p>
  <ul class="mt-8 flex flex-wrap gap-x-8 gap-y-3">
    <?php foreach ($contact['cities'] as $city): ?>
      <li class="font-display text-3xl md:text-4xl"><?= e($city) ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="bg-surface">
  <div class="mx-auto grid max-w-6xl gap-8 px-4 py-16 lg:grid-cols-2 lg:items-start">
    <div>
      <p class="text-sm font-bold tracking-wide text-aqua-deep uppercase">Empleo</p>
      <h2 class="mt-2 font-display text-3xl md:text-4xl">¿Quieres trabajar con nosotros?</h2>
      <p class="mt-3 text-lg text-muted">Déjanos tu currículum. Si lo que buscas es un servicio para tu casa, llámanos o escríbenos por WhatsApp.</p>
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="<?= e($contact['phone_href']) ?>" class="inline-flex items-center gap-2 rounded-full border border-ink px-4 py-2 font-bold"><?= icon('phone', 'size-4') ?> Llamar</a>
        <a href="<?= e($contact['whatsapp_href']) ?>" class="inline-flex items-center gap-2 rounded-full border border-ink px-4 py-2 font-bold"><?= icon('whatsapp', 'size-4') ?> WhatsApp</a>
      </div>
    </div>
    <?php contact_form(true, 'trabaja'); ?>
  </div>
</section>
<?php
cta_band();
require __DIR__ . '/includes/layout-end.php';
