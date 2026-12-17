---
name: css
description: Escribe y compila el CSS de este sitio con Tailwind 4, los tokens de css/input.css y la hoja generada css/styles.css. Usar cuando el usuario pida estilos, clases, Tailwind, colores, tipografía o cambios visuales en el CSS.
disable-model-invocation: true
---

# CSS

La fuente de los estilos es `css/input.css`. `css/styles.css` es el resultado compilado: no lo edites a mano.

## Tokens

Los colores, las fuentes y el radio de tarjeta están en `@theme` dentro de `css/input.css`. Usa esos nombres (`bg-ink`, `text-ember`, `font-display`, `rounded-card`) antes que un color arbitrario.

Reglas de base (scroll suave, foco, fondo de la página, banner de cookies) viven en `@layer base` de ese mismo archivo. No las copies en las páginas.

## Clases que Tailwind tiene que ver

El escáner lee el texto de los PHP y de `css/input.css` (`@source ".."`). Una clase solo existe en `styles.css` si aparece escrita entera en algún archivo escaneado.

Escribe la clase completa en el HTML o en un string literal:

```php
class="rounded-full bg-ember px-5 py-3"
```

No armes el nombre a trozos (`"bg-" . $color`). Las dos variantes de un condicional tienen que estar escritas en el archivo, no solo la que se elige en ejecución.

## Compilar

Desde la raíz del proyecto, después de añadir o quitar clases:

```bash
npx @tailwindcss/cli -i css/input.css -o css/styles.css --minify
```

La página carga `/css/styles.css` desde `includes/layout-start.php`. No añadas otra hoja salvo que el usuario lo pida. Si el navegador sigue mostrando el estilo anterior, recarga sin caché.
