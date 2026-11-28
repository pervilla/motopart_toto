# ARQUITECTURA DEL SITIO

## 1. Visión general

El sitio se compone de dos piezas independientes:

```text
wp-content/
  plugins/motopart-core/     Lógica de negocio y datos
  themes/motopart-toto/      Presentación y experiencia
```

El tema puede desactivarse sin perder los contenidos, y el plugin conserva los datos aunque se cambie el tema en el futuro.

```text
WordPress
  ├── Núcleo
  ├── Motopart Core
  │     ├── CPT y taxonomías
  │     ├── Metadatos
  │     ├── Configuración general
  │     └── Administración
  └── Tema Motopart Toto
        ├── Plantillas
        ├── CSS / JS
        ├── Componentes
        └── SEO / accesibilidad
```

---

## 2. Plugin `motopart-core`

### Archivos

```text
motopart-core.php
includes/
  helpers.php           Funciones de acceso a ajustes y metadatos
  content-types.php     CPT, taxonomías, registro de meta y creación inicial
  meta-boxes.php        Campos, cajas de edición y guardado
  settings.php          Configuración general y página de ajustes
  admin.php             Columnas, avisos y enlaces
assets/
  css/admin.css
  js/admin.js
```

### Tipos de contenido

| Tipo | Slug de archivo | Soporta |
| --- | --- | --- |
| `motocicleta` | `/motocicletas/` | Título, editor, extracto, imagen, revisiones, orden |
| `promocion` | `/promociones/` | Título, editor, extracto, imagen, revisiones |
| `proyecto` | `/proyectos/` | Título, editor, extracto, imagen, revisiones, orden |
| `evento` | `/experiencias/` | Título, editor, extracto, imagen, revisiones |
| `publicacion` | Sin archivo | Título, editor, extracto, imagen, revisiones |

Todos usan `show_in_rest` para Gutenberg/REST y capacidades estándar de entradas, lo que permite que los editores gestionen contenido sin ser administradores.

### Taxonomías

| Taxonomía | Objeto | Jerárquica |
| --- | --- | --- |
| `segmento` | `motocicleta` | Sí |
| `categoria_proyecto` | `proyecto` | Sí |

### Metadatos

Se registran con `register_post_meta()` para REST y se editan con cajas propias. El prefijo es `_motopart_`.

Motocicleta:

```text
cilindrada, descripcion_corta, caracteristicas,
especificaciones, galeria, ficha_pdf, destacado, orden
```

Promoción:

```text
beneficios, condiciones, fecha_inicio, fecha_fin,
estado, modelo_relacionado, orden
```

Proyecto:

```text
modelo, equipamiento, fecha, cliente, galeria
```

Evento:

```text
fecha, ubicacion, enlace, estado_evento, galeria
```

Publicación social:

```text
plataforma, enlace, fecha, destacado
```

Las galerías se guardan como lista de IDs separada por comas. Los archivos se guardan como IDs de la Biblioteca de Medios.

### Configuración

Opción única: `motopart_settings` (array).

Grupos:

- `company_*`: empresa.
- `phone`, `phone_secondary`, `whatsapp`, `email`, `address`, `hours`, `maps_url`.
- `facebook_url`, `instagram_url`, `tiktok_url`, `youtube_url`.
- `privacy_url`, `terms_url`, `claims_url`.
- `hero_*`: vídeo, poster, textos y botones.
- `show_*`: visibilidad de secciones.
- `home_*_title`, `home_*_intro`: textos del Home.

La función `motopart_get_settings()` combina la opción guardada con `motopart_settings_defaults()`.

### Capacidades

- `manage_motopart` en administrador y editor.
- Se asigna en activación y en cada cambio de versión.
- La página de configuración requiere esta capacidad.
- Los CPT usan capacidades de entradas, por lo que los editores pueden publicar y actualizar.

### Creación inicial

En la activación se crean:

- Páginas: Personalización, Soluciones institucionales, Repuestos y accesorios, Servicio técnico, Nosotros y Contacto.
- Términos: Urbana, Sport, Naked, Doble propósito, Personalización, Institucional.
- Reglas de reescritura.

---

## 3. Tema `motopart-toto`

### Archivos

