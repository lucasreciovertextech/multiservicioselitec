<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Contacto | Multiservicios Elitec',
    'description' => 'Contacta con Multiservicios Elitec. Teléfono, email y formulario para hogares, empresas y comunidades.',
    'path' => '/contacto',
];

require __DIR__ . '/includes/layout-start.php';
$contact = site_contact();
?>
<section class="bg-ink text-surface">
  <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 md:py-16">
    <h1 class="font-display text-4xl leading-snug md:text-5xl">Contacta con nosotros</h1>
    <p class="mt-6 max-w-xl text-lg text-sky">Si buscas un servicio cercano, profesional y de confianza, en Multiservicios Elitec estaremos encantados de ayudarte.</p>
  </div>
</section>
<section class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:px-8 md:py-16 lg:grid-cols-5 lg:gap-10">
  <ul class="grid content-start gap-5 lg:col-span-2">
    <li class="rounded-card border border-line bg-surface p-7">
      <?= icon('phone', 'size-5 text-ember-deep') ?>
      <p class="mt-4 text-sm font-semibold text-muted">Teléfono</p>
      <a href="<?= e($contact['phone_href']) ?>" class="font-display text-2xl"><?= e($contact['phone_display']) ?></a>
    </li>
    <li class="rounded-card border border-line bg-surface p-7">
      <?= icon('mail', 'size-5 text-ember-deep') ?>
      <p class="mt-4 text-sm font-semibold text-muted">Email</p>
      <a href="mailto:<?= e($contact['email']) ?>" class="text-lg font-semibold break-all"><?= e($contact['email']) ?></a>
    </li>
    <li class="rounded-card border border-line bg-surface p-7">
      <?= icon('map-pin', 'size-5 text-ember-deep') ?>
      <p class="mt-4 text-sm font-semibold text-muted">Dirección</p>
      <p><?= e($contact['address']) ?></p>
    </li>
    <li>
      <a href="<?= e($contact['whatsapp_href']) ?>" class="inline-flex rounded-full bg-ember px-5 py-3 font-bold text-on-ember">Escribir por WhatsApp</a>
    </li>
  </ul>
  <div class="lg:col-span-3">
    <?php contact_form(); ?>
  </div>
</section>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
