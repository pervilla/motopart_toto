# PLAN DE IMPLEMENTACIÓN · ETAPA 1

Proyecto: **MOTOPART TOTO S.A.C.**
Alcance: sitio web institucional y comercial administrable en WordPress.
Estado: **implementado** en el repositorio, pendiente de validación visual dentro de una instalación WordPress y de la carga de contenidos reales.

---

## 1. Auditoría inicial

### Estado encontrado

El repositorio no contenía una instalación de WordPress. Se encontró:

- `docs/plan inicial.md` con las especificaciones funcionales y visuales.
- `references/DESIGN.md` con el sistema visual Apex Precision.
- `references/code(stitch-home).html` con una maqueta mobile-first en Tailwind generada con Stitch.
- `references/Yamaha Motor Argentina.mhtml` como referencia conceptual.
- `assets-provided/` con logotipo, fotografía de la YZF-R25 y vídeo promocional de 10 MB.
- `references/screen.png` y `references/iPhone Duo - Apple.mhtml` como material de referencia.

### Decisiones de la auditoría

- Se construyó una entrega desplegable en `wp-content/` para instalar sobre WordPress.
- No se convirtió el HTML de Stitch directamente: se reinterpretó como sistema de diseño.
- No se usó Tailwind CDN ni dependencias comerciales.
- Se separaron las funcionalidades de negocio (plugin) de la presentación (tema).
- Se mantuvieron los datos de contacto vacíos hasta que el cliente los configure, evitando publicar información ficticia.
- Los recursos de Stitch no se usaron como imágenes de producción.

### Herramientas disponibles

- PHP 8.2.12 para validación de sintaxis.
- Node.js 24 para validación de JavaScript.
- No hay WP-CLI ni instalación de WordPress en el entorno, por lo que las pruebas de integración visual quedan pendientes de ejecutar en el servidor de destino.

---

## 2. Arquitectura implementada

### Tema `motopart-toto`

Responsable de:

- Estructura HTML y plantillas.
- Sistema visual, CSS responsive y JavaScript de interacción.
- Header, footer, navegación y drawer móvil.
- Home dinámico y páginas internas.
- Tarjetas reutilizables.
- SEO básico, Open Graph y datos estructurados.
- Patrones de bloques para Gutenberg.

### Plugin `motopart-core`

Responsable de:

- Tipos de contenido: motocicleta, promoción, proyecto, evento y publicación social.
- Taxonomías: segmento y categoría de proyecto.
- Campos personalizados y cajas de edición.
- Configuración general del negocio.
- Datos de contacto, redes sociales, documentos legales y portada audiovisual.
- Capacidades para editores.
- Creación inicial de páginas y términos.
- Columnas de administración y ayudas de edición.

Los datos de negocio sobreviven a un cambio de tema.

---

## 3. Modelo de contenido

### Motocicletas (`motocicleta`)

Archivo: `/motocicletas/`

Campos:

- Título, contenido, extracto, imagen principal.
- Cilindrada.
- Descripción corta.
- Características destacadas.
- Especificaciones técnicas (`Nombre | Valor`).
- Galería.
- Ficha técnica PDF.
- Destacado.
- Orden.
- Segmento (taxonomía).

### Promociones (`promocion`)

Archivo: `/promociones/`

Campos:

- Beneficios, condiciones.
- Fecha de inicio y fin.
- Estado.
- Motocicleta relacionada.
- Orden.

La promoción se considera vigente cuando está activa y la fecha actual está dentro del rango. Las promociones vencidas pasan al historial y no aparecen como activas.

### Proyectos (`proyecto`)

Archivo: `/proyectos/`

Campos:

- Modelo relacionado.
- Equipamiento instalado.
- Fecha.
- Cliente o institución (solo con autorización).
- Galería.
- Categoría de proyecto (taxonomía): Personalización, Institucional.

### Eventos (`evento`)

Archivo: `/experiencias/`

Campos:

- Fecha, ubicación, enlace, estado y galería.

Los eventos próximos y finalizados se separan automáticamente.

### Publicaciones sociales (`publicacion`)

Campos:

- Plataforma, enlace original, fecha, destacado e imagen principal.

Se usa una tarjeta manual para no depender de feeds externos.

---

## 4. Configuración general

Ubicación: **Motopart Toto → Configuración general**.

Grupos:

1. Empresa.
2. Datos de contacto.
3. Redes sociales.
4. Documentos legales.
5. Portada audiovisual.
6. Secciones visibles del Home.
7. Títulos e introducciones del Home.

Los datos de contacto se editan en un único lugar y se reutilizan en header, footer, Home, contacto, servicio técnico y fichas de motocicleta.

