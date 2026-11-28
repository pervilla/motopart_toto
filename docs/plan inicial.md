# PROYECTO: DESARROLLO DEL SITIO WEB DE MOTOPART TOTO CON WORDPRESS

## 1. ROL Y OBJETIVO

Actúa como arquitecto de software, desarrollador senior especializado en WordPress, PHP, MySQL, JavaScript, CSS y diseño frontend moderno.

Tu misión es desarrollar el nuevo sitio web de **MOTOPART TOTO S.A.C.**, utilizando WordPress como CMS, tomando como referencia los diseños generados con Google Stitch y las especificaciones funcionales y visuales descritas en este documento.

No quiero una simple conversión del HTML a WordPress. Quiero un sitio web profesional, moderno, rápido, administrable, responsive y preparado para crecer.

Debes implementar el sitio web real, con plantillas dinámicas y funcionalidades de administración, no solamente generar una maqueta estática.

El desarrollo tendrá dos etapas:

- **ETAPA 1:** Sitio web institucional y comercial administrable en WordPress.
- **ETAPA 2:** Sistema de consultas, solicitudes de cotización y seguimiento comercial.

Implementa completamente la primera etapa. Deja documentada y técnicamente preparada la arquitectura de la segunda, pero no desarrolles todavía el sistema de cotizaciones.

---

## 2. MATERIAL DE REFERENCIA

Antes de programar, localiza y analiza los archivos disponibles en el proyecto.

Los archivos de referencia son:

- `code(1).html`: diseño reciente de la sección de Soluciones Institucionales generado con Stitch.
- `code.html`: diseño anterior de la página principal, si está disponible.
- `Yamaha Motor Argentina.mhtml`: captura de referencia visual del sitio oficial de Yamaha Argentina.
- Vídeo promocional de Yamaha YZF-R25 de 1280 × 720 píxeles, que se utilizará en el Home.
- Logotipo oficial de MOTOPART TOTO y demás fotografías que proporcione el cliente.

Si los archivos tienen otros nombres, identifica su contenido antes de utilizarlos.

### Cómo utilizar las referencias

**Diseño Stitch:**
Utilízalo para recuperar composiciones, secciones, jerarquías, componentes e ideas visuales. No copies indiscriminadamente su código.

El archivo `code(1).html` representa principalmente una página de soluciones institucionales. Debe servir como referencia de esa página interna, no como estructura de todo el sitio.

**Yamaha Motor Argentina:**
Utiliza su captura para estudiar su navegación, presentación de motocicletas, categorías, banners promocionales, novedades, postventa, concesionarios y experiencia comercial.

No copies su código fuente, imágenes protegidas ni elementos de identidad exclusivos.

**Identidad MOTOPART TOTO:**
Utiliza los logotipos y fotografías reales proporcionados. No reemplaces el logotipo por imágenes genéricas ni lo recrees mediante texto.

Si faltan fotografías, utiliza espacios visuales provisionales claramente identificados y administrables.

No utilices enlaces temporales de imágenes de Stitch como recursos definitivos de producción.

---

## 3. IDENTIDAD Y DIRECCIÓN VISUAL

La propuesta debe transmitir:

- Pasión por las motocicletas.
- Tecnología.
- Movimiento.
- Diseño deportivo.
- Innovación.
- Confianza.
- Cercanía comercial.

Concepto institucional: **Evolucionamos contigo.**

Dirección visual:

**PREMIUM MOTORSPORT / MODERN DIGITAL EXPERIENCE**

Referencias conceptuales:
- Apple: presentación editorial, vídeos protagonistas, fotografías amplias, titulares grandes, espacios limpios y animaciones elegantes.
- Yamaha Argentina: espíritu deportivo, categorías de productos, campañas, postventa y personalidad Yamaha.
- MOTOPART TOTO: identidad propia, atención comercial, personalización de motocicletas y soluciones institucionales.

Paleta sugerida:
- Negro grafito.
- Blanco.
- Gris claro y oscuro.
- Rojo Yamaha como acento.

Tipografías:
- Montserrat para titulares.
- Inter para textos.

Evitar un diseño empresarial tradicional, exceso de tarjetas, exceso de azul institucional, apariencia de dashboard y grandes bloques de texto.

La experiencia debe sentirse como un sitio moderno de motociclismo, no como un portal administrativo.

---

## 4. ARQUITECTURA DE WORDPRESS

