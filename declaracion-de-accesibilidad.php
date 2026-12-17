<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title' => 'Accesibilidad web | Multiservicios Elitec',
    'description' => 'Conoce nuestro compromiso con la accesibilidad web según el Real Decreto 1112/2018. Comunica cualquier dificultad de acceso.',
    'path' => '/declaracion-de-accesibilidad',
];

require __DIR__ . '/includes/layout-start.php';
$contact = site_contact();
?>
<article class="mx-auto max-w-3xl px-5 py-12 sm:px-8 md:py-16">
  <h1 class="font-display text-4xl leading-snug">Declaración de accesibilidad</h1>
  <div class="mt-10 grid gap-6 text-lg">
    <h2 class="font-display text-2xl">Política de accesibilidad</h2>
    <p>La empresa Multiservicios Elitec se ha comprometido a hacer accesible su sitio web de conformidad con el Real Decreto 1112/2018, de 7 de septiembre, sobre accesibilidad de los sitios web y aplicaciones para dispositivos móviles del sector público, o desarrollos financiados desde Europa.</p>
    <p>La presente declaración de accesibilidad se aplica al sitio web, excluyendo los contenidos incrustados provenientes de otros dominios.</p>
    <h2 class="font-display text-2xl">Situación de cumplimiento</h2>
    <p>Este sitio web es parcialmente conforme con el RD 1112/2018 debido a la falta de conformidad de los aspectos que se indican a continuación.</p>
    <h2 class="font-display text-2xl">Contenido no accesible</h2>
    <p>El contenido que se recoge a continuación no es accesible por los siguientes motivos:</p>
    <p class="font-semibold">Falta de conformidad:</p>
    <ul class="list-disc space-y-2 pl-5">
      <li>Algunas de las páginas no tienen definido su título correctamente — Requisito número 9.2.4.2 Titulado de páginas de UNE-EN 301549:2022.</li>
      <li>Pueden existir algunas imágenes cuya alternativa no esté implementada o no sea correcta — Requisito 9.1.1.1 Contenido no textual UNE-EN 301549:2022.</li>
      <li>Pueden existir encabezados que no sean claros o breves, o que no deberían ser encabezados — Requisito número 9.2.4.6 Encabezados y etiquetas de UNE-EN 301549:2022.</li>
      <li>Puede haber campos de formulario donde su etiqueta no sea correcta o no exista — Requisito número 9.2.5.3 Inclusión de la etiqueta en el nombre de UNE-EN 301549:2022 y requisito 9.3.3.2 Etiquetas o instrucciones de UNE-EN 301549:2022.</li>
      <li>Podrían existir fallos puntuales de edición en alguna página web.</li>
    </ul>
    <p>Carga desproporcionada: no resulta aplicable.</p>
    <p>El contenido no entra dentro del ámbito de la legislación aplicable.</p>
    <ul class="list-disc space-y-2 pl-5">
      <li>Podrían existir archivos ofimáticos en PDF u otros formatos publicados antes del 20 de septiembre de 2018 que no cumplan en su totalidad todos los requisitos de accesibilidad.</li>
      <li>Puede haber contenidos de terceros que no estén desarrollados en esta unidad, ni bajo su control, como archivos ofimáticos de diferentes organismos que deban publicarse en este sitio.</li>
    </ul>
    <h2 class="font-display text-2xl">Observaciones y datos de contacto</h2>
    <p>Puede realizar comunicaciones sobre requisitos de accesibilidad (artículo 10.2.a del RD 1112/2018), por ejemplo: informar sobre cualquier posible incumplimiento por parte de este sitio web, transmitir otras dificultades de acceso al contenido, o formular cualquier otra consulta o sugerencia de mejora relativa a la accesibilidad del sitio web poniéndose en contacto con Multiservicios Elitec.</p>
    <p>Puede presentar:</p>
    <ul class="list-disc space-y-2 pl-5">
      <li>Una queja relativa al cumplimiento de los requisitos del RD 1112/2018.</li>
      <li>Una solicitud de información accesible relativa a contenidos excluidos del ámbito de aplicación del RD 1112/2018 según el artículo 3, apartado 4, o exentos por imponer una carga desproporcionada.</li>
    </ul>
    <p>En la solicitud de información accesible se debe concretar, con toda claridad, los hechos, razones y petición que permitan constatar que se trata de una solicitud razonable y legítima.</p>
    <p>
      Contacto: <a class="font-semibold text-aqua-deep underline" href="<?= e($contact['phone_href']) ?>"><?= e($contact['phone_display']) ?></a>,
      <a class="font-semibold text-aqua-deep underline" href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a>
      o el <a href="<?= e(url('/contacto')) ?>" class="font-semibold text-aqua-deep underline">formulario de contacto</a>.
    </p>
  </div>
</article>
<?php require __DIR__ . '/includes/layout-end.php'; ?>