---

## 5. Home implementado

1. Hero audiovisual con vídeo administrable, poster, textos y botones.
2. Categorías de motocicletas.
3. Modelos destacados.
4. Personalización con proyectos y llamado a la acción.
5. Soluciones institucionales.
6. Promociones vigentes.
7. Repuestos y accesorios.
8. Servicio técnico.
9. Experiencias y comunidad.
10. Novedades y redes sociales.
11. Presentación de MOTOPART TOTO.
12. Contacto.

Cada sección puede activarse o desactivarse desde la configuración. Los títulos e introducciones principales son editables. Si no hay contenido, se muestra un espacio provisional solo a usuarios con permisos de edición.

---

## 6. Páginas y plantillas

- `front-page.php`: Home dinámico.
- `page.php`: páginas Gutenberg estándar.
- `page-personalizacion.php`
- `page-soluciones-institucionales.php`
- `page-repuestos-y-accesorios.php`
- `page-servicio-tecnico.php`
- `page-nosotros.php`
- `page-contacto.php`
- `archive-motocicleta.php` y `single-motocicleta.php`.
- `archive-proyecto.php` y `single-proyecto.php`.
- `archive-evento.php` y `single-evento.php`.
- `archive-promocion.php` y `single-promocion.php`.
- `single-publicacion.php`.
- `archive.php`, `index.php`, `search.php`, `404.php`.

Las páginas principales se crean automáticamente al activar el plugin, con su plantilla asignada.

---

## 7. Requisitos técnicos cubiertos

### Seguridad

- Nonces en cajas de metadatos.
- Comprobación de capacidades.
- Sanitización de entradas y escapado de salidas.
- Validación de fechas y listas de IDs.
- Sin credenciales en el repositorio.
- Medios cargados mediante la Biblioteca de WordPress.

### Rendimiento

- Sin Tailwind CDN ni librerías innecesarias.
- CSS y JS propios, con versionado por fecha de archivo.
- JavaScript con `defer`.
- Imágenes con tamaños definidos y lazy loading fuera del primer viewport.
- Vídeo con `preload="metadata"`, poster y alternativa estática.
- Sin carga automática de audio.

### SEO

- Títulos dinámicos con `title-tag`.
- Descripciones y Open Graph.
- Datos estructurados `LocalBusiness` solo con información configurada.
- URLs amigables.
- Sitemap nativo de WordPress.
- Jerarquía de encabezados.

### Accesibilidad

- Enlace para saltar al contenido.
- Foco visible.
- Navegación con teclado.
- Drawer con control de foco y cierre con Escape.
- Textos alternativos.
- Respeto por `prefers-reduced-motion`.
- Contraste alto sobre fondo grafito.

### Idioma

- Español.
- Configuración recomendada para Perú en WordPress.

---

## 8. Tareas de contenido pendientes

Detalladas en `docs/CONTENIDOS-PENDIENTES.md`:

- Datos de contacto reales.
- Dirección, horarios y enlaces de mapa.
- Redes sociales.
- Documentos legales y Libro de Reclamaciones.
- Vídeo y poster definitivos en la Biblioteca de Medios.
- Fotografías de cada modelo.
- Especificaciones validadas por MOTOPART TOTO.
- Promociones reales con fechas.
- Proyectos y clientes autorizados.
- Eventos reales.
- Publicaciones sociales reales.

---

## 9. Pruebas realizadas

- `php -l` sobre todos los archivos PHP: sin errores.
- Validación de `theme.json` como JSON.
- `node --check` sobre `main.js` y `admin.js`: sin errores.
- Verificación de llaves de apertura/cierre en CSS.
- Revisión estática de funciones propias y llamadas.
- Revisión de enlaces internos generados con funciones de WordPress.

### Pruebas pendientes en entorno WordPress

- Activación del plugin y del tema.
- Creación automática de páginas y términos.
- Configuración de la portada con vídeo real.
- Navegación del catálogo y filtros.
- Gestión de promociones vencidas.
- Carga de galerías y fichas PDF.
- Responsive en escritorio, tablet y móvil.
- Revisión visual con contenido real.

---

## 10. Próximos pasos recomendados

1. Instalar en un entorno de staging con WordPress 6.2+ y PHP 7.4+.
2. Ejecutar la lista de pruebas pendientes.
3. Cargar el vídeo y las fotografías reales.
4. Configurar datos de contacto y legales.
5. Validar los textos comerciales con MOTOPART TOTO.
6. Revisar el sitio en dispositivos reales.
7. Implementar la Etapa 2 según `docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md`.