Implementar una arquitectura organizada y mantenible.

### Tema personalizado

Crear un tema propio:

`wp-content/themes/motopart-toto/`

Debe contener, según corresponda:

- `style.css`
- `functions.php`
- `theme.json`
- `header.php`
- `footer.php`
- `front-page.php`
- `page.php`
- `single.php`
- `archive.php`
- Plantillas específicas para los tipos de contenido.
- `template-parts/`
- `inc/`
- `assets/css/`
- `assets/js/`
- `assets/images/`
- `assets/fonts/`, cuando se utilicen fuentes locales.

Separar claramente estructura, presentación, estilos, funcionalidades y componentes reutilizables.

Utilizar Gutenberg para que las páginas y sus contenidos puedan editarse desde WordPress.

Implementar patrones o bloques reutilizables para las secciones principales del Home.

### Plugin propio

Crear:

`wp-content/plugins/motopart-core/`

Este plugin debe contener las funcionalidades que no deben depender del tema visual:

- Custom Post Types.
- Taxonomías.
- Campos personalizados.
- Página de configuración general.
- Configuraciones comerciales.
- Datos de contacto.
- Redes sociales.
- Configuración del vídeo principal.
- Funcionalidades específicas del negocio.

Los datos deben mantenerse aunque en el futuro se cambie el tema.

No depender de plugins comerciales de pago para las funciones esenciales. Puedes utilizar plugins existentes si ya están instalados y disponibles, pero no asumir que el cliente dispone de licencias premium.

---

## 5. ETAPA 1: SITIO WEB ADMINISTRABLE

### 5.1. Página de inicio

Desarrollar un Home moderno, atractivo y audiovisual.

El elemento principal será el vídeo de la Yamaha YZF-R25 de 1280 × 720 píxeles.

#### Requerimientos del vídeo

El vídeo deberá administrarse desde WordPress mediante la Biblioteca de Medios.

Crear campos configurables para:

- Archivo de vídeo principal.
- Imagen de portada o poster.
- Vídeo alternativo para dispositivos móviles, opcional.
- Título principal.
- Texto secundario.
- Botón principal.
- Botón secundario.

Comportamiento:

- Ancho adaptable al 100 % del contenedor.
- Conservar proporción 16:9.
- No deformar ni estirar el vídeo.
- Utilizar una composición visual inmersiva.
- En escritorio, permitir una presentación cinematográfica de gran tamaño.
- En móviles, evitar que el recorte oculte la motocicleta. Si es necesario, conservar la proporción 16:9 o utilizar un recurso específico para móvil.
- Reproducción automática, silenciada, en bucle y con `playsinline`.
- Utilizar `preload="metadata"` o una estrategia equivalente para evitar descargas innecesarias.
- Mostrar una imagen poster mientras carga.
- Tener una alternativa estática para conexiones lentas o navegadores incompatibles.
- Respetar `prefers-reduced-motion` y las preferencias de accesibilidad.
- No incluir audio automático.
- No colocar textos dentro del vídeo.

El título inicial sugerido:

**Evolucionamos contigo.**

Texto secundario:

La pasión por Yamaha se vive en cada recorrido. Descubre motocicletas, accesorios y soluciones para cada camino.

Botones:
- Explorar motocicletas.
- Cotizar por WhatsApp.

El contenido de texto debe poder modificarse desde el administrador.

### 5.2. Secciones del Home

Desarrollar las siguientes secciones:

1. Hero audiovisual con vídeo Yamaha YZF-R25.
2. Categorías de motocicletas.
3. Modelos destacados.
4. Personalización de motocicletas.
5. Soluciones institucionales.
6. Promociones y campañas vigentes.
7. Repuestos y accesorios.
8. Servicio técnico y postventa.
9. Experiencias y comunidad.
10. Novedades y redes sociales.
11. Presentación de MOTOPART TOTO.
12. Contacto y footer.

Cada sección debe tener una composición visual propia. No convertir todo el Home en una sucesión de tarjetas repetitivas.

Las secciones deben poder activarse, desactivarse y actualizarse desde WordPress.

### 5.3. Catálogo de motocicletas

Crear un Custom Post Type:

`motocicleta`

Cada motocicleta tendrá:

