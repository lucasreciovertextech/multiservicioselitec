<a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-surface focus:px-4 focus:py-2">Saltar al contenido</a>
<header class="sticky top-0 z-40 border-b border-line bg-surface text-ink">
  <div class="mx-auto flex max-w-6xl items-center gap-4 px-5 py-4 sm:px-8">
    <a href="<?= e(url('/')) ?>" class="shrink-0" aria-label="Multiservicios Elitec, inicio">
      <img src="<?= e(url('/media/logo.jpg')) ?>" alt="Logotipo de Multiservicios Elitec" class="h-16 w-auto sm:h-20">
    </a>
    <a href="<?= e(site_contact()['phone_href']) ?>" class="ml-auto inline-flex items-center gap-2 text-sm font-semibold text-ink">
      <?= icon('phone', 'size-4') ?>
      <?= e(site_contact()['phone_display']) ?>
    </a>
    <button type="button" id="menu-toggle" class="inline-flex items-center gap-2 rounded-full border border-line bg-paper px-4 py-2.5 text-sm font-semibold text-ink" aria-expanded="false" aria-controls="menu-movil">
      <span data-icon="open"><?= icon('menu', 'size-5') ?></span>
      <span data-icon="close" class="hidden"><?= icon('x', 'size-5') ?></span>
      <span data-menu-label>Menú</span>
    </button>
  </div>
  <nav id="menu-movil" class="hidden border-t border-line bg-surface px-5 py-4" aria-label="Principal">
    <ul class="mx-auto grid max-w-6xl gap-1 sm:px-3">
      <?php foreach (nav_items() as $item): ?>
        <li>
          <a href="<?= e(url($item['href'])) ?>" class="<?= is_current($item['href']) ? 'block rounded-2xl px-4 py-3.5 text-base font-semibold bg-ember text-on-ember' : 'block rounded-2xl px-4 py-3.5 text-base font-semibold text-ink hover:bg-paper' ?>"><?= e($item['label']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</header>
