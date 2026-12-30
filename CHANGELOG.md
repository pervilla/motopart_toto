# Changelog

Todas las modificaciones relevantes del tema `motopart-toto` y del plugin `motopart-core`.

## [Tema 1.5.2] — 2026-12-30

### Corregido
- **Imágenes de producto sin recortes:** las fotos de las motos Yamaha tienen proporciones distintas (cuadradas, 3:2, etc.) y los tamaños `motopart-card` / `motopart-wide` las recortaban. Las tarjetas y la ficha ahora usan versiones proporcionales sin recorte (`medium_large`, `large` o la original), con `object-fit: contain` y fondo de panel suave.
- **Tarjetas del catálogo:** recuadro 4:3 con la moto completa centrada y espacio para las etiquetas de cilindrada y categoría.
- **Ficha de moto:** imagen principal 4:3 sin cortes (también al cambiar de color) y galería 16:9 con la foto completa.
- **Tarjetas de color:** usan la imagen sin recortar al cambiar de color en la ficha.

## [Tema 1.5.1] · [Plugin 1.5.1] — 2026-12-29

### Cambiado
- **«Personalización» oculta por defecto:** se retiró del menú principal, del menú lateral y del pie de página mientras el cliente no cuente con personal para ese servicio. Se añadió el ajuste **Mostrar «Personalización» en el menú** en `Motopart Toto → Configuración general → Secciones visibles del Home` (desactivado por defecto) para reactivarlo cuando lo necesiten.
- En la base de datos local también se desactivó la sección **«Personaliza tu Yamaha»** del Home (`show_personalizacion = 0`). La página `/personalizacion/` sigue publicada para reactivarla fácilmente.

## [Plugin 1.5.0] — 2026-12-29

### Añadido
- **Panel «Catálogo Yamaha»** en `Motopart Toto → Catálogo Yamaha`: botón **«Revisar novedades de Yamaha»** que escanea el catálogo de Yamaha sin modificar el sitio y muestra:
  - Modelos nuevos con categoría, precio USD, contenido y botón **«Importar seleccionados»** (ficha completa con imágenes).
  - Cambios de precio con precio actual, precio Yamaha y diferencia, y botón **«Aplicar precios seleccionados»** (solo actualiza el precio; no pisa textos, specs, colores ni imágenes).
  - Posibles modelos descontinuados (solo aviso) y fichas no disponibles en Yamaha.
- **Modos seguros por WP-CLI:** `wp motopart sync-yamaha --new-only` y `--prices-only`, ambos compatibles con `--dry-run`, `--only`, `--limit`, `--skip-media` y `--cache-dir`.
- El resultado de la revisión se guarda en un transient de 2 horas y el panel muestra un resumen de la última revisión.

### Notas
- La reimportación completa (`wp motopart sync-yamaha` sin opciones) sigue disponible para soporte y sobrescribe la ficha completa de todos los modelos; no está expuesta como botón en el panel.

## [Tema 1.5.0] · [Plugin 1.4.0] — 2026-12-29

### Añadido
- **Catálogo Yamaha de motos:** sincronización con `yamaha-motor.com.pe` mediante `wp motopart sync-yamaha` (incluida en `includes/yamaha-sync.php`). Importa categorías, modelos, precio en USD, descripción, características, especificaciones, colores con imagen y galería. Admite `--dry-run`, `--skip-media`, `--only=<ids>`, `--limit=<n>` y `--cache-dir=<ruta>`.
- **Categorías oficiales:** Scooter, Street, Todo Terreno, MT Series, Super Sport, Super Touring y Cross / Enduro, en el mismo orden que el menú de Yamaha. Se eliminaron los segmentos antiguos (Urbana, Sport, Naked, Doble propósito).
- **Precio en USD:** nuevo campo `precio_usd` (decimal) en la ficha de motocicleta, helpers `motopart_moto_price_usd()` / `motopart_format_price_usd()` y visualización `US$ 7,699` en tarjetas, ficha y administración. No se guardan precios en soles ni TCR.
- **Orden del catálogo:** el archivo de motocicletas y los filtros respetan el orden de Yamaha.

### Notas
- El catálogo local quedó con 30 motocicletas (la ficha de YZF-R1 en Yamaha devuelve «contenido no disponible» y se omite).
- La sincronización completa sustituye textos, especificaciones, colores, galería e imagen principal de cada modelo; el precio se guarda como número para permitir actualizaciones futuras.

## [Tema 1.4.0] — 2026-12-29

### Cambiado
- **WhatsApp único:** se retiraron los botones e iconos de WhatsApp repartidos por el sitio (cabecera, rail, menú móvil, footer, hero, tarjetas, páginas y fichas). Ahora hay un solo **botón flotante** abajo a la derecha (`wa-fab`), visible en todo el sitio y oculto si no hay número configurado. Los CTA pasan a enlazar al cotizador, catálogo o contacto según contexto.
- **Tipografía de marca:** se adoptó la dupla de Yamaha Motor Perú: **Estricta** (títulos, autohospedada en `assets/fonts/`) y **Roboto** (texto, precios y UI, desde Google Fonts). Se actualizaron tokens `--font-head` / `--font-body`, `theme.json`, `editor.css` y la carga de fuentes; se precargan los pesos bold y black de Estricta.

### Corregido
- **Botón secundario del hero:** recuperó contraste sobre el vídeo (texto y borde claros) tras dejar de usar el estilo verde de WhatsApp.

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
