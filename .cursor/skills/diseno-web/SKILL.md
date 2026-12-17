---
name: diseno-web
description: Guía el diseño y el retoque de interfaces web con jerarquía, UX, responsive y un resultado que no parezca plantilla. Usar cuando el usuario pida diseñar, rediseñar, mejorar la UI, la UX o el aspecto de una página, sección o sitio, o cuando nombre diseño web.
disable-model-invocation: true
---

# Diseño web

La página tiene un trabajo y una acción principal. El diseño existe para que esa acción se entienda y se pueda hacer.

## Antes de tocar la interfaz

1. Nombra el trabajo de la página y la acción principal (llamar, escribir, elegir un servicio, enviar un formulario).
2. Lee el sistema visual que ya existe: color, tipografía, radios, cabecera y pie. Consérvalo. No abras una dirección nueva si el usuario no la pidió.
3. Cambia primero la estructura (qué se ve, en qué orden, qué se puede pulsar). El adorno va después.

## Jerarquía y UX

- Una sola idea por bloque. El título dice qué es; el texto dice para quién o qué pasa; el control dice qué ocurre al usarlo.
- La acción principal es la que el visitante haría de verdad. Una segunda acción puede existir, pero no compite en peso.
- Separa intenciones distintas. Quien busca un servicio no debe caer en un formulario de empleo, y al revés.
- No numeres bloques (01, 02, 03) si el orden no aporta información.
- No repitas el mismo llamado a la acción con las mismas palabras en dos bloques seguidos.
- Un hueco vacío entre dos elementos no es diseño. Ocupa ese espacio con navegación o iguala el color al bloque de al lado.
- No inventes cifras, testimonios ni sellos. Si un dato no está en el contenido, no lo pongas.

## Aspecto

- Gasta el riesgo visual en un solo gesto (una foto que corta el bloque, una lista en vez de tarjetas iguales, un dato en grande). El resto se queda quieto.
- Evita el aspecto de plantilla: tres columnas idénticas, iconos sueltos sin función, degradados genéricos y un segundo bloque oscuro solo para “dar contraste”.
- El contraste del texto sobre el fondo tiene que leerse. Un control de icono lleva nombre visible o un texto solo para lectores de pantalla.
- Las imágenes de contenido llevan texto alternativo. Si la imagen solo repite el título de al lado, el alt puede ir vacío.

## Responsive

- Comprueba el escritorio y un ancho de móvil cercano a 390px.
- En móvil, los controles se apilan y siguen siendo fáciles de pulsar. Nada imprescindible queda tapado por una barra fija.
- Respeta `prefers-reduced-motion`: no dependas de una animación para entender la página.

## En este repositorio

La cabecera, el pie y los bloques compartidos viven en `includes/`. Cada página es un PHP en la raíz del proyecto.

Los estilos de Tailwind salen de `css/input.css` y se compilan a `css/styles.css`. Si cambias clases, recompila antes de dar la página por vista. El detalle está en la skill `css`.

No des por bueno un cambio de interfaz sin mirarlo en el navegador: recorre la sección tocada, pulsa la acción principal y revisa el móvil.