- Nombre del modelo.
- Imagen principal.
- Galería de fotografías.
- Categoría o segmento.
- Descripción corta.
- Descripción completa.
- Cilindrada.
- Especificaciones técnicas.
- Características destacadas.
- Ficha técnica PDF, opcional.
- Estado de publicación.
- Indicador de modelo destacado.
- Orden de presentación.

Taxonomías sugeridas:
- Urbana.
- Sport.
- Naked.
- Doble propósito.
- Otros segmentos que se necesiten.

Crear:
- Página de catálogo.
- Filtros por categoría.
- Página individual de cada modelo.
- Productos relacionados.
- Botón de consulta.
- Botón de WhatsApp con mensaje contextualizado.

No es necesario implementar carrito de compras, pagos ni checkout.

No inventar precios ni disponibilidad.

### 5.4. Personalización

Crear una sección comercial propia para presentar motocicletas personalizadas y equipadas.

Mostrar:
- Accesorios.
- Baúles y maleteros.
- Parrillas.
- Soportes.
- Equipamiento para trabajo.
- Personalización para uso particular.
- Adaptaciones según requerimientos.

Permitir que el administrador agregue fotografías, descripciones, categorías y proyectos.

Incluir galerías visuales y llamadas a la acción.

### 5.5. Soluciones institucionales

Crear una página interna completa para:

- Serenazgo.
- Policía.
- Instituciones.
- Empresas.
- Flotas corporativas.

Presentar las posibilidades de equipamiento y personalización:
- Balizas y luces.
- Sirenas y megáfonos.
- Defensas.
- Maleteros.
- Parabrisas.
- Soportes.
- Rotulado.
- Accesorios y equipamiento especializado.

Incluir:
- Introducción visual.
- Segmentos de atención.
- Galería de motocicletas equipadas.
- Descripción de componentes.
- Proceso de trabajo.
- Proyectos o casos de referencia.
- CTA de solicitud de cotización institucional.

Esta página debe verse moderna, comercial y visual. No debe parecer un expediente de licitación ni un dashboard empresarial.

IMPORTANTE: no publicar como verdaderos los datos ficticios del diseño de Stitch, como cantidades de motos entregadas, estadísticas, homologaciones, certificaciones, entidades clientes, contratos o especificaciones que no hayan sido confirmados por MOTOPART TOTO.

Dejar estos contenidos pendientes de validación cuando corresponda.

### 5.6. Promociones

Crear el Custom Post Type:

`promocion`

Campos:
- Título.
- Imagen de campaña.
- Descripción.
- Beneficios.
- Condiciones.
- Fecha de inicio.
- Fecha de finalización.
- Estado.
- Modelo relacionado.
- Orden de presentación.

Mostrar únicamente las promociones vigentes y publicadas.

Las promociones vencidas no deben aparecer como activas.

### 5.7. Repuestos y accesorios

Crear páginas y categorías administrables para presentar:
- Repuestos.
- Accesorios.
- Lubricantes.
- Equipamiento.
- Marcas disponibles, si corresponde.

En esta primera etapa se trata de un catálogo informativo y comercial, no de una tienda virtual.

### 5.8. Servicio técnico

Crear una página visual que permita administrar:
- Descripción de servicios.
- Fotografías del taller.
- Mantenimientos.
- Servicios disponibles.
- Información de atención.
- Llamadas a la acción.

No inventar certificaciones de técnicos, herramientas ni capacidades del taller.

### 5.9. Experiencias y comunidad

Crear un Custom Post Type:

`evento`

Campos:
- Título.
- Imagen.
- Descripción.
- Fecha.
- Ubicación.
- Enlace de inscripción o información.
- Estado del evento.
- Galería.

Mostrar eventos próximos y un archivo de experiencias anteriores.

Incluir Track Days, test rides, lanzamientos y actividades solamente cuando existan contenidos reales.

### 5.10. Proyectos y entregas

Crear un Custom Post Type:

`proyecto`

Orientado a motocicletas personalizadas, entregas y soluciones institucionales.

Campos:
- Nombre del proyecto.
- Categoría.
- Modelo de motocicleta.
- Galería.
- Descripción.
- Equipamiento instalado.
- Fecha.
- Cliente o institución, únicamente cuando exista autorización para publicarlo.

### 5.11. Redes sociales

Crear una sección administrable para mostrar publicaciones de Facebook y TikTok.

Permitir:
- Seleccionar plataforma.
- Título.
- Imagen o miniatura.
- Texto breve.
- Fecha.
- Enlace a la publicación original.
- Indicador de publicación destacada.

