<a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-surface focus:px-4 focus:py-2">Saltar al contenido</a>
<header class="sticky top-0 z-40 border-b border-white/10 bg-ink text-surface">
  <div class="mx-auto flex max-w-6xl items-center gap-6 px-5 py-5 sm:px-8">
    <a href="<?= e(url('/')) ?>" class="shrink-0" aria-label="Multiservicios Elitec, inicio">
      <img src="<?= e(url('/media/logo.jpg')) ?>" alt="Logotipo de Multiservicios Elitec" class="h-20 w-auto rounded-xl bg-surface p-1 sm:h-24">
    </a>
    <a href="<?= e(site_contact()['phone_href']) ?>" class="ml-auto hidden items-center gap-2 rounded-full bg-ember px-4 py-2 text-sm font-bold text-on-ember md:inline-flex">
      <?= icon('phone', 'size-4') ?>
      <?= e(site_contact()['phone_display']) ?>
    </a>
    <button type="button" id="menu-toggle" class="ml-auto inline-flex size-11 items-center justify-center rounded-full border border-white/20 bg-ink-soft text-surface md:ml-0 lg:hidden" aria-expanded="false" aria-controls="menu-movil">
      <span data-icon="open"><?= icon('menu', 'size-5') ?></span>
      <span data-icon="close" class="hidden"><?= icon('x', 'size-5') ?></span>
      <span class="sr-only" data-menu-label>Abrir menú</span>
    </button>
  </div>
  <nav class="hidden border-t border-white/10 lg:block" aria-label="Principal">
    <ul class="mx-auto flex max-w-6xl flex-wrap gap-x-1 gap-y-2 px-5 py-3 sm:px-8">
      <?php foreach (nav_items() as $item): ?>
        <?php if ($item['href'] === '/') {
            continue;
        } ?>
        <li>
          <a href="<?= e(url($item['href'])) ?>" class="<?= is_current($item['href']) ? 'inline-block rounded-full px-3 py-2.5 text-sm font-semibold whitespace-nowrap bg-ember text-on-ember' : 'inline-block rounded-full px-3 py-2.5 text-sm font-semibold whitespace-nowrap text-sky hover:bg-white/10 hover:text-aqua' ?>"><?= e($item['label']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <nav id="menu-movil" class="hidden border-t border-white/10 bg-ink px-5 py-4 lg:hidden" aria-label="Móvil">
    <ul class="grid gap-2">
      <?php foreach (nav_items() as $item): ?>
        <li>
          <a href="<?= e(url($item['href'])) ?>" class="<?= is_current($item['href']) ? 'block rounded-2xl px-4 py-3.5 text-base font-semibold bg-ember text-on-ember' : 'block rounded-2xl px-4 py-3.5 text-base font-semibold text-sky hover:bg-white/10' ?>"><?= e($item['label']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</header>
