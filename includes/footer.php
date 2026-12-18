<?php $contact = site_contact(); ?>
<footer class="border-t-4 border-ember bg-ink text-surface">
  <div class="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:px-8 md:grid-cols-12 md:gap-12">
    <div class="md:col-span-5">
      <img src="<?= e(url('/media/logo.jpg')) ?>" alt="" class="h-24 w-auto rounded-xl bg-surface p-1">
      <p class="mt-4 max-w-sm text-sky">Servicios de limpieza, empleados del hogar, cuidado de mayores, niñeras y canguros, mantenimiento y pequeñas reformas.</p>
      <ul class="mt-4 flex flex-wrap gap-2">
        <?php foreach ($contact['cities'] as $city): ?>
          <li class="rounded-full border border-white/15 bg-ink-soft px-3 py-1 text-xs font-semibold text-aqua"><?= e($city) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="md:col-span-3">
      <p class="font-display text-lg">Servicios</p>
      <span class="mt-3 block h-1 w-10 rounded-full bg-ember" aria-hidden="true"></span>
      <ul class="mt-4 grid gap-2 text-sm">
        <?php foreach (array_slice(nav_items(), 1, 5) as $item): ?>
          <li>
            <a href="<?= e(url($item['href'])) ?>" class="inline-flex items-center gap-2 text-sky hover:text-aqua">
              <span class="size-1.5 rounded-full bg-aqua" aria-hidden="true"></span>
              <?= e($item['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="md:col-span-4">
      <p class="font-display text-lg">Contacto</p>
      <span class="mt-3 block h-1 w-10 rounded-full bg-ember" aria-hidden="true"></span>
      <ul class="mt-4 grid gap-3 text-sm">
        <li>
          <a href="<?= e($contact['phone_href']) ?>" class="group flex items-center gap-3 text-sky hover:text-aqua">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-ink-soft text-aqua group-hover:bg-ember group-hover:text-on-ember"><?= icon('phone', 'size-4') ?></span>
            <?= e($contact['phone_display']) ?>
          </a>
        </li>
        <li>
          <a href="mailto:<?= e($contact['email']) ?>" class="group flex items-center gap-3 text-sky hover:text-aqua">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-ink-soft text-aqua group-hover:bg-ember group-hover:text-on-ember"><?= icon('mail', 'size-4') ?></span>
            <span class="break-all"><?= e($contact['email']) ?></span>
          </a>
        </li>
        <li>
          <a href="<?= e($contact['whatsapp_href']) ?>" class="group flex items-center gap-3 text-sky hover:text-aqua">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-white"><?= icon('whatsapp', 'size-4') ?></span>
            WhatsApp
          </a>
        </li>
        <li>
          <a href="<?= e($contact['instagram']) ?>" class="group flex items-center gap-3 text-sky hover:text-aqua">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-ink-soft text-aqua group-hover:bg-ember group-hover:text-on-ember"><?= icon('instagram', 'size-4') ?></span>
            Instagram
          </a>
        </li>
      </ul>
    </div>
  </div>
</footer>
<div class="border-t border-line bg-surface text-ink">
  <div class="mx-auto grid max-w-6xl gap-4 px-5 py-6 sm:px-8">
    <ul class="flex flex-wrap justify-center gap-x-8 gap-y-2 text-base font-semibold">
      <?php foreach (legal_nav() as $item): ?>
        <li><a href="<?= e(url($item['href'])) ?>" class="text-ink hover:text-aqua-deep"><?= e($item['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="flex flex-col gap-2 text-sm text-muted sm:flex-row sm:items-center sm:justify-between">
      <p>© 2026 Multiservicios Elitec. Todos los derechos reservados.</p>
      <p>Producido por <a href="https://vertextech.com.ar" class="font-semibold text-ember-deep underline" target="_blank" rel="noopener noreferrer">Vertextech</a></p>
    </div>
  </div>
</div>
<div class="fixed inset-x-0 bottom-0 z-40 flex border-t border-line bg-surface lg:hidden">
  <a href="<?= e($contact['phone_href']) ?>" class="flex flex-1 items-center justify-center gap-2 py-3 font-bold text-ink">
    <?= icon('phone', 'size-4') ?>
    Llamar
  </a>
  <a href="<?= e($contact['whatsapp_href']) ?>" class="flex flex-1 items-center justify-center gap-2 bg-ember py-3 font-bold text-on-ember">
    <?= icon('whatsapp', 'size-4') ?>
    WhatsApp
  </a>
</div>
<div class="h-14 lg:hidden" aria-hidden="true"></div>
<div id="cookie-banner" class="fixed inset-x-3 bottom-16 z-50 rounded-card border border-line bg-surface p-5 shadow-lg xl:bottom-4 xl:left-auto xl:right-4 xl:max-w-sm">
  <p class="font-display text-lg">Preferencias de cookies</p>
  <p class="mt-2 text-sm text-muted">Usamos cookies técnicas para que el sitio funcione. Puedes aceptar o rechazar las no esenciales.</p>
  <div class="mt-4 flex flex-wrap gap-3">
    <button type="button" class="rounded-full bg-ink px-4 py-2 text-sm font-bold text-surface" data-cookie="accepted">Aceptar</button>
    <button type="button" class="rounded-full border border-line px-4 py-2 text-sm font-bold" data-cookie="rejected">Rechazar</button>
    <a href="<?= e(url('/politica-de-cookies')) ?>" class="px-2 py-2 text-sm font-semibold text-aqua-deep">Ver política</a>
  </div>
</div>