No inventar estadísticas, reproducciones, comentarios, likes o publicaciones.

No depender de un feed externo que pueda dejar de funcionar. Priorizar una integración estable mediante mecanismos oficiales, o tarjetas manuales con enlaces a las publicaciones originales.

### 5.12. Nosotros y contacto

Crear páginas administrables.

Incluir:
- Descripción de la empresa.
- Concepto institucional.
- Información comercial.
- Teléfonos.
- Correo.
- Direcciones.
- Horarios.
- Redes sociales.
- Mapa o enlaces de ubicación.

Los datos de contacto deben configurarse en un único lugar desde el administrador.

No dejar números ficticios ni direcciones de ejemplo en producción.

Agregar enlaces para políticas de privacidad, términos y Libro de Reclamaciones, utilizando las direcciones y documentos que proporcione la empresa.

---

## 6. PANEL DE ADMINISTRACIÓN

La administración de WordPress debe estar preparada para usuarios no técnicos.

Crear una experiencia sencilla para gestionar:

- Motocicletas.
- Promociones.
- Proyectos.
- Eventos.
- Personalización.
- Contenidos del Home.
- Galerías.
- Redes sociales.
- Datos de contacto.
- Enlaces.
- Vídeo principal.

El administrador debe poder cambiar la imagen principal y el vídeo del Home sin modificar código.

Utilizar etiquetas y campos en español.

Organizar los menús para que el personal encuentre fácilmente cada tipo de contenido.

Los editores de contenido no deben necesitar permisos de administrador del sistema para publicar o actualizar información.

---

## 7. ETAPA 2: SISTEMA DE CONSULTAS Y COTIZACIONES

NO implementar todavía esta etapa, pero diseñar la arquitectura para que pueda añadirse posteriormente sin reconstruir el sitio.

Documentar cómo se desarrollará:

### Consultas particulares
- Consulta de motocicletas.
- Consulta de disponibilidad.
- Consulta de accesorios.
- Personalización de motocicletas.
- Servicio técnico.

### Cotizaciones institucionales
Formulario con:
- Institución o empresa.
- Nombre del responsable.
- Cargo.
- Correo.
- Teléfono.
- Cantidad de motocicletas.
- Tipo de motocicleta o cilindrada.
- Equipamiento requerido.
- Descripción del requerimiento.
- Adjuntar TDR o documentos PDF.

### Administración comercial
Prever:
- Registro de solicitudes.
- Código de seguimiento interno.
- Fecha de recepción.
- Categoría de solicitud.
- Responsable comercial.
- Estado de atención.
- Observaciones.
- Historial de cambios.
- Exportación de solicitudes.

Estados sugeridos:
- Recibida.
- En revisión.
- Pendiente de información.
- Cotización enviada.
- Cerrada.

### Integraciones futuras
Dejar documentados los puntos de integración con:
- Correo corporativo.
- WhatsApp Business.
- CRM, si se decide utilizar uno.
- Notificaciones al equipo comercial.

Considerar seguridad, protección de datos personales, consentimiento, validación de archivos, protección antispam y registro de actividad.

No desarrollar todavía pagos en línea, carrito ni checkout.

Crear un documento:

`docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md`

Este documento debe describir arquitectura, flujo de trabajo, datos, pantallas, seguridad y etapas de implementación.

---

## 8. REQUISITOS TÉCNICOS Y CALIDAD

### WordPress y PHP
- Utilizar prácticas actuales de desarrollo WordPress.
- Respetar la versión de PHP y WordPress disponible en el entorno.
- Mantener compatibilidad con el hosting objetivo.
- No modificar archivos del núcleo de WordPress.
- Separar funciones del tema y del plugin propio.

### Frontend
- HTML semántico.
- CSS responsive.
- JavaScript modular y mínimo.
- No depender de Tailwind CDN para producción.
- No cargar librerías innecesarias.
- No utilizar jQuery si no resulta necesario.
- Animaciones suaves y optimizadas.
- Evitar desplazamientos visuales durante la carga.

### Seguridad
- Sanitizar entradas.
- Escapar las salidas.
- Utilizar nonces cuando corresponda.
- Aplicar permisos y capacidades.
- Proteger formularios y operaciones administrativas.
- Validar archivos subidos.
- No almacenar credenciales en el repositorio.
- No dejar información sensible expuesta.

