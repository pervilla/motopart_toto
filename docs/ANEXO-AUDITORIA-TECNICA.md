# Anexo técnico: auditoría completa del tema y del plugin

> Documento de evidencia. El resumen priorizado está en `docs/ANALISIS-PRIMER-AVANCE-Y-FEEDBACK.md`.
> Auditoría estática, sin instancia de WordPress ni navegador.

---

# Auditoría técnica — Motopart Toto (tema `motopart-toto` + plugin `motopart-core`)

**Fecha:** 2026-11-28  
**Alcance:** auditoría estática del tema y del plugin en `E:\DESARROLLO\motopart_toto` (sin git, sin instalación de WordPress, sin base de datos y sin servidores).  
**Marco:** criterios de [Modern Web Guidance de Chrome](https://developer.chrome.com/docs/modern-web-guidance/guides) (accesibilidad, HTML semántico, CSS moderno, rendimiento, formularios y motion), WCAG 2.2 AA y buenas prácticas de WordPress.

## 0. Método y límites

- Revisados 51 archivos PHP del tema (178.757 bytes) y 9 del plugin (67.983 bytes), `assets/css/main.css` (3.236 líneas, 57.472 bytes; 9.389 bytes gzip), `assets/js/main.js` (350 líneas, 9.929 bytes; 2.671 bytes gzip) y `theme.json`.
- Contrastes calculados con la fórmula de luminancia relativa WCAG 2.x sobre sRGB (ver §2), no estimados “a ojo”.
- No se pudo verificar el estado de la base de datos: configuración de WhatsApp/teléfono, menús asignados, idioma del sitio, portada, contenido publicado ni la biblioteca de medios. Los hallazgos condicionados a configuración se indican expresamente.
- No se ejecutó Lighthouse/CrUX ni un lector de pantalla. “LCP probable” es un análisis de ruta crítica, no una medición de campo.
- No se modificó ningún archivo del tema ni del plugin.

---

## 1. Hallazgos priorizados

Severidad: **Bloqueante** = impide la conversión principal o incumple AA de forma generalizada; **Alta** = fallo AA claro o impacto relevante de rendimiento/escala; **Media** = deuda importante; **Baja** = pulido o mejora incremental.

| ID | Severidad | Área | Hallazgo | Evidencia | Corrección propuesta |
|---|---|---|---|---|---|
| BLOQ-01 | **Bloqueante** (condicional) | Conversión / Funcional | Todos los CTA de WhatsApp usan `motopart_whatsapp_link()`. Si `whatsapp` está vacío —valor por defecto del plugin— la URL es `https://wa.me/` sin número; los botones se siguen renderizando y el visitante no llega a ningún contacto. El aviso de “configuración pendiente” solo lo ven editores; el público ve CTAs muertos. | [helpers.php:32](<../wp-content/plugins/motopart-core/includes/helpers.php#L32>) · [helpers.php:167-190](<../wp-content/plugins/motopart-core/includes/helpers.php#L167-L190>) · [header.php:15](<../wp-content/themes/motopart-toto/header.php#L15>) · [page-contacto.php:78-80](<../wp-content/themes/motopart-toto/page-contacto.php#L78-L80>) | Validar el número en `sanitize_settings` (solo dígitos, longitud E.164) y, si falta, no renderizar los CTA `wa.me` (o sustituirlos por `tel:`/página de contacto) + aviso en admin. Añadir un test de aceptación: todo `href` que contenga `wa.me` debe contener un número. |
| A11Y-01 | **Alta** | Accesibilidad | En `<640px`, `.header__wa span { display:none }` oculta el único texto del enlace; el SVG es `aria-hidden="true"` y el `<a>` no tiene `aria-label`. El enlace de WhatsApp del header queda sin nombre accesible en móvil (WCAG 4.1.2 / 2.4.4). | [header.php:61-64](<../wp-content/themes/motopart-toto/header.php#L61-L64>) · [main.css:407-409](<../wp-content/themes/motopart-toto/assets/css/main.css#L407-L409>) | Añadir `aria-label="Escribir por WhatsApp"` al `<a>` (o mantener el texto con `.sr-only` en lugar de `display:none`). Verificar el nombre accesible con Accessibility Tree. |
| A11Y-02 | **Alta** | Accesibilidad | El rojo de marca se usa como color de texto pequeño: `.eyebrow` (`#E60012`, 0.68 rem/700) sobre `#0B0C10` da **4.07:1** y sobre `#121316` **3.87:1**; sobre el tinte rojo del `page-hero` baja a **3.86:1**. No alcanza 4.5:1 para texto normal. `.link-arrow:hover` y los títulos de tarjeta en hover usan el mismo rojo (3.87:1 sobre panel). | [main.css:902-913](<../wp-content/themes/motopart-toto/assets/css/main.css#L902-L913>) · [main.css:253-255](<../wp-content/themes/motopart-toto/assets/css/main.css#L253-L255>) · [main.css:1707-1710](<../wp-content/themes/motopart-toto/assets/css/main.css#L1707-L1710>) · [main.css:2029-2033](<../wp-content/themes/motopart-toto/assets/css/main.css#L2029-L2033>) | Crear un token de “rojo para texto” más claro (p. ej. `--red-ink: #FF5A66`, que da 6.43:1 sobre canvas y 6.11:1 sobre panel) y usarlo en `.eyebrow`, hovers de texto y enlaces. Reservar `#E60012` para fondos, iconos y bordes. |
| A11Y-03 | **Media** | Accesibilidad | El hover del botón primario aclara el fondo a `--red-hover: #FF1A2A`; el texto blanco baja a **3.87:1** y falla AA para texto normal (el botón es 0.78 rem/700, no “texto grande”). El estado normal (blanco sobre `#E60012`) pasa con 4.80:1, muy justo. | [main.css:17](<../wp-content/themes/motopart-toto/assets/css/main.css#L17>) · [main.css:191-200](<../wp-content/themes/motopart-toto/assets/css/main.css#L191-L200>) | Oscurecer el hover (p. ej. `#C40010`: blanco = **6.26:1**) en vez de aclararlo, o mantener `#E60012` y añadir un cambio de sombra/borde. |
| A11Y-04 | **Alta** | Formularios / Accesibilidad | Los campos no tienen un límite perceptible: borde `#323743` sobre `#0E0F13/#121316` = **1.56:1** (WCAG 1.4.11 pide 3:1 para el límite necesario del control). Además, la regla global `input:focus, textarea:focus, select:focus { outline:none; border-color:#fff }` sustituye el foco por un cambio de borde de 1 px, insuficiente para WCAG 2.2 2.4.11 (área mínima ~2 px de perímetro). | [main.css:2825-2846](<../wp-content/themes/motopart-toto/assets/css/main.css#L2825-L2846>) · [main.css:2454-2458](<../wp-content/themes/motopart-toto/assets/css/main.css#L2454-L2458>) | Borde de campo `#5F6775` (3.26:1 sobre panel) o fondo más claro; no anular `outline` en `:focus-visible`; usar `outline: 2px solid var(--white); outline-offset: 2px` también en inputs/selects. |
| A11Y-05 | **Alta** | Accesibilidad | Drawer móvil manual: (a) el listener de `Escape` está en `drawer`, no en `document`, por lo que deja de funcionar si el foco sale del panel (p. ej. clic en zona no enfocable); (b) `closeDrawer()` pone `aria-hidden="true"` **antes** de devolver el foco, con el foco aún dentro del subárbol oculto; (c) no se usa `inert` en el resto de la página; (d) el overlay es un `div` sin semántica ni teclado. | [header.php:126-128](<../wp-content/themes/motopart-toto/header.php#L126-L128>) · [main.js:35-51](<../wp-content/themes/motopart-toto/assets/js/main.js#L35-L51>) · [main.js:68-70](<../wp-content/themes/motopart-toto/assets/js/main.js#L68-L70>) · [main.css:55-57](<../wp-content/themes/motopart-toto/assets/css/main.css#L55-L57>) | Preferible: `<dialog>` nativo con `showModal()` (foco, Escape, `inert` y `::backdrop` gratis). Corrección mínima: `document.addEventListener('keydown', …)`, devolver foco antes de `aria-hidden`, marcar `inert` en `header/main/footer` al abrir, y cerrar al cambiar a ≥1200 px. |
| A11Y-06 | **Media** | Accesibilidad | El enlace de salto existe y es el primer elemento, pero `<main id="contenido">` no es enfocable: tras activarlo, el foco no se mueve de forma fiable al contenido (Chrome mueve el “sequential focus starting point”, no `document.activeElement`). Tampoco hay `scroll-margin-top` para el header sticky de 72 px. | [header.php:28](<../wp-content/themes/motopart-toto/header.php#L28>) · [front-page.php:14](<../wp-content/themes/motopart-toto/front-page.php#L14>) · [main.css:133-149](<../wp-content/themes/motopart-toto/assets/css/main.css#L133-L149>) · [main.css:27](<../wp-content/themes/motopart-toto/assets/css/main.css#L27>) | Añadir `tabindex="-1"` a `<main id="contenido">` y `scroll-margin-top: calc(var(--header-h) + 1rem)`; opcionalmente enfocar `main` en el click del skip link. |
| A11Y-07 | **Media** | Accesibilidad / Semántica | Saltos de nivel de encabezado en los archivos: `h1` de la página seguido directamente de `h3` en las tarjetas, sin `h2` intermedio. Ocurre en catálogo de motocicletas y archivo de proyectos. | [archive-motocicleta.php:24](<../wp-content/themes/motopart-toto/archive-motocicleta.php#L24>) · [motocicleta.php:52](<../wp-content/themes/motopart-toto/template-parts/cards/motocicleta.php#L52>) · [archive-proyecto.php:30](<../wp-content/themes/motopart-toto/archive-proyecto.php#L30>) · [proyecto.php:33](<../wp-content/themes/motopart-toto/template-parts/cards/proyecto.php#L33>) | Añadir un `h2` (visible o `.sr-only`) para el grid (“Modelos disponibles”, “Proyectos”) antes de las tarjetas, o parametrizar el nivel del título de tarjeta según contexto. |
| A11Y-08 | **Media** | Accesibilidad | Galería de colores: los botones actualizan `aria-pressed`, la imagen y el texto “Color: X”, pero no hay región viva ni actualización del `alt`; un usuario de lector de pantalla no recibe confirmación del cambio de color (el `<strong data-color-name>` cambia en silencio). | [single-motocicleta.php:60-70](<../wp-content/themes/motopart-toto/single-motocicleta.php#L60-L70>) · [main.js:159-188](<../wp-content/themes/motopart-toto/assets/js/main.js#L159-L188>) | Añadir un `role="status"`/`aria-live="polite"` junto al nombre del color (o `aria-live` en un `<output>`) y actualizar `alt` de la imagen principal con modelo + color. |
| A11Y-09 | **Media** | Accesibilidad | Calculadora: el contenedor de resultados tiene `aria-live="polite"` (bien), pero anuncia los cinco resultados en cada pulsación, se rellena en `update()` al cargar y no tiene `aria-atomic`; los botones “Distancia/Tiempo” no están dentro de un `fieldset/legend` ni de un grupo etiquetado; los resultados son `<strong>`, no `<output>`. | [template-tags.php:434-440](<../wp-content/themes/motopart-toto/inc/template-tags.php#L434-L440>) · [template-tags.php:473-478](<../wp-content/themes/motopart-toto/inc/template-tags.php#L473-L478>) · [template-tags.php:348](<../wp-content/themes/motopart-toto/inc/template-tags.php#L348>) · [main.js:308-311](<../wp-content/themes/motopart-toto/assets/js/main.js#L308-L311>) | `fieldset`/`legend` para el modo; `role="status"` + `aria-atomic="true"` en un resumen breve; `<output>` con `for`; debounce (150–250 ms) o anunciar solo al cambiar de modo/terminar de escribir; `inputmode="decimal"` en los numéricos. |
| A11Y-10 | **Media** | Accesibilidad / Motion | El vídeo hero arranca con `autoplay` en el HTML. El JS lo pausa si `prefers-reduced-motion` o `saveData` ([main.js:96-140](<../wp-content/themes/motopart-toto/assets/js/main.js#L96-L140>)), pero solo después de que el navegador ya empezó a descargar/reproducir; no hay control visible de pausa (WCAG 2.2.2 para contenido en movimiento de más de 5 s). El CSS de movimiento reducido es una única media query global ([main.css:3193-3216](<../wp-content/themes/motopart-toto/assets/css/main.css#L3193-L3216>)), correcta para transiciones, pero no evita el `autoplay` inicial ni el `scale` de galerías. | [hero.php:38-51](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L38-L51>) · [main.js:96-140](<../wp-content/themes/motopart-toto/assets/js/main.js#L96-L140>) · [main.css:3193-3216](<../wp-content/themes/motopart-toto/assets/css/main.css#L3193-L3216>) | Quitar `autoplay` del HTML; decidir en JS (antes de asignar `src`/`play()`) según `prefers-reduced-motion`, `saveData` y visibilidad; añadir botón “Pausar animación” o usar solo póster por defecto. En CSS, neutralizar también los `transform` de hover. |
| A11Y-11 | **Baja** | Accesibilidad móvil | Objetivos táctiles por debajo de 44–48 px recomendados: `.btn` ≈ 41 px de alto; `.btn--sm` ≈ 34 px; `.drawer__close` 42×42 px; `.fuel-tab` ≈ 24 px. Cumplen el mínimo AA de 24×24 de WCAG 2.5.8, pero no la recomendación móvil de 44–48 px. | [main.css:162-179](<../wp-content/themes/motopart-toto/assets/css/main.css#L162-L179>) · [main.css:226-229](<../wp-content/themes/motopart-toto/assets/css/main.css#L226-L229>) · [main.css:641-651](<../wp-content/themes/motopart-toto/assets/css/main.css#L641-L651>) · [main.css:2469-2480](<../wp-content/themes/motopart-toto/assets/css/main.css#L2469-L2480>) | `min-height: 44px` (48 px en móvil) para `.btn`, `.btn--sm` y `.fuel-tab`; ampliar el área táctil con padding o pseudo-elemento sin agrandar el diseño. |
| PERF-01 | **Alta** | Rendimiento / LCP | El vídeo hero se declara con `autoplay` y `preload="metadata"`; el navegador empieza a descargarlo antes de que el JS diferido elija la fuente móvil. Después `setSourceForViewport()` cambia `src` y llama `video.load()`, lo que puede reiniciar la descarga. No hay `preload="none"`, ni `fetchpriority` para el póster, ni fuente WebM/AV1. El MP4 de referencia pesa 1,2 MB (`assets-provided/hero-yzf-r25.mp4`). | [hero.php:38-51](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L38-L51>) · [main.js:100-119](<../wp-content/themes/motopart-toto/assets/js/main.js#L100-L119>) · [main.js:142-157](<../wp-content/themes/motopart-toto/assets/js/main.js#L142-L157>) | No poner `src` ni `autoplay` en el HTML: elegir fuente y `play()` en JS tras `prefers-reduced-motion`/`saveData`/`IntersectionObserver`. Mientras tanto, póster como `<img>` LCP con `fetchpriority="high"` y `srcset`; `preload="none"` en el vídeo; ofrecer WebM/AV1 y comprimir a ~1–2 Mbps. |
| PERF-02 | **Alta** (condicional a escala) | Rendimiento / Escalabilidad | Seis consultas usan `posts_per_page => -1` y luego filtran/ordenan en PHP: motos, promociones, promociones pasadas, eventos, proyectos y relacionadas. En portada se ejecutan varias; en el archivo de promociones se consultan todas las promociones dos veces. `motopart_sort_by_order()` además hace `get_post_meta()` dentro del comparador (`O(n log n)` llamadas). | [template-tags.php:606](<../wp-content/themes/motopart-toto/inc/template-tags.php#L606>) · [template-tags.php:649](<../wp-content/themes/motopart-toto/inc/template-tags.php#L649>) · [template-tags.php:683](<../wp-content/themes/motopart-toto/inc/template-tags.php#L683>) · [template-tags.php:714](<../wp-content/themes/motopart-toto/inc/template-tags.php#L714>) · [template-tags.php:774](<../wp-content/themes/motopart-toto/inc/template-tags.php#L774>) · [template-tags.php:831](<../wp-content/themes/motopart-toto/inc/template-tags.php#L831>) · [template-tags.php:573-591](<../wp-content/themes/motopart-toto/inc/template-tags.php#L573-L591>) | Limitar en SQL (`posts_per_page` = límite + 1), usar `meta_query`/`tax_query` para destacados y fechas, `no_found_rows => true`, `update_post_meta_cache => true` y ordenar por `meta_value_num`/`menu_order` en la consulta. Para promociones, filtrar por `fecha_inicio`/`fecha_fin` en SQL y cachear el resultado con transient invalidado al guardar. |
| PERF-03 | **Media** | Rendimiento | Google Fonts carga 2 familias y 8 pesos (Inter 400/500/600/700 + Montserrat 600/700/800/900) como CSS externo render-blocking; el CSS de Inter 500 y Montserrat 900 no se usa en `main.css` (0 usos de `font-weight: 500/900`). No hay `preload` de woff2, ni `size-adjust`/`ascent-override` para el fallback, ni auto-hospedaje. | [enqueue.php:29-33](<../wp-content/themes/motopart-toto/inc/enqueue.php#L29-L33>) · [enqueue.php:56-70](<../wp-content/themes/motopart-toto/inc/enqueue.php#L56-L70>) | Reducir a los pesos usados (Inter 400/600/700; Montserrat 600/700/800), auto-hospedar/subconjuntar y precargar los woff2 críticos; definir un `@font-face` de fallback con métricas ajustadas. Considerar `font-display: swap` ya presente en la URL. |
| PERF-04 | **Media** | Rendimiento / Imágenes | No hay `fetchpriority` ni `rel=preload` en el proyecto. El póster se declara 1920×1080 pero el archivo real es 1200×899; el logo se sirve a tamaño completo (447×447, 24,8 KB) para mostrarse a 44×44; las tarjetas usan `<img>` con un único `motopart-card` 720×460 sin `srcset/sizes`; el póster del hero no usa `srcset`. | [hero.php:53](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L53>) · [header.php:34](<../wp-content/themes/motopart-toto/header.php#L34>) · [template-tags.php:105-120](<../wp-content/themes/motopart-toto/inc/template-tags.php#L105-L120>) · [motocicleta.php:29](<../wp-content/themes/motopart-toto/template-parts/cards/motocicleta.php#L29>) | Usar `wp_get_attachment_image()` con `sizes`/`srcset` también en tarjetas; `fetchpriority="high"` solo en la imagen LCP; servir logo en 96×96/192×192; corregir las dimensiones intrínsecas del póster (1200×899) o regenerar a 16:9. |
| PERF-05 | **Baja** | Rendimiento / CSS | Un único `main.css` render-blocking para todas las plantillas (3.236 líneas, 386 selectores, 8 media queries, 5 `!important`). Pesa 57.472 B sin comprimir, pero solo 9.389 B gzip: el problema no es el peso de transferencia sino que bloquea el render y contiene CSS de plantillas que no se usan en cada página. | [enqueue.php:35-40](<../wp-content/themes/motopart-toto/inc/enqueue.php#L35-L40>) | Extraer CSS crítico del above-the-fold (hero/header) e inline; cargar el resto con `media="print" onload` o `rel=preload` + `onload`; dividir por plantilla si el proyecto crece. No es prioritario frente a fuentes/vídeo. |
| HTML-01 | **Media** | HTML / JS | El drawer se implementa con `<div class="drawer">` + `<div role="dialog" aria-modal="true">` y ~80 líneas de JS para foco, Escape y bloqueo de scroll. Es una reimplementación parcial de lo que `<dialog>` ya resuelve de forma nativa (foco, `inert` del fondo, Escape, `::backdrop`, top layer). | [header.php:126-128](<../wp-content/themes/motopart-toto/header.php#L126-L128>) · [main.js:15-94](<../wp-content/themes/motopart-toto/assets/js/main.js#L15-L94>) | Migrar a `<dialog id="mobile-drawer">` + `showModal()`/`close()`; usar `commandfor`/`command="show-modal"` (invoker commands) y `closedby="any"` cuando el soporte lo permita; eliminar el overlay y el trap manual. Mantener un fallback para navegadores sin `dialog` si el público lo exige. |
| HTML-02 | **Media** | CSS moderno | No hay `color-scheme: dark` ni `<meta name="color-scheme">`. En un sitio dark-first, los controles nativos (`<select>` de la calculadora, número, scrollbars, autofill) pueden renderizarse en modo claro y romper la coherencia; además no se declara `theme-color`. | [main.css:6-30](<../wp-content/themes/motopart-toto/assets/css/main.css#L6-L30>) · [main.css:2443-2452](<../wp-content/themes/motopart-toto/assets/css/main.css#L2443-L2452>) · [header.php:20-24](<../wp-content/themes/motopart-toto/header.php#L20-L24>) | `:root { color-scheme: dark; }` + `<meta name="color-scheme" content="dark">` + `<meta name="theme-color" content="#0B0C10">`; `accent-color: var(--red)` para checkbox/radio futuros. |
| HTML-03 | **Baja** | CSS moderno | No se usan `@container`, `:has()`, `@layer`, `@property`, `dvh/svh`, `prefers-contrast`/`forced-colors` ni `scrollbar-gutter`; sí se usan `clamp()`, `aspect-ratio`, `text-wrap: balance` y `:focus-visible`. El layout se basa en media queries de viewport. | [main.css:729](<../wp-content/themes/motopart-toto/assets/css/main.css#L729>) · [main.css:795-801](<../wp-content/themes/motopart-toto/assets/css/main.css#L795-L801>) · [main.css:730](<../wp-content/themes/motopart-toto/assets/css/main.css#L730>) · [main.css:3056](<../wp-content/themes/motopart-toto/assets/css/main.css#L3056>) | Adoptar de forma incremental: `@layer` (base/componentes/utilidades), `@container` para tarjetas, `:has()` para estados de formulario y drawer, `dvh` en hero, propiedades lógicas, `@property` para animar custom properties y `@media (forced-colors: active)` para iconos/bordes. |
| HTML-04 | **Media** | CSS / Layout | `body { overflow-x: hidden }` convierte el body en contenedor de scroll en varios navegadores y puede romper `position: sticky` del header; además oculta desbordes reales. El hero usa `vh` (`76vh`, `min(92vh, 900px)`), que salta con la barra de URL móvil. | [main.css:52](<../wp-content/themes/motopart-toto/assets/css/main.css#L52>) · [main.css:287-295](<../wp-content/themes/motopart-toto/assets/css/main.css#L287-L295>) · [main.css:730](<../wp-content/themes/motopart-toto/assets/css/main.css#L730>) · [main.css:3056](<../wp-content/themes/motopart-toto/assets/css/main.css#L3056>) | Sustituir `overflow-x: hidden` por `overflow-x: clip` (o corregir los elementos que desbordan) y usar `min(92dvh, 900px)`/`76svh`; añadir `scrollbar-gutter: stable` al abrir drawer. |
| HTML-05 | **Baja** | HTML / Semántica | La navegación principal se renderiza tres veces (`wp_nav_menu` en header, rail y drawer con el mismo `theme_location`), pero `.primary-nav` está en `display:none` y ninguna media query lo vuelve a mostrar; es marcado y CSS muertos (el menú de escritorio real es el rail ≥1200 px). | [header.php:46-58](<../wp-content/themes/motopart-toto/header.php#L46-L58>) · [header.php:92-105](<../wp-content/themes/motopart-toto/header.php#L92-L105>) · [header.php:137-149](<../wp-content/themes/motopart-toto/header.php#L137-L149>) · [main.css:345-346](<../wp-content/themes/motopart-toto/assets/css/main.css#L345-L346>) | Eliminar el `<nav class="primary-nav">` y su CSS, o mostrar ese menú en el rango 768–1199 px en lugar del drawer; si se mantienen las tres copias, fijar `menu_id` únicos para evitar HTML duplicado. |
| FORM-01 | **Alta** | Producto / Formularios | No hay formulario de contacto ni de cotización en el frontend. La página de contacto y la sección del home solo ofrecen enlaces `tel:`, `mailto:` y WhatsApp; no hay ningún `<form>` escrito en las plantillas del tema (el único literal está en el admin, `options.php`) y el único formulario frontend es el de búsqueda, que solo aparece en la página de resultados. El documento de Fase 2 lo confirma como no implementado. | [page-contacto.php:83-99](<../wp-content/themes/motopart-toto/page-contacto.php#L83-L99>) · [contacto.php:33-39](<../wp-content/themes/motopart-toto/template-parts/home/contacto.php#L33-L39>) · [search.php:19](<../wp-content/themes/motopart-toto/search.php#L19>) · [settings.php:503](<../wp-content/plugins/motopart-core/includes/settings.php#L503>) · [FASE-2-CONSULTAS-Y-COTIZACIONES.md:3](<docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md#L3>) | Implementar el formulario de Fase 2: nombre, email/teléfono, motivo, mensaje, consentimiento de privacidad, honeypot/tiempo mínimo, nonce REST, validación server-side, `wp_mail`/SMTP, estados de éxito/error con `aria-live` y página de gracias. Mientras no exista, mostrar siempre teléfono/email reales y no depender solo de WhatsApp. |
| FORM-02 | **Baja** | UX / Formularios | No hay punto de entrada de búsqueda en header, footer, 404 ni páginas internas; `get_search_form()` solo se renderiza en la página de resultados, después de buscar. | [search.php:19](<../wp-content/themes/motopart-toto/search.php#L19>) · [header.php:60-75](<../wp-content/themes/motopart-toto/header.php#L60-L75>) · [footer.php:141-165](<../wp-content/themes/motopart-toto/footer.php#L141-L165>) | Añadir búsqueda al drawer/footer o al menos al 404 y al catálogo; usar el formulario nativo de WP con `label` visible/sr-only y `role="search"`. |
| WP-01 | **Media** | WordPress / Compatibilidad | `style.css` declara “Requires at least: 6.2”, pero `wp_script_add_data( ..., 'strategy', 'defer' )` solo se aplica desde WordPress 6.3. En 6.2 el script se encola en el footer sin `defer` (el atributo se ignora). | [style.css:8](<../wp-content/themes/motopart-toto/style.css#L8>) · [enqueue.php:42-49](<../wp-content/themes/motopart-toto/inc/enqueue.php#L42-L49>) | Subir el requisito a WP 6.3+ o añadir el `defer` con `script_loader_tag` para 6.2; documentar la versión mínima real. |
| WP-02 | **Baja** | WordPress / i18n | El tema carga el text domain desde `/languages`, pero esa carpeta no existe y no hay ninguna llamada `__()`, `_e()`, `esc_html__()` ni `esc_attr__()` en el tema; `style.css` se declara “translation-ready”. El texto está hardcodeado en español. | [setup.php:16](<../wp-content/themes/motopart-toto/inc/setup.php#L16>) · [style.css:14](<../wp-content/themes/motopart-toto/style.css#L14>) | O se elimina la etiqueta “translation-ready” y `load_theme_textdomain`, o se envuelven las cadenas y se crea `/languages`. Para un sitio solo es-PE, lo primero es más honesto. |
| SEO-01 | **Media** | SEO / Schema | `LocalBusiness` solo incluye `streetAddress` + `addressCountry`; no incluye `addressLocality`, `addressRegion`, `postalCode`, `openingHoursSpecification`, `geo`, `hasMap` ni `priceRange`, aunque el plugin ya guarda `hours` y `maps_url`. | [seo.php:288-328](<../wp-content/themes/motopart-toto/inc/seo.php#L288-L328>) · [helpers.php:35-36](<../wp-content/plugins/motopart-core/includes/helpers.php#L35-L36>) | Completar la dirección por campos separados (o un campo nuevo), generar `openingHoursSpecification` desde `hours`, `hasMap` desde `maps_url` y `geo` si se dispone de coordenadas; validar con Rich Results Test. |
| SEO-02 | **Media** | SEO | Los archivos filtrados (`?segmento=…`, `?categoria=…`) no tienen canonical propio ni `noindex`; el tema no imprime `rel=canonical` para archivos. Un filtro puede generar duplicados indexables. | [setup.php:119-130](<../wp-content/themes/motopart-toto/inc/setup.php#L119-L130>) · [setup.php:138-149](<../wp-content/themes/motopart-toto/inc/setup.php#L138-L149>) · [seo.php:143-197](<../wp-content/themes/motopart-toto/inc/seo.php#L143-L197>) | Añadir `rel=canonical` al archivo base sin filtros y `noindex, follow` en variantes filtradas (o canonical autorreferente si se decide indexarlas); incluir `add_args` en paginación ya existe. |
| SEO-03 | **Baja** | SEO / Idioma | No hay `hreflang` ni `x-default`; `og:locale` usa `get_locale()` y `<html lang>` depende de la configuración de WordPress. Si el sitio se instala en `en_US`, el contenido español queda declarado en inglés. | [header.php:19](<../wp-content/themes/motopart-toto/header.php#L19>) · [seo.php:171](<../wp-content/themes/motopart-toto/inc/seo.php#L171>) | Verificar `Settings → General → Site Language = Español de Perú`; si se añaden versiones, generar `hreflang` y `x-default`. Para un solo idioma, no es un defecto crítico. |
| SEO-04 | **Baja** | SEO / Seguridad | El JSON-LD usa `JSON_UNESCAPED_SLASHES` sin `JSON_HEX_TAG`; si un título/metadato administrable llegara a contener `</script>`, podría cerrar el bloque. El riesgo es bajo (los campos pasan por `sanitize_text_field`), pero es endurecimiento barato. | [seo.php:451](<../wp-content/themes/motopart-toto/inc/seo.php#L451>) | Añadir `JSON_HEX_TAG | JSON_HEX_AMP` a `wp_json_encode()` o usar `esc_url`/`wp_kses` en los valores del schema. |
| UX-01 | **Media** | Contenido / Lógica | Una promoción sin `fecha_inicio`/`fecha_fin` se considera vigente para siempre; un evento sin fecha se considera “próximo” indefinidamente (`empty($fecha) || $fecha >= $today`). | [template-tags.php:552-564](<../wp-content/themes/motopart-toto/inc/template-tags.php#L552-L564>) · [template-tags.php:725-727](<../wp-content/themes/motopart-toto/inc/template-tags.php#L725-L727>) | Exigir fechas en el admin (o un estado “sin fecha” explícito) y definir una caducidad por defecto; mostrar “vigente hasta”/“fecha por confirmar” en lugar de inferir vigencia. |
| UX-02 | **Baja** | UX / Enlaces | Los enlaces legales del footer se abren con `target="_blank"` incluso si son páginas internas de privacidad/términos; el cambio de contexto no se avisa. | [footer.php:155-163](<../wp-content/themes/motopart-toto/footer.php#L155-L163>) | Quitar `target="_blank"` para enlaces internos; si se mantiene, añadir aviso textual o icono con nombre accesible. |
| UX-03 | **Baja** | Accesibilidad / Semántica | El `<section class="hero" aria-labelledby="hero-title">` referencia un `id` que solo existe si `hero_title` no está vacío; si se vacía la opción, no hay `h1` en la portada y el `aria-labelledby` queda roto. | [hero.php:35](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L35>) · [hero.php:69-71](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L69-L71>) · [front-page.php:15](<../wp-content/themes/motopart-toto/front-page.php#L15>) | Forzar un `h1` de respaldo (título del sitio) y condicionar `aria-labelledby` a que exista el `id`; validar en el admin que `hero_title` no quede vacío. |

### Otros hallazgos menores (no incluidos en la tabla)

- **`theme-color` ausente** en `<head>` ([header.php:20-24](<../wp-content/themes/motopart-toto/header.php#L20-L24)): añadir `#0B0C10` para la barra del navegador móvil.
- **Favicon**: no se declara `site_icon` ni `<link rel="icon">`; WordPress lo genera si se configura en Apariencia → Personalizar. Verificar.
- **`aria-label` del brand** duplica el nombre visible y anula el texto “Concesionario Yamaha” ([header.php:32](<../wp-content/themes/motopart-toto/header.php#L32>)); el `alt` del logo repite el texto adyacente ([header.php:34](<../wp-content/themes/motopart-toto/header.php#L34>), [footer.php:34](<../wp-content/themes/motopart-toto/footer.php#L34>)). Usar `alt=""` si el logo es decorativo junto al texto.
- **`title="Modelo destacado"` en un `<span>`** no interactivo ([motocicleta.php:43](<../wp-content/themes/motopart-toto/template-parts/cards/motocicleta.php#L43>)): el `sr-only` ya cubre el significado; el `title` es redundante.
- **Fechas sin `<time datetime>`** en eventos/promociones: mejora semántica y de SEO.
- **`theme.json` no desactiva la paleta por defecto** de WordPress (`defaultPalette: false`), por lo que el editor ofrece colores que no pertenecen al sistema; no afecta al frontend, pero invita a inconsistencias.
- **Sin `uninstall.php`** en el plugin: opciones, metadatos y páginas creadas persisten al desinstalar. Es coherente con “los datos sobreviven al tema”, pero debe documentarse como decisión.
- **Sin `README`/`readme.txt` del plugin** ni `Requires Plugins`; la dependencia tema→plugin es por `function_exists()`, correcta, pero el plugin no declara compatibilidad formal.

---

## 2. Contraste calculado (WCAG 2.x)

Fórmula aplicada: para cada canal `c` en sRGB, `c/255`; si `c <= 0.04045`, `c/12.92`; si no, `((c + 0.055)/1.055)^2.4`. Luminancia `L = 0.2126R + 0.7152G + 0.0722B`. Ratio `(L_claro + 0.05) / (L_oscuro + 0.05)`.

Umbrales AA: **4.5:1** texto normal; **3:1** texto grande (≥24 px, o ≥18.66 px en negrita) y componentes/UI no textuales.

| Par | Ratio | AA texto normal (4.5:1) | AA grande/UI (3:1) | Dónde se usa |
|---|---:|---|---|---|
| `#FFFFFF` sobre `#E60012` | **4.80:1** | ✅ Pasa (muy justo) | ✅ | `.btn--primary`, `.badge--red`, paginación actual, `wp-block-button__link` |
| `#E60012` sobre `#0B0C10` | **4.07:1** | ❌ **Falla** | ✅ (solo como UI/grande) | `.eyebrow`, iconos, hovers de texto |
| `#94A3B8` sobre `#121316` | **7.25:1** | ✅ | ✅ | Texto secundario sobre panel |
| `#94A3B8` sobre `#0B0C10` | **7.62:1** | ✅ | ✅ | Texto secundario sobre canvas |
| `#4ADE80` sobre `#121316` | **10.66:1** | ✅ | ✅ | Texto de `.btn--wa` (token real del botón WhatsApp) |
| `#E3E2E8` sobre `#0B0C10` | **15.18:1** | ✅ | ✅ | Texto principal |
| `#FFFFFF` sobre `#FF1A2A` | **3.87:1** | ❌ **Falla** | ✅ | Hover de `.btn--primary` (`--red-hover`) |
| `#E60012` sobre `#121316` | **3.87:1** | ❌ **Falla** | ✅ | Hovers de enlaces/títulos sobre panel |
| `#E60012` sobre `#1A1C22` | **3.55:1** | ❌ **Falla** | ✅ | Hovers sobre panel elevado |
| `#E60012` sobre `#250B10` (tinte del hero) | **3.86:1** | ❌ **Falla** | ✅ | `.eyebrow` sobre `page-hero` con gradiente rojo |
| `#FFB4AA` sobre `#250B10` | **10.90:1** | ✅ | ✅ | `.hero__eyebrow` (usa el token claro) |
| `#C7CDD8` sobre `#0B0C10` | **12.24:1** | ✅ | ✅ | `.hero__subtitle`, `.rich-text` |
| `#94A3B8` sobre `#1A1C22` | **6.64:1** | ✅ | ✅ | Texto secundario sobre panel elevado |

> Nota: las filas con fondo `#250B10` son una composición sintética del tinte rojo del `page-hero` al 12 % sobre el canvas; el gradiente real varía y en la zona más roja el contraste puede ser algo menor. Se incluyen para mostrar el orden de magnitud, no como medición del píxel exacto.

### Botón de WhatsApp: caso específico

El botón no usa `#25D366` como texto: usa `color: #4ADE80` sobre un fondo `rgba(37, 211, 102, 0.12)`. El fondo efectivo depende del contexto:

| Fondo efectivo | Texto | Ratio |
|---|---|---:|
| `#142A20` (12 % de `#25D366` sobre `#121316`) | `#4ADE80` | **8.72:1** ✅ |
| `#0E241A` (12 % sobre `#0B0C10`) | `#4ADE80` | **9.37:1** ✅ |
| `#163D28` (22 % en hover sobre `#121316`) | `#6EE7A0` | **7.85:1** ✅ |
| `#121316` (si se usara el verde de marca como texto) | `#25D366` | **9.37:1** ✅ |

Conclusión: el botón WhatsApp **sí cumple** contraste de texto; el problema no es su color sino que, sin número configurado, el enlace no lleva a ningún contacto (BLOQ-01). El borde `rgba(37,211,102,0.34)` no llega a 3:1, pero el botón se identifica por su texto, así que no se cuenta como fallo de 1.4.11.

### Correcciones de token sugeridas (ratios calculados)

| Token propuesto | Uso | Ratio |
|---|---|---:|
| `--red-ink: #FF5A66` | Texto pequeño y hovers de texto | 6.43:1 sobre canvas; 6.11:1 sobre panel |
| `--red-hover: #C40010` | Fondo del botón primario en hover (texto blanco) | 6.26:1 |
| `--line-strong: #5F6775` | Borde de inputs/controles | 3.26:1 sobre panel; 3.36:1 sobre panel-soft |

No se propone cambiar `--red: #E60012` para fondos/iconos: sigue siendo válido como color de marca y para UI no textual (4.07:1 sobre canvas). El cambio debe ser semántico: **rojo de relleno** vs. **rojo de texto**.

---

## 3. Accesibilidad en detalle

### 3.1 Drawer móvil (`header.php`, `main.js`)

**Lo que está bien**
- Botón de apertura con `aria-controls="mobile-drawer"` y `aria-expanded` que se actualiza ([header.php:71](<../wp-content/themes/motopart-toto/header.php#L71>), [main.js:25-27](<../wp-content/themes/motopart-toto/assets/js/main.js#L25-L27>)).
- `role="dialog"`, `aria-modal="true"`, `aria-label="Menú de navegación"` ([header.php:128](<../wp-content/themes/motopart-toto/header.php#L128>)).
- Foco inicial en el botón de cierre, trampa de `Tab`/`Shift+Tab`, cierre con `Escape`, restauración del foco y bloqueo de scroll ([main.js:29-32](<../wp-content/themes/motopart-toto/assets/js/main.js#L29-L32>), [main.js:68-93](<../wp-content/themes/motopart-toto/assets/js/main.js#L68-L93>), [main.css:55-57](<../wp-content/themes/motopart-toto/assets/css/main.css#L55-L57>)).
- Botón de cierre con texto `sr-only` ([header.php:131-134](<../wp-content/themes/motopart-toto/header.php#L131-L134>)).

**Lo que falla o es frágil**
1. **Escape con ámbito incorrecto.** `drawer.addEventListener('keydown', …)` ([main.js:68](<../wp-content/themes/motopart-toto/assets/js/main.js#L68>)) solo recibe el evento si el foco está dentro. Si el usuario hace clic en el overlay o en una zona no enfocable del panel, el foco puede quedar en `body` y `Escape` no cierra. Mover el listener a `document` y comprobar `drawer.classList.contains('is-open')`.
2. **`aria-hidden` antes de restaurar el foco.** `closeDrawer()` hace `drawer.setAttribute('aria-hidden', 'true')` ([main.js:41](<../wp-content/themes/motopart-toto/assets/js/main.js#L41>)) y recién después `lastFocused.focus()` ([main.js:48-50](<../wp-content/themes/motopart-toto/assets/js/main.js#L48-L50>)). El foco queda temporalmente dentro de un subárbol `aria-hidden`; Chrome puede bloquear la operación o generar una advertencia. Invertir el orden: enfocar el disparador, luego ocultar/marcar `inert`.
3. **Fondo no inerte.** `aria-modal` no impide que algunos lectores de pantalla naveguen fuera del diálogo; añadir `inert` a `header/main/footer` mientras está abierto, o usar `<dialog>` nativo.
4. **Overlay no semántico.** `<div class="drawer__overlay" data-drawer-close>` ([header.php:127](<../wp-content/themes/motopart-toto/header.php#L127>)) no es un botón; el cierre por teclado depende del botón de cierre (existe, así que no es un blocker, pero es deuda).
5. **Sin fallback sin JS.** Si `main.js` falla, el botón no abre nada y el menú móvil queda inaccesible; el CSS no tiene estado `:target` ni `<details>` alternativo.
6. **Sin cierre al cambiar de breakpoint.** Si se abre el drawer y se gira/redimensiona a ≥1200 px, sigue abierto aunque el botón desaparece; añadir `matchMedia('(min-width: 1200px)')` y cerrar.
7. **Scroll lock incompleto en iOS.** `body { overflow:hidden }` no siempre bloquea el scroll en Safari iOS; usar `position: fixed` con restauración de `scrollY`, o `overscroll-behavior: contain` en el panel y `inert`. Además no se compensa el ancho de la scrollbar (salto de layout al abrir).

### 3.2 Foco

- `:focus-visible` global de 2 px blanco ([main.css:110-114](<../wp-content/themes/motopart-toto/assets/css/main.css#L110-L114)) es correcto para enlaces y botones.
- **Inputs**: la regla global anula el outline y solo cambia el borde a blanco de 1 px ([main.css:2841-2846](<../wp-content/themes/motopart-toto/assets/css/main.css#L2841-L2846>)). No cumple 2.4.11 (Focus Appearance) y el borde en reposo tampoco llega a 3:1 ([main.css:2825-2839](<../wp-content/themes/motopart-toto/assets/css/main.css#L2825-L2839>)).
- **Calculadora**: el `outline` rojo de 2 px ([main.css:2454-2458](<../wp-content/themes/motopart-toto/assets/css/main.css#L2454-L2458)) sí tiene 4.07:1 sobre el fondo, pero conviene homogeneizar el color de foco con el resto (blanco) para no mezclar dos lenguajes.
- **Skip link**: visible al foco ([main.css:133-149](<../wp-content/themes/motopart-toto/assets/css/main.css#L133-L149)), pero el destino no es enfocable (ver A11Y-06).

### 3.3 `aria-pressed` y galería de colores

- Galería: `role="group"` con `aria-label="Seleccionar color"` y botones con `aria-pressed` inicial correcto ([single-motocicleta.php:63-65](<../wp-content/themes/motopart-toto/single-motocicleta.php#L63-L65>)). El JS actualiza `aria-pressed` y la clase `is-active` ([main.js:179-186](<../wp-content/themes/motopart-toto/assets/js/main.js#L179-L186>)).
- Falta: el cambio de color no se anuncia (A11Y-08); el `alt` de la imagen no incluye el color; el `aria-pressed` no tiene `aria-controls` que apunte a la imagen.
- Calculadora: `aria-pressed` en los botones de modo es aceptable como “toggle buttons”, pero no es el patrón `tablist/tab` de APG; si se mantiene, envolver en `role="group"` con `aria-labelledby` al texto “Calcular por”.

### 3.4 Calculadora de combustible (`aria-live`)

- `aria-live="polite"` en `.fuel-results` ([template-tags.php:473](<../wp-content/themes/motopart-toto/inc/template-tags.php#L473>)): positivo, pero anuncia cinco valores por cada tecla; el `update()` inicial ([template-tags.php:348](<../wp-content/themes/motopart-toto/inc/template-tags.php#L348>)) puede anunciar el bloque completo al cargar.
- No hay `aria-atomic`; algunos lectores leerán solo el nodo cambiado y perderán el contexto (“1.32 gal” sin “Combustible”).
- Los campos numéricos no tienen `inputmode="decimal"` ni `enterkeyhint`; en móvil el teclado puede ser el equivocado.
- La nota metodológica no está asociada con `aria-describedby` ([template-tags.php:481](<../wp-content/themes/motopart-toto/inc/template-tags.php#L481>)).
- Los resultados son `<strong>`; `<output for="…">` sería más semántico y anunciable.

### 3.5 Enlace de salto

- Presente y primero en el DOM ([header.php:28](<../wp-content/themes/motopart-toto/header.php#L28>)).
- `href="#contenido"` funciona en todas las plantillas revisadas (`<main id="contenido">` en 22 archivos; `header.php`, `footer.php` y `functions.php` no son plantillas).
- Falta `tabindex="-1"` en `<main>` y `scroll-margin-top`; sin eso, el foco no se mueve de forma consistente en Chrome/Safari y el header sticky puede tapar el inicio del contenido.

### 3.6 Idioma

- `<html <?php language_attributes(); ?>>` ([header.php:19](<../wp-content/themes/motopart-toto/header.php#L19>)) es correcto; el valor real depende de `Settings → General → Site Language`. Para un sitio peruano debe ser `es-PE` (o `es_ES` como mínimo), no `en_US`.
- `og:locale` usa `get_locale()` ([seo.php:171](<../wp-content/themes/motopart-toto/inc/seo.php#L171>)); si el sitio está en `es_ES`, el OG dirá `es_ES`, no `es_PE`.
- No hay `hreflang`; para un sitio monolingüe no es obligatorio, pero conviene `x-default` si en el futuro se publica una versión en otro idioma.
- No hay `lang` en préstamos como “Showroom”, “Yamaha” o “WhatsApp”; no es necesario, pero si se pronuncian distinto se puede marcar con `lang="en"` en casos concretos.

### 3.7 Jerarquía de encabezados

- Una `h1` por página en las plantillas revisadas; `motopart_section_head()` genera `h2` y las tarjetas usan `h3` ([template-tags.php:917-938](<../wp-content/themes/motopart-toto/inc/template-tags.php#L917-L938>), [motocicleta.php:52](<../wp-content/themes/motopart-toto/template-parts/cards/motocicleta.php#L52>)).
- **Falla**: `archive-motocicleta.php` y `archive-proyecto.php` van de `h1` a `h3` sin `h2` (A11Y-07).
- **Riesgo**: en la portada, si `hero_title` está vacío no hay `h1` (UX-03). El resto de secciones del home sí tienen `h2`.
- El footer usa `h2` para “Explora”, “Contacto” y “Asesoría directa”; es aceptable como encabezados de sección del footer, pero añade tres `h2` al final del documento. Si se quiere un outline más limpio, usar `h2` con `.sr-only` o `<h2>` y `aria-labelledby` en las regiones.

---

## 4. Rendimiento

### 4.1 Fuentes de Google (`inc/enqueue.php`)

- URL única con **8 pesos**: Inter 400/500/600/700 y Montserrat 600/700/800/900 ([enqueue.php:30](<../wp-content/themes/motopart-toto/inc/enqueue.php#L30>)).
- `main.css` declara `font-weight: 500` **0 veces** y `font-weight: 900` **0 veces**; se están descargando dos pesos que no se usan.
- La hoja de Google Fonts es render-blocking y `motopart-main` depende de ella ([enqueue.php:35-40](<../wp-content/themes/motopart-toto/inc/enqueue.php#L35-L40>)); el navegador debe resolver DNS/TLS a `fonts.googleapis.com` y luego a `fonts.gstatic.com` antes de poder pintar con la tipografía final.
- Hay `preconnect` a ambos orígenes ([enqueue.php:56-70](<../wp-content/themes/motopart-toto/inc/enqueue.php#L56-L70>)) y `display=swap` en la URL; bien, pero no hay `preload` de los woff2 ni fallback con métricas ajustadas, por lo que el swap puede producir CLS.
- No hay auto-hospedaje: dependencia de terceros, latencia adicional y consideraciones de privacidad/CSP.
- En el editor se carga otra vez la misma URL ([enqueue.php:75-88](<../wp-content/themes/motopart-toto/inc/enqueue.php#L75-L88>)); no afecta al frontend, pero duplica mantenimiento.

**Recomendación:** quedarse con Inter 400/600/700 y Montserrat 600/700/800; auto-hospedar/subconjuntar; precargar los 5–6 woff2 críticos; definir `@font-face` de fallback con `size-adjust`/`ascent-override`; considerar una variable font si se necesitan más pesos.

### 4.2 Vídeo hero

- `<video autoplay muted loop playsinline preload="metadata" poster=…>` ([hero.php:38-51](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L38-L51>)).
- En móvil, el JS lee `data-mobile-src`, cambia el `src` y llama `video.load()` ([main.js:100-119](<../wp-content/themes/motopart-toto/assets/js/main.js#L100-L119>)). El `src` de escritorio ya está en el HTML y el `autoplay` ya arrancó la descarga antes de que el script diferido se ejecute: posible doble descarga y datos gastados.
- No hay `<source type="video/webm">` ni AV1; el MP4 de referencia pesa 1,2 MB. Para un hero decorativo, 1,2 MB es mucho en 3G/4G lenta y compite con el LCP.
- `preload="metadata"` no evita la descarga del cuerpo si `autoplay` está presente; el navegador decide descargar para reproducir.
- No hay botón de pausa ni `controls`; el vídeo se oculta a lectores (`aria-hidden="true"`) y no tiene audio, pero sigue siendo movimiento (>5 s) para WCAG 2.2.2.
- `prefers-reduced-motion` y `saveData` se comprueban en JS ([main.js:96-97](<../wp-content/themes/motopart-toto/assets/js/main.js#L96-L97>), [main.js:127-130](<../wp-content/themes/motopart-toto/assets/js/main.js#L127-L130>)), no en el HTML: el atributo `autoplay` sigue presente hasta que el script corre.

**Recomendación:** HTML sin `src`/`autoplay`; póster como `<img>` LCP con `fetchpriority="high"` y `srcset`; JS decide fuente y reproducción tras comprobar motion/Save-Data/visibilidad; `preload="none"`; ofrecer WebM/AV1; botón de pausa visible o comportamiento “solo póster” por defecto en móvil.

### 4.3 Imágenes

- Póster del hero: 75.034 B, 1200×899 reales, declarado `width="1920" height="1080"` ([hero.php:53](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L53>)). La relación 4:3 no coincide con la declarada 16:9; el CSS `aspect-ratio: 16/9` + `object-fit: cover` lo recorta, pero las dimensiones intrínsecas son incorrectas y no hay `srcset`.
- Logo: 447×447, 24.869 B, mostrado a 44×44 ([header.php:34](<../wp-content/themes/motopart-toto/header.php#L34>), [main.css:313-319](<../wp-content/themes/motopart-toto/assets/css/main.css#L313-L319>)). `motopart_logo_url()` devuelve el tamaño `full` ([template-tags.php:105-120](<../wp-content/themes/motopart-toto/inc/template-tags.php#L105-L120>)); sirve una imagen ~10× más grande de lo necesario.
- Tarjetas: `<img src="…motopart-card" width="720" height="460" loading="lazy">` sin `srcset/sizes` ([motocicleta.php:29](<../wp-content/themes/motopart-toto/template-parts/cards/motocicleta.php#L29>)). En una grilla de 3 columnas a 1240 px, 720 px es suficiente para 2×, pero en móvil se descarga de más; en pantallas 3× se queda corto.
- Galerías: usan `wp_get_attachment_image()` ([single-motocicleta.php:163](<../wp-content/themes/motopart-toto/single-motocicleta.php#L163>), [page-soluciones-institucionales.php:131](<../wp-content/themes/motopart-toto/page-soluciones-institucionales.php#L131>)), por lo que WordPress añade `srcset/sizes` y dimensiones; bien.
- `loading="lazy"` está bien colocado en tarjetas y galerías; la imagen principal de la ficha es eager (correcto para LCP), pero sin `fetchpriority`.
- No hay `decoding="async"` explícito; WordPress puede añadirlo en algunos contextos. No es crítico.

### 4.4 CSS y JS

- CSS: 57.472 B, 9.389 B gzip, 3.236 líneas, 386 selectores únicos aproximados, 1.685 declaraciones, 8 `@media`, 5 `!important`. Un solo archivo render-blocking; el peso comprimido es razonable (no es un problema de 57 KB “reales” en red), pero no hay critical CSS ni división por plantilla.
- JS: 9.929 B, 2.671 B gzip, IIFE, `defer` (WP 6.3+), sin dependencias. No hay terceros de JS, analítica ni mapas embebidos. INP debería ser bueno: los handlers son ligeros; el único riesgo es el `resize` del vídeo con `setTimeout` de 250 ms ([main.js:150-157](<../wp-content/themes/motopart-toto/assets/js/main.js#L150-L157>)), que es aceptable.
- `backdrop-filter: blur(20px)` en un header sticky ([main.css:287-295](<../wp-content/themes/motopart-toto/assets/css/main.css#L287-L295)) puede ser costoso en móviles de gama baja; añadir `@supports` y reducir el blur o usar fondo sólido con `prefers-reduced-transparency`.
- No hay `content-visibility: auto` para secciones below-the-fold; podría mejorar el render inicial en el home (con `contain-intrinsic-size` para evitar saltos). Es una optimización opcional.

### 4.5 Consultas y escalabilidad

- Las seis funciones de `template-tags.php` ya citadas usan `posts_per_page => -1`; la portada ejecuta `destacados`, `promociones`, `experiencias`, `redes` y otras secciones, cada una con su `WP_Query`. En un catálogo de 200 motos, la portada puede cargar cientos de posts para mostrar 6.
- `motopart_sort_by_order()` hace `get_post_meta()` en cada comparación ([template-tags.php:573-591](<../wp-content/themes/motopart-toto/inc/template-tags.php#L573-L591>)); la caché de metadatos de WP lo mitiga, pero no elimina el coste.
- `motopart_get_promotions()` y `motopart_get_past_promotions()` consultan todo el CPT por separado en el archivo ([template-tags.php:644-700](<../wp-content/themes/motopart-toto/inc/template-tags.php#L644-L700>)).
- No hay transients/caché para estas listas; se recalculan en cada request.

**Recomendación:** mover filtros y orden a SQL; usar `posts_per_page` acotado; `no_found_rows`; `update_post_meta_cache`; para promociones, `meta_query` de fechas + transient invalidado en `save_post`; para eventos, ordenar por `meta_value` de fecha.

### 4.6 LCP probable

No hay medición de campo, pero la ruta crítica estimada es:

1. HTML → Google Fonts CSS (render-blocking, terceros) → `main.css` (render-blocking) → primer paint.
2. En portada, el candidato a LCP es el **póster del hero** (75 KB, eager) o el **`h1` del hero** una vez aplicada la fuente. Si hay vídeo, el `<video poster>`/primer frame compite con el póster y el `h1`; el vídeo de 1,2 MB puede retrasar la red.
3. La imagen no tiene `fetchpriority="high"` ni `preload`; el vídeo sí empieza antes que el póster por `autoplay`.
4. El cambio de `src` del vídeo en móvil puede provocar una segunda descarga.

**Palancas de mayor efecto:** quitar `autoplay` del HTML, priorizar el póster con `fetchpriority`/`preload`, reducir fuentes, y asegurar que el póster se sirve en el tamaño correcto (1200×675 o `srcset`).

### 4.7 Terceros

- Solo Google Fonts. No hay Google Analytics, GTM, Maps embebido, chat ni píxeles. Es una base excelente para privacidad/rendimiento.
- `maps_url` se usa como enlace externo, no iframe ([page-contacto.php:92-96](<../wp-content/themes/motopart-toto/page-contacto.php#L92-L96>)); no añade coste de carga.
- Si se añade analítica/chat, prever consentimiento (Perú: Ley 29733) y CSP; hoy no hay cookies de terceros más allá de las fuentes.

---

## 5. HTML/semántica y modernidad CSS

### 5.1 Qué se puede simplificar con HTML nativo

| Hoy | Alternativa nativa | Beneficio |
|---|---|---|
| `<div class="drawer">` + `<div role="dialog" aria-modal>` + trap manual ([header.php:126-128](<../wp-content/themes/motopart-toto/header.php#L126-L128>), [main.js:15-94](<../wp-content/themes/motopart-toto/assets/js/main.js#L15-L94>)) | `<dialog id="mobile-drawer">` + `showModal()` / `close()`; `commandfor`/`command` (invoker commands); `closedby` cuando esté disponible | Foco, `Escape`, `inert`, top layer y `::backdrop` nativos; se elimina la mayor parte del JS y los bugs A11Y-05 |
| Overlay `div` con click ([header.php:127](<../wp-content/themes/motopart-toto/header.php#L127>)) | `dialog::backdrop` + `closedby="any"` | Cierre por clic fuera sin `div` extra ni listener |
| FAQ con `<details>/<summary>` ([page-soluciones-institucionales.php:218-223](<../wp-content/themes/motopart-toto/page-soluciones-institucionales.php#L218-L223>)) | Ya es nativo; añadir `name="faq"` para acordeón exclusivo | Un solo panel abierto, sin JS |
| Botones `aria-pressed` para modos ([template-tags.php:438-439](<../wp-content/themes/motopart-toto/inc/template-tags.php#L438-L439>)) | `fieldset`/`legend` + radios, o `role="tablist"` si se quiere semántica de pestañas | Estado y agrupación comprensibles para AT |
| Galería de colores con botones | `<input type="radio">` + `label` o `select` si son muchas opciones | Estado seleccionado nativo y navegación por flechas |
| Enlaces `target="_blank"` sin aviso | Mantener `target` solo si es externo y añadir aviso textual | Evita cambios de contexto inesperados |

**Sobre `dialog`:** es la recomendación directa de la guía [Dialog](https://developer.chrome.com/docs/modern-web-guidance/guides/ui-components/dialog) y [Navigation Drawer](https://developer.chrome.com/docs/modern-web-guidance/guides/ui-components/navigation-drawer): usar el elemento nativo y `showModal()` en lugar de recrear el foco y el scroll lock. Para el cierre por clic fuera, la guía [Light-Dismiss a Dialog](https://developer.chrome.com/docs/modern-web-guidance/guides/ui-behaviors/light-dismiss-a-dialog) y [Prevent the Page Underneath a Modal Dialog from Scrolling](https://developer.chrome.com/docs/modern-web-guidance/guides/ui-behaviors/prevent-page-scroll-under-modal-dialog) describen el patrón.

### 5.2 CSS moderno ausente

| Característica | Estado | Uso propuesto |
|---|---|---|
| `@layer` | Ausente | Ordenar `reset`, `base`, `layout`, `componentes`, `utilidades`; reducir guerras de especificidad en 3.236 líneas |
| `@container` | Ausente | Tarjetas y sidebar que se adaptan al ancho del contenedor, no al viewport; útil en `.bike-card`, `.feature-card`, `.aside-card` |
| `:has()` | Ausente | `.form-field:has(:user-invalid)`, `.site-header:has(.drawer.is-open)`, `.bike-card:has(.bike-card__star)` |
| `color-scheme` | Ausente | Controles nativos oscuros; `accent-color` para checkbox/radio |
| `dvh/svh` | Ausente | Hero `min(92dvh, 900px)` en lugar de `92vh`; evita saltos con la barra de URL |
| Propiedades lógicas | Parcial | `container` usa `margin-inline/padding-inline`, pero el drawer usa `right`, el rail `left`, el skip link `left`; completar para RTL/futuro |
| `@property` | Ausente | Registrar `--swatch`/`--progress` si se animan; transiciones tipadas |
| `@media (forced-colors: active)` | Ausente | Asegurar bordes/iconos en alto contraste de Windows |
| `prefers-contrast` | Ausente | Reforzar bordes y texto secundario si el usuario lo pide |
| `content-visibility` | Ausente | Diferir render de secciones below-the-fold del home |
| `text-wrap: pretty` | Ausente | Mejorar viudas/huérfanas en párrafos; `balance` ya está en títulos |

Lo que **sí** está bien: `clamp()` para tipografía/espaciado, `aspect-ratio`, `gap`, `inset`, `text-wrap: balance`, `:focus-visible`, `object-fit`, `backdrop-filter` con prefijo, `prefers-reduced-motion` global. No es un CSS “antiguo”; es un CSS correcto al que le faltan capas y algunas capacidades modernas.

### 5.3 Motion

- **Única media query** `@media (prefers-reduced-motion: reduce)` ([main.css:3193-3216](<../wp-content/themes/motopart-toto/assets/css/main.css#L3193-L3216>)): desactiva `scroll-behavior`, reduce animaciones/transiciones a 0.001 ms y anula `transform` en varias tarjetas. Es una buena base.
- **JS**: `matchMedia('(prefers-reduced-motion: reduce)')` ([main.js:96](<../wp-content/themes/motopart-toto/assets/js/main.js#L96>)) pausa el vídeo y lo reanuda si cambia la preferencia ([main.js:127-148](<../wp-content/themes/motopart-toto/assets/js/main.js#L127-L148>)); también respeta `navigator.connection.saveData`.
- **Gaps**: el atributo `autoplay` del HTML puede iniciar el vídeo antes de que el JS lo pause; los `transform: scale()` de `.gallery-grid__item:hover img` ([main.css:2545-2547](<../wp-content/themes/motopart-toto/assets/css/main.css#L2545-L2547>)) y `.institutional-gallery__item:hover img` ([main.css:2584-2586](<../wp-content/themes/motopart-toto/assets/css/main.css#L2584-L2586>)) no están en la lista de anulación; no hay control de pausa; `scroll-behavior: smooth` se desactiva correctamente en reduced motion.
- **Recomendación:** mover la decisión de reproducción al HTML/JS temprano, añadir pausa visible, y completar la lista de `transform: none` (o usar `@media (prefers-reduced-motion: reduce) { * { transform: none !important; } }` con cuidado). Para las transiciones de apertura del diálogo, usar `@starting-style` + `transition-behavior: allow-discrete` en lugar de animar `visibility`.

---

## 6. Formularios

### 6.1 Verificación

- `page-contacto.php` no contiene ningún `<form>`: solo lista de canales y botones de WhatsApp/mapa ([page-contacto.php:22-112](<../wp-content/themes/motopart-toto/page-contacto.php#L22-L112>)).
- `template-parts/home/contacto.php` tampoco: solo enlaces y lista de contacto ([contacto.php:22-82](<../wp-content/themes/motopart-toto/template-parts/home/contacto.php#L22-L82>)).
- No hay ningún `<form>` escrito en las plantillas del tema. El único `<form>` literal del repositorio está en el admin (`action="options.php"`, [settings.php:503](<../wp-content/plugins/motopart-core/includes/settings.php#L503>)).
- El único formulario frontend es el que genera `get_search_form()` en la página de resultados ([search.php:19](<../wp-content/themes/motopart-toto/search.php#L19>)); no hay buscador en header, footer, 404 ni catálogo.
- La calculadora de combustible no es un formulario: no tiene `<form>`, `<fieldset>` ni submit; es un widget de cálculo ([template-tags.php:428-484](<../wp-content/themes/motopart-toto/inc/template-tags.php#L428-L484>)).
- El documento de Fase 2 confirma que el formulario de consulta/cotización **no está implementado** ([FASE-2-CONSULTAS-Y-COTIZACIONES.md:3](<docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md#L3>)); el README también lo sitúa en Etapa 2.

### 6.2 Impacto

1. **Conversión**: el sitio depende de WhatsApp. Si el número no está configurado (BLOQ-01), no hay ningún canal funcional salvo teléfono/email (que también pueden estar vacíos). No hay captura asíncrona de leads.
2. **Accesibilidad**: un formulario bien hecho es la vía accesible para personas que no usan WhatsApp o no pueden llamar; hoy no existe.
3. **Legal/privacidad**: si se añade, debe incluir consentimiento explícito y enlace a la política (Ley 29733 en Perú); la Fase 2 lo especifica, pero no está construido.
4. **Operación**: sin formulario no hay validación server-side, antispam, registro, respuesta automática ni trazabilidad; todo depende de que el usuario complete el mensaje de WhatsApp.
5. **SEO/analítica**: no hay eventos de conversión medibles salvo clics salientes; no hay thank-you page.

### 6.3 Formulario mínimo recomendado (si se implementa)

- `<form>` con `method="post"` a `admin-post.php` o endpoint REST; `wp_nonce_field`/`X-WP-Nonce`; `current_user_can` no aplica a público, pero sí validación y rate limit.
- Campos: nombre (`autocomplete="name"`), email (`type="email" autocomplete="email"`), teléfono (`type="tel" autocomplete="tel" inputmode="tel"`), motivo (`select`), mensaje (`textarea`), consentimiento (`checkbox` + enlace a privacidad), honeypot oculto y tiempo mínimo.
- Validación nativa + server-side; errores junto al campo y resumen con `role="alert"`/`aria-live`; no confiar solo en el color; `aria-invalid` y `aria-describedby`.
- Estados de envío: `disabled` + texto “Enviando…”, éxito en región viva, error recuperable sin perder datos.
- Envío con `wp_mail()` y SMTP configurado; guardar en CPT interno si se quiere historial; no exponer datos personales en logs.
- Si no se implementa todavía: mostrar siempre teléfono/email reales, ocultar los CTA de WhatsApp sin número y añadir un `mailto:` con asunto prellenado como fallback.

La guía [Forms](https://developer.chrome.com/docs/modern-web-guidance/guides/forms/forms) y [Validate Input After Interaction](https://developer.chrome.com/docs/modern-web-guidance/guides/forms/validate-input-after-interaction) son la referencia para el comportamiento y los estados.

---

## 7. WordPress, seguridad y SEO rápido

### 7.1 Escapes y nonces (sin hallazgos graves)

- Las salidas están escapadas de forma consistente: `esc_html`, `esc_attr`, `esc_url`, `esc_textarea`, `wp_kses_post`; las únicas concatenaciones “crudas” son clases hardcodeadas en ternarios ([archive-motocicleta.php:32-34](<../wp-content/themes/motopart-toto/archive-motocicleta.php#L32-L34>), [hero.php:45-48](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L45-L48>), [hero.php:87](<../wp-content/themes/motopart-toto/template-parts/home/hero.php#L87>)), no datos de usuario.
- Meta boxes: `wp_nonce_field` + `wp_verify_nonce` + `current_user_can('edit_post')` + comprobaciones de autosave/revisión ([meta-boxes.php:272](<../wp-content/plugins/motopart-core/includes/meta-boxes.php#L272>), [meta-boxes.php:735-754](<../wp-content/plugins/motopart-core/includes/meta-boxes.php#L735-L754>)).
- Settings: `register_setting` con `sanitize_callback` y `settings_fields()` ([settings.php:281-290](<../wp-content/plugins/motopart-core/includes/settings.php#L281-L290>), [settings.php:503-508](<../wp-content/plugins/motopart-core/includes/settings.php#L503-L508>)); `current_user_can('manage_motopart')` en la página ([settings.php:485](<../wp-content/plugins/motopart-core/includes/settings.php#L485>)).
- Sanitización por tipo: `sanitize_text_field`, `sanitize_textarea_field`, `esc_url_raw`, `sanitize_email`, `absint`, `sanitize_hex_color`, `motopart_sanitize_id_list` ([settings.php:320-361](<../wp-content/plugins/motopart-core/includes/settings.php#L320-L361>), [content-types.php:177-225](<../wp-content/plugins/motopart-core/includes/content-types.php#L177-L225>)).
- No hay formularios frontend, por lo que no hay superficie CSRF pública; el único POST es el admin, protegido por `options.php` y nonce.
- `$_GET['segmento']`/`categoria` se usan para filtros de solo lectura y se sanean con `sanitize_title()` + `wp_unslash()` ([setup.php:119-130](<../wp-content/themes/motopart-toto/inc/setup.php#L119-L130>)); no hay nonce porque no mutan estado.
- **Hardening menor**: JSON-LD con `JSON_UNESCAPED_SLASHES` (SEO-04); `uninstall.php` ausente; `auth_callback` de meta REST usa `edit_posts` global (el endpoint de actualización sigue exigiendo `edit_post`, así que no es explotable, pero se puede afinar).

### 7.2 Enqueue

- Versionado por `filemtime()` ([enqueue.php:18-22](<../wp-content/themes/motopart-toto/inc/enqueue.php#L18-L22)); correcto para cache-busting.
- `main.js` en footer con `strategy=defer` ([enqueue.php:42-49](<../wp-content/themes/motopart-toto/inc/enqueue.php#L42-L49)), condicionado a WP 6.3+ (WP-01).
- Google Fonts externo ([enqueue.php:29-33](<../wp-content/themes/motopart-toto/inc/enqueue.php#L29-L33)); no hay `wp_enqueue_style` para `style.css` (correcto, solo cabecera).
- El plugin solo encola assets en admin ([meta-boxes.php:829-848](<../wp-content/plugins/motopart-core/includes/meta-boxes.php#L829-L848)); no añade peso al frontend. Bien.
- No hay `wp_localize_script` ni AJAX; si se añade el formulario, definir `wp_create_nonce` y `fetch` con `X-WP-Nonce`.

### 7.3 Schema y metadatos

**Presente**
- `Organization`, `LocalBusiness`, `BreadcrumbList`, `Service`, `FAQPage` en un `@graph` JSON-LD ([seo.php:431-453](<../wp-content/themes/motopart-toto/inc/seo.php#L431-L453>)).
- `Organization` con `sameAs`, `contactPoint`, `areaServed` ([seo.php:220-281](<../wp-content/themes/motopart-toto/inc/seo.php#L220-L281)).
- `FAQPage` coherente con el `<details>` visible en la página institucional ([seo.php:399-426](<../wp-content/themes/motopart-toto/inc/seo.php#L399-L426>)).
- Open Graph + Twitter Card, `og:image`, `og:locale` ([seo.php:143-197](<../wp-content/themes/motopart-toto/inc/seo.php#L143-L197>)).
- `title-tag`, `meta description`, `noindex` por meta ([seo.php:38-49](<../wp-content/themes/motopart-toto/inc/seo.php#L38-L49>), [seo.php:205-213](<../wp-content/themes/motopart-toto/inc/seo.php#L205-L213>)).

**Falta o se puede mejorar**
- `LocalBusiness` incompleto (SEO-01): sin `openingHoursSpecification`, `geo`, `hasMap`, `addressLocality`/`addressRegion`, `priceRange`.
- Sin `Product`/`Vehicle` para motocicletas; sería útil si se publican precios/disponibilidad, pero no hay datos fiables. No inventar.
- `BreadcrumbList` solo tiene 2 niveles (Inicio + página actual), incluso en fichas de moto; el UI también ([template-tags.php:985-993](<../wp-content/themes/motopart-toto/inc/template-tags.php#L985-L993>)). Añadir el archivo intermedio (“Motocicletas”) en UI y schema.
- `og:image` sin `og:image:width/height`; `og:type` es `website` para motos/proyectos (podría ser `article`/`product`).
- Sin `twitter:site`/`twitter:creator`; sin `WebSite` + `SearchAction`.
- `Service` solo en la plantilla institucional ([seo.php:367-392](<../wp-content/themes/motopart-toto/inc/seo.php#L367-L392>)); correcto.
- `FAQPage` ya no genera rich results en Google para la mayoría de sitios (desde 2023), pero el marcado sigue siendo válido; no esperar estrellas/desplegables en SERP.

### 7.4 hreflang, sitemap, canonical

- **hreflang**: ausente. Para un sitio solo `es-PE` no es obligatorio; si se publica una versión en otro idioma, añadir `hreflang="es-pe"`, `hreflang="x-default"` y enlaces recíprocos.
- **Sitemap**: WordPress genera `wp-sitemap.xml` de forma nativa; no hay plugin de sitemap ni `robots.txt` estático en la raíz. Verificar que `blog_public` esté en 1 y que el servidor no bloquee `/wp-sitemap.xml`. Los CPT públicos (`motocicleta`, `promocion`, `proyecto`, `evento`, `publicacion`) entran; las URLs filtradas no.
- **Canonical**: WordPress imprime `rel=canonical` en singulares, pero el tema no añade canonical para archivos ni variantes filtradas (SEO-02). Añadir canonical al archivo base y `noindex, follow` en `?segmento`/`?categoria`, o canonical autorreferente si se decide indexarlas.
- **Robots**: el tema no toca `wp_robots` salvo `noindex` por meta ([seo.php:205-213](<../wp-content/themes/motopart-toto/inc/seo.php#L205-L213>)); search/404 dependen del core. Verificar que search/404 no se indexen.

### 7.5 Contraste con las afirmaciones del plan

`docs/PLAN-IMPLEMENTACION.md` afirma “contraste alto sobre fondo grafito” (línea 231), “drawer con control de foco y cierre con Escape” (228), “JavaScript con defer” (209) y “jerarquía de encabezados” (221). La auditoría confirma la intención, pero encuentra excepciones concretas: rojo de texto a 4.07/3.87, hover 3.87, inputs 1.56, Escape limitado al drawer, `defer` solo en WP 6.3+ y saltos h1→h3 en dos archivos. Conviene actualizar el plan con estas salvedades.

---

## 8. Top 10 correcciones por impacto/esfuerzo

Esfuerzo: **S** < 0,5 día; **M** 1–2 días; **L** 3–5 días (estimación orientativa, sin contar validación con contenidos reales).

| # | Corrección | Impacto | Esfuerzo | Evidencia / referencia |
|---|---|---|---|---|
| 1 | **Cerrar la fuga de WhatsApp**: validar número, no renderizar CTA sin número, `aria-label` en el enlace icon-only del header | Conversión + AA (4.1.2) | S | BLOQ-01, A11Y-01 |
| 2 | **Corregir tokens de contraste**: `--red-ink` para texto, hover del primario más oscuro, bordes de input 3:1 y foco de 2 px | AA 1.4.3/1.4.11/2.4.11 | S | A11Y-02/03/04 |
| 3 | **Drawer con `<dialog>` nativo** (o, como mínimo, Escape en `document`, foco antes de `aria-hidden`, `inert`, cierre al breakpoint) | AA + menos JS | M | A11Y-05, HTML-01 |
| 4 | **Formulario de contacto/cotización accesible** (Fase 2): nonce, validación, consentimiento, antispam, `aria-live` | Captura de leads + accesibilidad + legal | L | FORM-01, §6.3 |
| 5 | **LCP/vídeo**: quitar `autoplay` del HTML, póster prioritario con `fetchpriority`, fuente móvil antes de `play()`, `preload="none"`, WebM/AV1 | LCP/datos | M | PERF-01/04, A11Y-10 |
| 6 | **Acotar consultas**: límites en SQL, `meta_query` de fechas/destacados, `no_found_rows`, transients | Escalabilidad/TTFB | M | PERF-02, §4.5 |
| 7 | **Fuentes**: 3 pesos Inter + 3 Montserrat, auto-hospedaje/subconjunto, `preload`, fallback métrico | FCP/LCP/CLS | M | PERF-03, §4.1 |
| 8 | **Batch a11y barato**: `tabindex="-1"` en `main`, `h2` en archivos, `aria-live` de color, `fieldset` de la calculadora, targets 44 px | AA y usabilidad | S | A11Y-06/07/08/09/11 |
| 9 | **SEO**: completar `LocalBusiness` (horarios/mapa/geo), canonical de filtros, `og:image:width/height`, breadcrumb de 3 niveles | Rich results/duplicados | S–M | SEO-01/02, §7.3 |
| 10 | **Modernización CSS/HTML incremental**: `color-scheme`, `@layer`, `@container`, `:has()`, `dvh`, logical properties, `overflow-x: clip`, `forced-colors` | Mantenibilidad/robustez | M | HTML-02/03/04, §5.2 |

**Qué no haría primero:** reescribir el CSS completo, añadir un framework o cambiar la identidad roja. El sistema visual es coherente; el mayor retorno está en tokens, atributos, consultas y el formulario.

---

## 9. Checklist de verificación post-corrección (sin servidor)

- [ ] Todos los `href` con `wa.me` contienen un número E.164 y abren un chat real.
- [ ] Accessibility Tree: el enlace WhatsApp del header tiene nombre en 360, 768, 1024 y 1280 px.
- [ ] axe/Lighthouse: 0 violaciones `color-contrast`, `label`, `aria-dialog-name`, `focus-order-semantics`, `heading-order`.
- [ ] Tab/Shift+Tab/Escape en drawer desde el primer y último elemento; clic en overlay; cambio de breakpoint.
- [ ] `document.activeElement` es `main` tras el skip link.
- [ ] Calculadora: lector anuncia un resumen al cambiar modo, no cinco valores por tecla; `output` asociado.
- [ ] Galería: al cambiar color se anuncia “Color: …” y el `alt` cambia.
- [ ] `prefers-reduced-motion`: el vídeo no arranca; no hay `autoplay` efectivo antes de JS.
- [ ] Lighthouse móvil: LCP < 2,5 s en 4G simulada (objetivo), CLS < 0,1, INP < 200 ms; revisar el póster como LCP.
- [ ] `wp-sitemap.xml` responde 200; `?segmento=` no genera duplicados indexables; `LocalBusiness` válido en Rich Results Test.
- [ ] `php -l` y `node --check` siguen pasando; `theme.json` válido.

---

### Archivos y datos citados

- Tema: [header.php](<../wp-content/themes/motopart-toto/header.php>), [footer.php](<../wp-content/themes/motopart-toto/footer.php>), [template-tags.php](<../wp-content/themes/motopart-toto/inc/template-tags.php>), [seo.php](<../wp-content/themes/motopart-toto/inc/seo.php>), [enqueue.php](<../wp-content/themes/motopart-toto/inc/enqueue.php>), [setup.php](<../wp-content/themes/motopart-toto/inc/setup.php>), [main.css](<../wp-content/themes/motopart-toto/assets/css/main.css>), [main.js](<../wp-content/themes/motopart-toto/assets/js/main.js>).
- Plugin: [helpers.php](<../wp-content/plugins/motopart-core/includes/helpers.php>), [settings.php](<../wp-content/plugins/motopart-core/includes/settings.php>), [meta-boxes.php](<../wp-content/plugins/motopart-core/includes/meta-boxes.php>), [content-types.php](<../wp-content/plugins/motopart-core/includes/content-types.php>).
- Documentación: [PLAN-IMPLEMENTACION.md](<docs/PLAN-IMPLEMENTACION.md>), [FASE-2-CONSULTAS-Y-COTIZACIONES.md](<docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md>), [README.md](<README.md>).
