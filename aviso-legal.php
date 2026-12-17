<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Aviso legal',
    'description' => 'Aviso legal',
    'path' => '/aviso-legal',
];

require __DIR__ . '/includes/layout-start.php';
?>
<article class="mx-auto max-w-3xl px-5 py-12 sm:px-8 md:py-16">
  <h1 class="font-display text-4xl leading-snug">Aviso legal</h1>
  <div class="mt-10 grid gap-6 text-lg">
    <p>El titular de este sitio web es ESTEFANY QUIROZ DAZA, con N.I.F. Y8213158X, con domicilio en Calle Padre Antonio Salelles 9, Oliva, VALENCIA / VALÈNCIA 46780, España.</p>
    <p>El acceso al site de ESTEFANY QUIROZ DAZA es gratuito. Todo el contenido es propiedad intelectual de ESTEFANY QUIROZ DAZA. Cualquier utilización de los mismos contraria a las normas en materia de propiedad intelectual será perseguida con arreglo a la legislación vigente.</p>
  </div>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
