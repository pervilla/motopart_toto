# Changelog

Todas las modificaciones relevantes del tema `motopart-toto` y del plugin `motopart-core`.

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
