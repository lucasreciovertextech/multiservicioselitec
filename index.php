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
  <div class="mx-auto max-w-6xl px-5 pt-16 pb-36 sm:px-8 md:pt-24 md:pb-44">
    <p class="text-sm font-bold tracking-wide text-aqua"><?= e(cities_line(' · ')) ?></p>
    <h1 class="mt-6 max-w-3xl font-display text-4xl leading-snug font-semibold text-balance md:max-w-4xl md:text-6xl">
      <span class="md:block">Cuidamos la casa</span>
      <span class="md:block">y a quien vive en ella.</span>
    </h1>
    <p class="mt-6 max-w-xl text-lg text-sky">Limpieza, empleados del hogar, cuidado de mayores, niñeras y pequeñas reformas. Un equipo familiar, cerca de tu casa.</p>
    <div class="mt-10 flex flex-wrap gap-4">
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
  <div class="mx-auto max-w-6xl px-5 pb-4 sm:px-8 md:pb-6">
    <img src="<?= e(url('/media/hero.webp')) ?>" alt="Cuidadora acompañando a una persona mayor y a un familiar en el salón de casa." class="-mt-20 aspect-[2/1] w-full rounded-card object-cover md:-mt-28">
  </div>
</div>

<section class="bg-paper" aria-label="Datos de la empresa">
  <dl class="mx-auto grid max-w-6xl gap-6 border-b border-line px-5 py-8 sm:grid-cols-3 sm:px-8 md:py-10">
    <div>
      <dt class="text-sm font-semibold text-muted">Experiencia</dt>
      <dd class="mt-1 font-display text-3xl">Más de 10 años</dd>
    </div>
    <div>
      <dt class="text-sm font-semibold text-muted">Origen</dt>
      <dd class="mt-1 font-display text-3xl">Empresa familiar</dd>
    </div>
    <div>
      <dt class="text-sm font-semibold text-muted">Dónde</dt>
      <dd class="mt-1 font-display text-3xl">4 ciudades</dd>
    </div>
  </dl>
</section>

<section class="bg-paper">
  <div class="mx-auto max-w-6xl px-5 pt-10 pb-8 sm:px-8 md:pt-12 md:pb-10">
    <div class="max-w-2xl">
      <h2 class="font-display text-3xl md:text-4xl">Elige el servicio</h2>
      <p class="mt-3 text-lg text-muted">Cada casa pide una cosa distinta. Entra en la que necesitas y te contamos cómo trabajamos.</p>
    </div>
    <ul class="mt-8 grid gap-6 md:grid-cols-2">
      <?php foreach (services() as $index => $service): ?>
        <li class="<?= $index === 0 ? 'md:col-span-2' : '' ?>">
          <?php if ($index === 0): ?>
            <a href="<?= e(url($service['href'])) ?>" class="group grid h-full overflow-hidden rounded-card border border-line bg-surface hover:border-ember md:grid-cols-2">
              <img src="<?= e(url($service['image'])) ?>" alt="<?= e($service['alt']) ?>" class="aspect-[16/10] h-full w-full object-cover md:aspect-auto">
              <span class="flex flex-col justify-center p-7 md:p-10">
                <span class="font-display text-3xl text-ink group-hover:text-aqua-deep"><?= e($service['title']) ?></span>
                <span class="mt-4 max-w-md text-muted"><?= e($service['summary']) ?></span>
                <span class="mt-8 inline-flex items-center gap-2 font-bold text-aqua-deep">Ver más <?= icon('arrow-right', 'size-4') ?></span>
              </span>
            </a>
          <?php else: ?>
            <a href="<?= e(url($service['href'])) ?>" class="group flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface hover:border-ember">
              <img src="<?= e(url($service['image'])) ?>" alt="<?= e($service['alt']) ?>" class="aspect-[16/10] w-full object-cover">
              <span class="flex flex-1 flex-col p-6">
                <span class="font-display text-2xl text-ink group-hover:text-aqua-deep"><?= e($service['title']) ?></span>
                <span class="mt-3 text-muted"><?= e($service['summary']) ?></span>
                <span class="mt-6 inline-flex items-center gap-2 font-bold text-aqua-deep">Ver más <?= icon('arrow-right', 'size-4') ?></span>
              </span>
            </a>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="mx-auto grid max-w-6xl items-center gap-8 px-5 pt-8 pb-12 sm:px-8 md:grid-cols-12 md:gap-12 md:pt-10 md:pb-16">
  <img src="<?= e(url('/media/about-obra.webp')) ?>" alt="Una habitación en obras con paredes sin revestir y sin terminar." class="aspect-4/3 w-full rounded-card object-cover md:col-span-5">
  <div class="md:col-span-7">
    <p class="text-sm font-bold tracking-wide text-aqua-deep uppercase">Empresa familiar</p>
    <h2 class="mt-3 font-display text-3xl md:text-4xl">Más de 10 años de experiencia</h2>
    <p class="mt-4 text-lg">Multiservicios Elitec es una empresa familiar con más de 10 años de experiencia. Empezó como un proyecto de reformas y ha ido creciendo con el tiempo para adaptarse a las necesidades de sus clientes, ampliando sus servicios sin perder su esencia: cercanía, compromiso y calidad.</p>
    <a href="<?= e(url('/sobre-nosotros')) ?>" class="mt-6 inline-flex items-center gap-2 font-bold text-ember-deep">Conocer la historia <?= icon('arrow-right', 'size-4') ?></a>
  </div>
</section>

<section class="bg-paper-2">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl md:text-4xl">Cómo trabajamos</h2>
    <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach (home_values() as $value): ?>
        <li class="rounded-card border border-line bg-surface p-6">
          <h3 class="font-display text-2xl"><?= e($value['title']) ?></h3>
          <p class="mt-2 text-sm text-muted"><?= e($value['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="bg-ink text-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h2 class="font-display text-3xl md:text-4xl">Dónde trabajamos</h2>
    <p class="mt-3 max-w-2xl text-sky">Nos adaptamos a hogares, oficinas, comunidades y familias en estas ciudades.</p>
    <ul class="mt-8 flex flex-wrap gap-x-8 gap-y-4">
      <?php foreach ($contact['cities'] as $city): ?>
        <li class="font-display text-5xl leading-none text-ember md:text-6xl"><?= e($city) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="bg-surface">
  <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:px-8 md:py-16 lg:grid-cols-2 lg:items-start lg:gap-12">
    <div>
      <p class="text-sm font-bold tracking-wide text-aqua-deep uppercase">Empleo</p>
      <h2 class="mt-3 font-display text-3xl md:text-4xl">¿Quieres trabajar con nosotros?</h2>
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
