# Changelog

Todas las modificaciones relevantes del tema `motopart-toto` y del plugin `motopart-core`.

## [Tema 1.3.0] — 2026-12-12

### Añadido
- **Pase de movimiento «premium sutil»:** reveals al hacer scroll (opacidad + `translateY`, 550 ms `ease-out`, *stagger* de 60 ms), entrada cinética del hero y parallax leve del vídeo/foto. Tokens `--ease-out`, `--ease-in-out`, `--dur-*`.
- **Contenido de muestra** reproducible con `scripts/seed-sample-content.php`: promociones, proyectos (personalización e institucional), eventos y publicaciones sociales. Sin precios ni cifras inventadas.

### Corregido
- **Categorías vacías:** `template-parts/cards/categoria.php` no recibía el término (WordPress pasa los argumentos en `$args`). Ahora se muestran las tarjetas de segmento.
- **Contraste en modo claro:** nombres de categoría, valores de especificaciones, nombre de color, panel institucional, meta/FAQ/fuel/blockquote pasan a `var(--text)` o texto claro sobre fondo oscuro. Detector y medición de contraste en **0**.

### Notas
- Todo el movimiento respeta `prefers-reduced-motion` (contenido visible, sin animación).
- El vídeo del hero es provisional; se reemplazará por la versión final optimizada.

## [Tema 1.2.0] · [Plugin 1.3.0] — 2026-12-12

### Cambiado
- **Paleta:** la Opción A (corporativo claro, azul `#26348C` + rojo `#E50F17` sobre blanco) pasa a ser la **paleta predeterminada**. El tema grafito/rojo queda como opción legada (`?paleta=actual`).
- **Sistema de tokens:** `main.css` ahora usa variables semánticas para color, radio y escala tipográfica (`--fs-*`). Los ~40 colores literales se migraron a tokens; halos y scrims usan `color-mix()` para recolorearse con la paleta activa.
- `theme.json` y `editor.css` alineados al modo claro (fondo blanco, azul corporativo).
- `paletas.css`, `cotizador.css` y `editor.css` sin literales sueltos de color/tamaño.

### Corregido
- **Hero:** el *scrim* usaba `var(--canvas)`, que en modo claro es blanco y dejaba el título blanco ilegible. Se añadió `--scrim-ink` fijo (oscuro) para el hero con vídeo.
- **Drawer móvil:** `Escape` ahora se escucha a nivel de `document`; se aísla el fondo con `inert`; el foco se restaura en el orden correcto.
- **Selector de color:** anuncia el cambio con `role="status"` y actualiza el `alt` de la imagen.
- **Calculadora de combustible:** actualización con *debounce* (120 ms) y `aria-atomic` para no saturar `aria-live`; botones de modo agrupados con `role="group"`.
- **Vídeo del hero:** se quitó `autoplay`/`preload="metadata"` del HTML para evitar doble descarga; el JS controla la reproducción (respeta `prefers-reduced-motion` y `saveData`).

### Añadido
- **Versionado y documentación de diseño:** `PRODUCT.md`, `DESIGN.md` y `.impeccable/design.json` (Impeccable).
- Detector de diseño Impeccable en **0 hallazgos** sobre el tema.

### Notas de actualización
- El *bump* del plugin a 1.3.0 dispara `motopart_core_maybe_upgrade()` en el próximo acceso al panel y crea la página **“Cotiza tu Yamaha”** (`/cotiza/`) si no existía.
- Las versiones de assets usan `filemtime()`, así que los cambios de CSS/JS no requieren limpiar caché manualmente.