```text
style.css                 Cabecera del tema
theme.json                Configuración de Gutenberg
functions.php             Carga de módulos
header.php / footer.php
front-page.php
page.php / single.php / archive.php / index.php
search.php / 404.php
page-*.php                Plantillas internas
archive-*.php             Archivos de CPT
single-*.php              Fichas de CPT
inc/
  setup.php               Soportes, menús, consultas de archivo
  enqueue.php             CSS, JS y fuentes
  icons.php               Iconos SVG
  template-tags.php       Funciones de presentación y consultas
  seo.php                 Meta, Open Graph, JSON-LD
  block-patterns.php      Patrones de Gutenberg
template-parts/
  home/                   Secciones del Home
  cards/                  Tarjetas reutilizables
assets/
  css/main.css            Sistema visual completo
  css/editor.css          Estilos del editor
  js/main.js              Menú móvil y vídeo
  images/                 Logo y poster de respaldo
```

### Jerarquía de plantillas

```text
front-page.php            Portada
page-{slug}.php           Páginas internas
single-{post_type}.php    Fichas
archive-{post_type}.php   Catálogos
archive.php               Categorías, etiquetas, autores
index.php                 Respaldo
```

### Componentes

- `template-parts/home/*`: una sección por archivo, activable desde ajustes.
- `template-parts/cards/*`: tarjetas de motocicleta, promoción, proyecto, evento, publicación, categoría y entrada.
- `motopart_section_head()`: cabecera editorial reutilizable.
- `motopart_icon()`: iconos SVG inline sin dependencias.

### Datos y presentación

El tema no escribe datos de negocio. Consume:

- `motopart_setting()` y `motopart_opt()`.
- `motopart_get_meta()` y `motopart_meta_value()`.
- Consultas auxiliares: `motopart_get_motos()`, `motopart_get_promotions()`, `motopart_get_events()`, `motopart_get_projects()`, `motopart_get_social_posts()`.

Si el plugin no está activo, el tema conserva valores de respaldo para evitar errores fatales, pero no habrá tipos de contenido.

---

## 4. Flujo del Home

```text
front-page.php
  ├── hero
  ├── categorias      → términos de segmento
  ├── destacados      → motocicletas marcadas como destacadas
  ├── personalizacion → proyectos de categoría personalización
  ├── institucional   → contenido institucional + CTA
  ├── promociones     → promociones vigentes
  ├── repuestos       → CTA a página comercial
  ├── servicio        → CTA a página de postventa
  ├── experiencias    → eventos próximos
  ├── redes           → publicaciones sociales
  ├── nosotros        → presentación configurable
  └── contacto        → datos configurados
```

Cada sección consulta primero la configuración `show_*`. Si no hay contenido, el visitante no ve datos inventados. Los editores ven un aviso de contenido pendiente.

---

## 5. Flujo de vigencia de promociones

```text
Estado = activa
  AND (fecha_inicio vacía OR fecha_inicio <= hoy)
  AND (fecha_fin vacía OR fecha_fin >= hoy)
```

Las promociones que no cumplen pasan al historial. No se muestran como activas.

---

## 6. Seguridad

- Nonces en guardado de metadatos.
- `current_user_can( 'edit_post' )` antes de guardar.
- Sanitización por tipo: texto, textarea, URL, email, fecha, entero, lista de IDs.
- Escapado en plantillas: `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`.
- Sin formularios de negocio en Etapa 1.
- Sin credenciales en el repositorio.
- Los archivos se validan mediante la Biblioteca de Medios de WordPress.

---

## 7. Rendimiento

- CSS único y JS único.
- Sin jQuery en el frontend.
- Fuentes con `display=swap`.
- Imágenes con `loading="lazy"` fuera del hero.
- Tamaños de imagen personalizados: `motopart-card`, `motopart-wide`, `motopart-square`.
- Vídeo con poster y `preload="metadata"`.
- Sin librerías de animación.

---

## 8. SEO y accesibilidad

- `title-tag`, Open Graph y descripción.
- `LocalBusiness` generado solo con datos configurados.
- Sitemap nativo.
- Enlaces canónicos gestionados por WordPress.
- HTML semántico.
- Skip link, foco visible y navegación con teclado.
- Drawer con trampa de foco y cierre con `Escape`.
- Respeto por `prefers-reduced-motion` y `prefers-color-scheme` no aplica porque el diseño es dark-first.
- El vídeo se pausa con movimiento reducido y con `saveData`.

---

## 9. Puntos de extensión para la Etapa 2

- Nuevo CPT o tablas propias para solicitudes.
- Endpoints REST para formularios con nonce y capacidades.
- Plantillas de administración de solicitudes.
- Estados comerciales y exportación.
- Integración con correo y WhatsApp Business.
- Registro de actividad y consentimiento de datos.

La Etapa 1 está preparada para añadir estas piezas sin reconstruir el sitio. Ver `docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md`.