### Rendimiento
- Optimizar fotografías.
- Utilizar WebP o AVIF cuando sea compatible.
- Implementar lazy loading en imágenes fuera de pantalla.
- Priorizar la carga del contenido principal.
- No precargar vídeos pesados innecesariamente.
- Utilizar poster para el vídeo.
- Reducir CSS y JavaScript.
- Preparar caché y optimización de recursos.

### SEO
- URLs amigables.
- Títulos y descripciones editables.
- Etiquetas Open Graph.
- Sitemap.
- Canonical.
- Textos alternativos.
- Datos estructurados del negocio únicamente con información verificada.
- Arquitectura de encabezados correcta.

### Accesibilidad
- Navegación con teclado.
- Contraste adecuado.
- Etiquetas accesibles.
- Foco visible.
- Textos alternativos.
- Respeto por las preferencias de movimiento reducido.

### Idioma
El sitio debe estar en español y configurado para Perú.

---

## 9. METODOLOGÍA DE TRABAJO

Trabaja de forma ordenada y no te limites a entregar recomendaciones.

### Fase A: Auditoría inicial
1. Examina toda la estructura del proyecto.
2. Identifica si ya existe WordPress instalado.
3. Revisa PHP, base de datos, dependencias y herramientas disponibles.
4. Identifica archivos de diseño, recursos y vídeos.
5. Evalúa qué se puede reutilizar.
6. Detecta riesgos o incompatibilidades.

No sobrescribas ni elimines archivos existentes sin analizar su función.

### Fase B: Plan de implementación
Genera:
`docs/PLAN-IMPLEMENTACION.md`

Debe contener arquitectura, estructura de archivos, componentes, contenido administrable y tareas.

### Fase C: Implementación
Construye el tema personalizado y el plugin.

Implementa las páginas, tipos de contenido, campos, menús, configuraciones y recursos.

El Home debe utilizar datos dinámicos de WordPress y no contenido HTML estático.

### Fase D: Pruebas
Verifica:
- Errores PHP.
- Plantillas.
- Navegación.
- Responsive.
- Gestión de contenidos.
- Carga de imágenes.
- Configuración del vídeo.
- Enlaces.
- Seguridad básica.
- Compatibilidad de las funciones administrativas.

Si existe un navegador o herramienta de pruebas visuales disponible, realiza pruebas en escritorio y móvil.

### Fase E: Documentación
Genera:
- `README.md`: instalación y configuración.
- `docs/ARQUITECTURA.md`: arquitectura del sitio.
- `docs/ADMINISTRACION.md`: guía para el personal que administrará el contenido.
- `docs/CONTENIDOS-PENDIENTES.md`: datos e imágenes que debe proporcionar o confirmar el cliente.
- `docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md`: especificación de la segunda etapa.

---

## 10. CRITERIOS DE ACEPTACIÓN

La primera etapa estará terminada cuando:

1. WordPress ejecute el tema personalizado sin errores.
2. El sitio tenga una portada moderna y responsive.
3. El vídeo YZF-R25 se pueda administrar desde WordPress.
4. La navegación funcione correctamente.
5. Las páginas principales existan y compartan identidad visual.
6. Las motocicletas se gestionen desde el administrador.
7. Las promociones puedan publicarse y vencer automáticamente.
8. Los proyectos, eventos y contenidos se puedan actualizar sin programar.
9. Los datos generales de contacto se administren desde un único lugar.
10. El sitio no muestre información ficticia ni enlaces rotos.
11. El contenido esté preparado para crecer en una segunda etapa.
12. Exista documentación suficiente para instalarlo, administrarlo y mantenerlo.

---

## 11. INSTRUCCIÓN FINAL

Prioriza la calidad del resultado y la mantenibilidad del código.

No conviertas el sitio en una plantilla genérica de concesionario.

No publiques datos comerciales ficticios tomados de las maquetas de Stitch.

No implementes funcionalidades que aparenten funcionar cuando todavía no tienen backend.

No desarrolles la segunda etapa antes de completar la primera.

Si falta algún recurso, continúa con un espacio provisional administrable y registra el pendiente en la documentación.

Comienza auditando el proyecto y los recursos disponibles. Después implementa la primera etapa completa, ejecuta las pruebas y documenta el resultado.

**El objetivo es tener una verdadera plataforma WordPress de MOTOPART TOTO, moderna, comercial, audiovisual, administrable y preparada para crecer.**