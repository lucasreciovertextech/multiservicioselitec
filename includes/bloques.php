<?php

declare(strict_types=1);

function page_hero(string $title, string $lead, string $image, string $alt, string $eyebrow = ''): void
{
    ?>
    <section class="bg-ink text-surface">
      <div class="mx-auto grid max-w-6xl items-center gap-8 px-5 pt-12 pb-16 sm:px-8 md:grid-cols-2 md:gap-12 md:pt-16 md:pb-20">
        <div>
          <?php if ($eyebrow !== ''): ?>
            <p class="text-sm font-bold tracking-wide text-aqua uppercase"><?= e($eyebrow) ?></p>
          <?php endif; ?>
          <h1 class="mt-3 font-display text-4xl leading-snug font-semibold text-balance md:text-5xl"><?= e($title) ?></h1>
          <p class="mt-4 max-w-xl text-lg text-sky"><?= e($lead) ?></p>
        </div>
        <img src="<?= e(url($image)) ?>" alt="<?= e($alt) ?>" class="aspect-4/3 w-full rounded-card object-cover">
      </div>
    </section>
    <?php
}

function cta_band(): void
{
    $contact = site_contact();
    ?>
    <section class="bg-paper-2">
      <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-5 py-10 sm:px-8 md:flex-row md:items-center md:py-12">
        <div>
          <h2 class="font-display text-3xl">Cuéntanos qué necesitas</h2>
          <p class="mt-3 max-w-xl text-muted">Si buscas un servicio cercano, profesional y de confianza, en Multiservicios Elitec estaremos encantados de ayudarte.</p>
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="<?= e($contact['phone_href']) ?>" class="rounded-full bg-ember px-5 py-3 font-bold text-on-ember">Contacta con nosotros</a>
          <a href="<?= e(url('/contacto')) ?>" class="rounded-full border border-ink px-5 py-3 font-bold">Escribir</a>
        </div>
      </div>
    </section>
    <?php
}

function service_cards(): void
{
    ?>
    <ul class="mt-8 grid gap-6 md:grid-cols-2">
      <?php foreach (services() as $service): ?>
        <li class="overflow-hidden rounded-card border border-line bg-paper">
          <img src="<?= e(url($service['image'])) ?>" alt="<?= e($service['alt']) ?>" class="aspect-video w-full object-cover">
          <div class="p-6 md:p-8">
            <h3 class="font-display text-2xl"><?= e($service['title']) ?></h3>
            <p class="mt-3 text-muted"><?= e($service['summary']) ?></p>
            <a href="<?= e(url($service['href'])) ?>" class="mt-6 inline-flex items-center gap-2 font-bold text-aqua-deep">
              Ver más <?= icon('arrow-right', 'size-4') ?>
            </a>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php
}

function contact_form(bool $cv = false, string $id = 'contacto'): void
{
    $contact = site_contact();
    $file_label = $cv ? 'Adjuntar currículum' : 'Adjuntar archivo';
    ?>
    <div data-contact-slot>
      <form id="<?= e($id) ?>" class="grid gap-5 rounded-card border border-line bg-surface p-6 sm:p-8" novalidate data-contact-form data-kind="<?= $cv ? 'cv' : 'consulta' ?>" data-email="<?= e($contact['email']) ?>">
        <div>
          <p class="font-display text-2xl">Formulario de contacto</p>
          <?php if ($cv): ?>
            <p class="mt-1 text-sm text-muted">¿Quieres trabajar con nosotros? Déjanos tu currículum.</p>
          <?php endif; ?>
        </div>
        <label class="grid gap-2 text-sm font-semibold">
          Nombre*
          <input required name="nombre" autocomplete="name" class="rounded-xl border border-line bg-paper px-3 py-3 font-normal">
        </label>
        <label class="grid gap-2 text-sm font-semibold">
          Email*
          <input required type="email" name="email" autocomplete="email" class="rounded-xl border border-line bg-paper px-3 py-3 font-normal">
        </label>
        <label class="grid gap-2 text-sm font-semibold">
          Mensaje*
          <textarea required name="mensaje" rows="5" class="rounded-xl border border-line bg-paper px-3 py-3 font-normal"></textarea>
        </label>
        <label class="grid gap-2 text-sm font-semibold">
          <?= e($file_label) ?>
          <input type="file" name="archivo" accept=".pdf,.doc,.docx,application/pdf" class="font-normal text-muted">
          <span class="font-normal text-muted">Cargar archivo. Se indicará en el correo para que lo adjuntes.</span>
        </label>
        <label class="flex items-start gap-3 text-sm">
          <input type="checkbox" name="privacidad" class="mt-1 size-4">
          <span>
            He leído y aceptado la
            <a href="<?= e(url('/politica-de-privacidad')) ?>" class="font-semibold text-aqua-deep underline">Política de Privacidad</a>.
          </span>
        </label>
        <label class="flex items-start gap-3 text-sm">
          <input type="checkbox" name="comercial" class="mt-1 size-4">
          <span>Autorizo a contactarme por cualquier medio con fines comerciales.</span>
        </label>
        <p role="alert" data-form-error class="hidden text-sm font-semibold text-ember-deep"></p>
        <button type="submit" class="rounded-full bg-ink px-5 py-3 font-bold text-surface">Enviar</button>
      </form>
      <div data-contact-thanks class="hidden rounded-card border border-line bg-surface p-8">
        <p class="font-display text-2xl">Gracias por contactarnos.</p>
        <p class="mt-2 text-muted">
          Te responderemos lo antes posible. Si no se abre tu correo, escríbenos a <?= e($contact['email']) ?> o llama al <?= e($contact['phone_display']) ?>.
        </p>
        <a href="<?= e($contact['phone_href']) ?>" class="mt-6 inline-flex rounded-full bg-ember px-5 py-3 font-bold text-on-ember">Llamar ahora</a>
      </div>
    </div>
    <?php
}

function photo_grid(array $photos): void
{
    $client = [];
    foreach ($photos as $photo) {
        $client[] = [
            'src' => url($photo['src']),
            'alt' => $photo['alt'],
        ];
    }
    ?>
    <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
      <?php foreach ($photos as $index => $photo): ?>
        <li>
          <button type="button" class="block w-full overflow-hidden rounded-2xl" data-gallery-open="<?= (int) $index ?>">
            <img src="<?= e(url($photo['src'])) ?>" alt="<?= e($photo['alt']) ?>" class="aspect-square w-full object-cover">
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
    <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/90 p-4" role="dialog" aria-modal="true" aria-label="Foto ampliada">
      <button type="button" class="absolute top-4 right-4 inline-flex size-11 items-center justify-center rounded-full bg-surface text-ink" data-gallery-close>
        <?= icon('x', 'size-5') ?>
        <span class="sr-only">Cerrar</span>
      </button>
      <img data-gallery-image src="" alt="" class="max-h-[80vh] max-w-full rounded-2xl object-contain">
    </div>
    <script type="application/json" id="gallery-data"><?= json_encode($client, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php
}
