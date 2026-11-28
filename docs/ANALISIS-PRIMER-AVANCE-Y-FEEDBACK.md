# Primer avance de MOTOPART TOTO: qué falta y qué quiere decir el cliente

**Proyecto:** sitio WordPress de MOTOPART TOTO S.A.C. (distribuidor Yamaha, Perú)
**Fecha del análisis:** 28 de noviembre de 2026
**Base:** código en `wp-content/` (tema `motopart-toto`, plugin `motopart-core`), documentación en `docs/`, recursos en `assets-provided/`, referencias en `references/`.
**Comentario recibido del cliente:** «Falta autonomía» · «Cambiar colores»

---

## 1. Resumen ejecutivo

1. **La entrega es una vitrina bien construida, pero no un canal de venta.** Tiene 12 secciones de portada, 5 tipos de contenido y 6 plantillas de página administrables, pero **cero formularios públicos, cero precios, cero stock y cero medición**. Todos los llamados comerciales terminan en WhatsApp con un mensaje genérico.
2. **«Falta autonomía» se explica sobre todo por eso:** la web no puede atender, cotizar ni convertir sin una persona detrás. Hay dos lecturas alternativas (autonomía de la moto = rendimiento; autonomía del negocio = que el equipo no dependa del desarrollador), y una prueba de una semana permite descartarlas.
3. **«Cambiar colores» tiene una causa visible en los propios archivos:** el logotipo es **68 % azul `#26348C`** y la web no usa ese azul en ningún lugar; además el único recurso fotográfico entregado es una **foto de estudio con fondo blanco**, incompatible con un tema casi negro.
4. **El benchmark deja al sitio por debajo del estándar del ecosistema Yamaha en Perú.** El sitio oficial de Yamaha ya captura el lead con un formulario (documento, celular, distrito y concesionario) y muestra precio en USD y soles con tipo de cambio referencial; Global Go publica la cuota semanal. La web del distribuidor no tiene nada de eso.
5. **Recomendación:** cerrar primero la «prueba de autonomía» (paleta + formulario de cotización + precio/cuota + medición) y después construir la Etapa 2. Sin datos comerciales confirmados, cualquier intento de autonomía se percibe como información falsa.
6. **Riesgo de marca:** el logotipo se muestra recortado en un círculo de 44 px sobre fondo negro, cuando las reglas de Yamaha exigen el logo a todo color sobre fondo blanco y sin recortes. Conviene confirmarlo con Yamaha Motor del Perú antes de publicar.

---

## 2. Qué hay realmente hoy (inventario verificable)

| Elemento | Estado | Evidencia |
| --- | --- | --- |
| Portada dinámica | 1 hero audiovisual + 11 secciones activables | `wp-content/themes/motopart-toto/front-page.php` |
| Catálogo de motos | Archivo + ficha, filtro por segmento por enlace (`?segmento=`), sin buscador, sin orden, sin precio | `archive-motocicleta.php:31-39`, `single-motocicleta.php` |
| Tipos de contenido | Motocicleta, promoción, proyecto, evento, publicación social | `wp-content/plugins/motopart-core/includes/content-types.php` |
| Páginas con plantilla | Personalización, soluciones institucionales, repuestos, servicio técnico, nosotros, contacto | `page-*.php` |
| Campos de negocio | Teléfono, WhatsApp, correo, dirección, horario, redes, legales, hero, visibilidad de secciones | `includes/settings.php`, `helpers.php:21-107` |
| **Precio / stock / cuota / financiamiento** | **No existen como campos** (solo `fuel_price` para la calculadora) | búsqueda `precio|stock|price` en el plugin |
| **Formularios públicos** | **Ninguno** (solo el formulario de ajustes en el admin) | `page-contacto.php`, `template-parts/home/contacto.php` |
| **Analítica / consentimiento** | **Ninguno** (sin GA4, sin píxeles, sin aviso de cookies) | búsqueda `gtag|analytics|consent` |
| Calculadora de combustible | Existe, solo en la ficha y solo si hay especificación «rendimiento/consumo» | `inc/template-tags.php:350-481`, `single-motocicleta.php:149-155` |
| Selector de color de la moto | Existe, requiere una foto por color | `single-motocicleta.php:53-72`, `main.js:159-188` |
| Accesibilidad base | Enlace de salto, foco visible, `prefers-reduced-motion` global, drawer con trampa de foco | `main.css:110-149`, `main.css` (media query final), `main.js:68-93` |
| Rendimiento | CSS 57 KB + JS 10 KB propios, `defer`, sin librerías | `inc/enqueue.php`, `assets/js/main.js` |
| Fuentes | Google Fonts externo (Inter + Montserrat, **8 pesos**, varios sin usar) | `inc/enqueue.php:29-33` |
| Contraste rojo sobre grafito | **4.07:1** — no cumple AA para texto normal (mínimo 4.5:1) | tema `#E60012` sobre `#0B0C10` |

> Nota importante: `references/screen.png` es la **maqueta de Stitch**, no el tema. El tema todavía no se ha validado visualmente con contenido real (lo dice el propio `docs/PLAN-IMPLEMENTACION.md:267-277`). Si el cliente ya vio esa captura, está opinando sobre la maqueta, no sobre el sitio.

---

## 3. «Falta autonomía»: qué puede significar

La frase es una evaluación, no un pedido. Es típico de un cliente que miró el sitio y pensó *«esto no me sirve para vender todavía»*. Hay tres lecturas; conviene confirmarlas en la reunión, pero se puede preparar el terreno con evidencia.

### Hipótesis A — La web no resuelve nada sola (autoservicio) · probabilidad alta (~65 %)

**Señal en el código:** los botones comerciales son enlaces a WhatsApp, a `tel:` o navegación interna; no existe ningún formulario.

- Hero: «Explorar motocicletas» (va al catálogo) y «Cotizar por WhatsApp» → `template-parts/home/hero.php:25-33`.
- Tarjeta de moto: «Ver modelo» y «Consultar» (WhatsApp) → `template-parts/cards/motocicleta.php:59-65`.
- Ficha: «Consultar disponibilidad» y «Hablar con un asesor» → `single-motocicleta.php:91-102, 176-179`.
- Contacto: no hay formulario; solo lista de canales y un botón de WhatsApp → `page-contacto.php:41-101`.
- Servicio técnico, repuestos, promociones, institucional: mismo patrón.

**Por qué eso se siente como «falta autonomía»:** el visitante no puede hacer nada sin abrir WhatsApp y esperar a una persona; el negocio no recibe nada si el visitante no escribe; y ustedes no saben cuántos visitantes hubo ni qué modelo miraron. La web depende de un humano para funcionar.

**Contraste con el ecosistema (benchmark):** el sitio oficial de Yamaha en Perú captura el lead dentro del sitio con un formulario de cotización que incluye **tipo y número de documento, nombres, apellidos, celular, correo, edad, método de pago y departamento/provincia/distrito/concesionario**; además muestra **precio en dólares y en soles con tipo de cambio referencial (TCR)** en la misma ficha. Global Go, que financia motos Yamaha, publica **«Desde S/ 272 semanales»** y preaprobación con DNI. La web de MOTOPART TOTO no tiene ninguno de esos mecanismos.

### Hipótesis B — El negocio no es autónomo (operación y datos) · probabilidad media (~20 %)

El sitio no entrega leads, no mide y no permite que el equipo comercial trabaje solo:

- Sin analítica: no se puede saber qué modelo tiene más interés ni de dónde llegan las visitas.
- Sin registro de consultas: todo vive en el WhatsApp de una persona.
- Sin precio ni stock: cada consulta exige preguntar a alguien.
- La actualización de contenido sí es autónoma (todo está en el admin), pero **el personal necesita capacitación** y un flujo claro para publicar specs, fotos, promociones y proyectos sin romper el diseño.

### Hipótesis C — «Autonomía» de la motocicleta (rendimiento / kilómetros) · probabilidad baja (~15 %)

Para un comprador peruano, «autonomía» es un dato de la moto: cuántos kilómetros rinde un tanque. La maqueta de referencia lo usa como argumento («Tanque 12L Gran Autonomía», `references/code(stitch-home).html:175`).

**Dato relevante:** ya existe una calculadora de combustible en la ficha (`single-motocicleta.php:149-155`), agregada en la actualización del 19/11. Si esa fue la interpretación que se le dio al comentario, **no resuelve la queja de negocio**: está enterrada al final de una ficha, depende de que alguien cargue el rendimiento en las especificaciones y no aparece en el catálogo, la portada ni el menú. Se puede convertir en algo visible en un día, pero solo si el cliente confirma que se refería a eso.

### Cómo desambiguar en 15 minutos

Mostrar el sitio en el celular y hacer estas preguntas, en este orden:

1. «Cuando dice que le falta autonomía, ¿se refiere a que la web debería **atender sola** al cliente (cotizar, mostrar precios, agendar), o a que **la ficha de cada moto** debería decir cuántos kilómetros rinde por tanque?»
2. «Si un cliente entra a las 11 de la noche y quiere saber el precio de la MT-03, ¿qué debería poder hacer sin escribirnos?»
3. «¿Quién responde hoy los WhatsApp? ¿Qué pasa si esa persona no está?»
4. «¿Le interesa saber cuántas personas vieron cada modelo y cuántas pidieron cotización?»

Si la respuesta a la 1 es «las dos» (habitual), el orden correcto es: primero autonomía comercial (formulario + precio/cuota + medición), después el dato de rendimiento en la ficha.

---

## 4. «Cambiar colores»: qué puede significar

### Hipótesis A — La web no se parece a la marca del cliente · probabilidad alta (~55 %)

**Evidencia dura:** el logotipo que entregó el cliente es **68 % azul `#26348C`**, con blanco y un rojo `#E50F17`. La web, en cambio, es grafito casi negro (`#0B0C10`) con rojo (`#E60012`). **El azul del logo no aparece en ninguna parte del sitio.**

Un dueño de negocio que ve su logo azul sobre una web negra y roja piensa, literalmente, «esos no son mis colores».

### Hipótesis B — Incumple la identidad de concesionario Yamaha · probabilidad media (~30 %)

La guía de identidad visual de concesionarios Yamaha trabaja con **tres bloques de color**:

| Bloque | Color oficial | Uso | Hex indicativo (RAL) |
| --- | --- | --- | --- |
| MOVE (polivalencia) | Blanco señal | Fondo base, panel de logotipo | `#EBEDEB` (RAL 9003) |
| RACE (competición) | Azul ultramar | Supersport, off-road, acentos Yamaha | `#002E7B` (RAL 5002) |
| FEEL (pasión) | Rojo tráfico | Hyper Naked, Sport Heritage, llamados de pasión | `#C80D12` (RAL 3020) |

Y reglas explícitas sobre el logotipo: **solo a todo color**, nunca en blanco y negro, sobre **fondo blanco**, con espacio libre equivalente a la altura de los diapasones, y el logo Yamaha **siempre primero** respecto al rótulo del concesionario.

**Lo que hace hoy el tema:**

- El logo se recorta en un círculo de 44 px con `object-fit: cover` (`main.css:313-319`), es decir **se cortan las esquinas del logotipo** (el wordmark y el sello).
- Va sobre un header grafito casi negro (`main.css:287-295`), no sobre fondo blanco.
- El logo es un JPEG cuadrado con fondo azul: no tiene transparencia, así que se ve como un azulejo azul pegado en el header.

### Hipótesis C — «Está muy oscuro» · probabilidad media (~15 %)

No hace falta teoría: el sitio es dark-first en todo. En un concesionario, la web se muestra muchas veces en el celular, a plena luz, y la mayoría de los sitios de motos en Perú (incluido el oficial) son claros. Además hay un problema práctico:

**La única fotografía entregada es una foto de estudio con fondo blanco** (`assets-provided/fotografias/2025__yzf_r25.webp`, 1200×899). En un hero oscuro, esa foto se ve como un rectángulo blanco o como una moto flotando en gris. El tema la usa además como póster del hero (`assets/images/hero-poster.webp` es el mismo archivo). **El diseño oscuro pelea con los recursos que el cliente ya tiene.**

### Propuesta visual: tres direcciones para decidir

![Comparativa de paletas sobre el sitio real](paleta/comparativa-desktop.png)

| | Actual | Opción A · Corporativo claro | Opción B · Azul nocturno | Opción C · Claro con rojo |
| --- | --- | --- | --- | --- |
| Fondo | `#0B0C10` | `#FFFFFF` / panel `#F5F7FC` | `#0A0D17` | `#FFFFFF` |
| Principal | `#E60012` | `#26348C` (azul del logo) | `#2E44B8` | `#D60F16` |
| Acento | `#E60012` | `#E50F17` (rojo del logo) | `#E50F17` | `#D60F16` |
| Contraste texto principal | 15.2:1 | 18.2:1 | 15.9:1 | 18.2:1 |
| Contraste botón | 4.80:1 | 10.76:1 | 7.97:1 | 5.33:1 |
| Encaje con el logo | Ninguno (no usa el azul) | Alto | Alto en color, medio en fondo | Medio |
| Encaje con las fotos de fondo blanco | Malo | Alto | Medio | Alto |
| Riesgo de marca Yamaha | Alto (parece otra marca) | Bajo | Medio | Medio |
| Esfuerzo de implementación | — | 2-3 días | 2-3 días | 1-2 días |

**Recomendación:** presentar **A** como propuesta principal y **B** como alternativa «premium». C no resuelve la causa raíz (sigue sin usar el azul del logo), pero sirve si el cliente dice «no quiero tocar el rojo, solo aclarar». El detalle técnico de los tokens está en `docs/paleta/OPCION-A-tokens.md`.

**Decisiones que necesitan al cliente (no las puede tomar el diseñador):**

1. ¿La web debe sentirse «showroom luminoso» (A/C) o «nocturna premium» (B)?
2. ¿El azul `#26348C` del logo es el color oficial de la empresa? ¿Existe un manual de marca?
3. ¿Yamaha Perú entrega el kit de concesionario (logo oficial + colores RAL)? Si sí, el azul de marca pasa a `#002E7B`.
4. ¿Tiene fotografías de las motos con fondo transparente o recortadas, además de las de estudio?

**Pedido concreto de recursos:** logotipo en **PNG o SVG con fondo transparente** (y versión horizontal), más el manual de marca si existe. El JPEG cuadrado no sirve para un header.

---

## 5. Lo que falta, por dimensión

Prioridad: **P1** = antes de la reunión o en la primera semana · **P2** = siguiente iteración · **P3** = Etapa 2.

### 5.1 Conversión y autoservicio (la autonomía real)

| # | Falta | Impacto | Esfuerzo | Prioridad |
| --- | --- | --- | --- | --- |
| 1 | Formulario de cotización dentro del sitio (modelo, datos, distrito, método de pago, consentimiento) con aviso por correo y registro en WP | Crítico: hoy no se captura ningún lead propio | 2-3 días | **P1** |
| 2 | Precio en USD y soles + TCR referencial, con fecha de actualización | Alto: es el dato que buscan | 1 día (si el cliente da datos) | **P1** |
| 3 | Cuota estimada «desde S/ X al mes/semana» | Alto: convierte el precio en decisión | 1-2 días | **P2** |
| 4 | Stock / disponibilidad por sede | Alto: evita viajes en vano | 2 días | **P2** |
| 5 | Buscador y filtros (segmento, cilindrada, uso, rango de precio) + orden | Medio | 2 días | **P2** |
| 6 | Agenda de taller y de test ride (fecha, hora, sede) con cupos simples | Alto en posventa | 3-4 días | **P2** |
| 7 | Comparador de 2-3 modelos | Medio (diferenciador) | 2 días | **P3** |
| 8 | Simulador de crédito (inicial, plazo, tasa referencial) | Alto (diferenciador: no lo tiene ningún concesionario peruano) | 3 días | **P3** |
| 9 | Carrito de cotización + panel de consultas (Etapa 2) | Alto | 2-3 semanas | **P3** |

### 5.2 Confianza y cumplimiento

| # | Falta | Por qué importa |
| --- | --- | --- |
| 1 | Libro de Reclamaciones enlazado (obligatorio en Perú) | Riesgo legal y de credibilidad |
| 2 | Política de privacidad y términos | Obligatorio si se capturan datos (formulario) |
| 3 | Aviso de cookies / consentimiento | Obligatorio si se instala analítica |
| 4 | Datos reales: RUC, razón social, dirección, mapa, horario | La web hoy muestra espacios provisionales |
| 5 | Garantía Yamaha visible en la ficha | Reduce fricción de compra |
| 6 | Fotos reales del local, del taller y del equipo | La confianza de un distribuidor es física |
| 7 | Reseñas de Google / testimonios autorizados | Prueba social |
| 8 | Verificación del uso del sello «Concesionario Exclusivo» con Yamaha Perú | El propio logo afirma exclusividad: hay que poder sustentarlo |

### 5.3 Medición y operación

| # | Falta | Por qué importa |
| --- | --- | --- |
| 1 | GA4 + eventos: clic WhatsApp, envío de formulario, clic en teléfono, vista de ficha, clic en precio | Sin esto no se sabe qué funciona |
| 2 | Registro centralizado de consultas (CPT + correo + WhatsApp) | Que el lead no viva en un celular |
| 3 | Panel simple de consultas con estados (nuevo / contactado / cerrado) | Operación comercial |
| 4 | Capacitación y manual de 2 páginas para publicar contenido | Autonomía del equipo |
| 5 | Respaldo, actualizaciones y monitoreo del hosting | Continuidad |
| 6 | SEO local: ficha de Google Business Profile, NAP consistente | Búsquedas «yamaha + ciudad» |

### 5.4 Contenido

Ya está bien documentado en `docs/CONTENIDOS-PENDIENTES.md`; lo que falta es **ponerle fecha y dueño**. Los bloqueantes para publicar son: datos de contacto, precios autorizados, especificaciones validadas, fotos por modelo y por color, fichas PDF, documentos legales y autorizaciones de proyectos/clientes.

### 5.5 Técnico (auditoría del código)

Ver el anexo técnico al final. Los puntos que más afectan la percepción de calidad son:

- **Todos los CTA de WhatsApp apuntan a `https://wa.me/` si el número no está configurado**: los botones se ven igual, pero no llevan a nadie. Es el hallazgo más grave porque anula el único canal de conversión.
- Rojo `#E60012` sobre grafito = **4.07:1** (falla AA para texto normal) y el hover del botón principal, blanco sobre `#FF1A2A`, cae a **3.87:1**.
- El enlace de WhatsApp del header queda **sin nombre accesible** en móvil (el texto se oculta y el SVG es decorativo).
- Logotipo recortado en círculo y sobre fondo oscuro.
- Póster del hero desalineado con el tema (foto de fondo blanco sobre hero negro).
- El vídeo del hero se autodescarga antes de que el JS elija la fuente móvil, con riesgo de doble descarga.
- Imágenes sin `srcset`: la tarjeta declara 720×460 pero la foto real es 1200×899.
- Sin formulario, sin `color-scheme`, sin `container queries`, sin `<dialog>` nativo.

---

## 6. Benchmark: el estándar que el cliente probablemente tiene en la cabeza

| Funcionalidad | Yamaha Motor del Perú | Global Go (financia Yamaha) | Evethor (concesionario) | MOTOPART TOTO hoy |
| --- | --- | --- | --- | --- |
| Precio en USD y soles + TCR | Sí | Sí | No aplica | **No** |
| Cuota semanal/mensual visible | No | Sí («Desde S/ 272») | No | **No** |
| Formulario de cotización en el sitio | Sí (documento, celular, distrito, concesionario) | Sí (financiamiento) | Formulario de contacto | **No** |
| Ficha técnica por pestañas | Sí | Sí | — | Sí (specs planas) |
| Selector de colores | Sí | Sí | — | Sí (si hay fotos) |
| Comparador de modelos | Sí (enlace) | No | — | **No** |
| Test ride | Sitio aparte | No | — | **No** |
| Ubicador de talleres | Sí (mapa) | No | No | **No** |
| Repuestos | Catálogo tras formulario | No | **E-commerce completo** | Página informativa |
| WhatsApp | Sí | Sí | Sí | Sí (canal único) |
| Analítica / medición | — | — | — | **No** |

**Conclusión del benchmark:** el cliente no está comparando contra «una web bonita»; está comparando contra el sitio de Yamaha y contra la financiera que vende las mismas motos. Frente a ellos, este sitio se ve como un folleto.

---

## 7. Plan propuesto

### Fase 0 · Antes de la reunión (0.5 día)

- Preparar la demo en un celular y en una laptop, con contenido de muestra coherente.
- Llevar impresas o en pantalla: esta comparativa de paletas y la tabla de benchmark.
- Confirmar la lista de preguntas de la sección 8.

### Fase 1 · «Prueba de autonomía» (semana 1, 5-6 días)

1. **Paleta elegida + logo correcto** (2-3 días).
2. **Formulario de cotización** con los campos del benchmark + correo al equipo + registro en WP + aviso de privacidad (2-3 días).
3. **Campos de precio/TCR** y su visualización en ficha y tarjeta (1 día, condicionado a datos del cliente).
4. **GA4 + eventos** y aviso de cookies (1 día).
5. **Correcciones de accesibilidad y contraste** (1 día).

Con esto el cliente ya puede decir «la web captura sola» y ustedes pueden medir.

### Fase 2 · Autoservicio comercial (semanas 2-4)

- Buscador, filtros y orden del catálogo.
- Cuota estimada + página de financiamiento con simulador.
- Stock por sede.
- Agenda de taller y test ride.
- Ficha comercial completa: colores con foto, PDF, garantía, comparador.

### Fase 3 · Etapa 2 (4-6 semanas)

- Carrito de cotización, panel de consultas con estados, notificaciones, exportación, multi-sede.
- Integración con WhatsApp Business API o CRM si el volumen lo justifica.

**Lo que no conviene hacer todavía:** e-commerce con pagos, sincronización de inventario en tiempo real, configurador 3D, app o PWA. Sin datos comerciales confirmados, agregan costo y riesgo.

---

## 8. Guion para la reunión (20 minutos)

**Apertura (2 min):** «Preparé tres cosas: cómo se ve hoy, cómo se ve con los colores de su marca, y qué debería poder hacer un cliente sin hablar con nadie.»

**Bloque 1 · Colores (5 min).** Mostrar la comparativa. Preguntar:

1. ¿Cuál de las tres se parece más a lo que quiere?
2. El azul `#26348C` de su logo, ¿es el color de la empresa? ¿Tiene manual de marca?
3. ¿Yamaha le entrega material oficial de concesionario (logo, colores, tipografía)?
4. Las fotos que nos dio son de estudio con fondo blanco. ¿Tiene las motos recortadas o fotos del local?

**Bloque 2 · Autonomía (8 min).** Abrir el sitio oficial de Yamaha y mostrar el formulario de cotización. Preguntar:

5. ¿Quiere que el cliente pueda pedir una cotización aquí sin escribir por WhatsApp?
6. ¿Está autorizado a publicar precios? ¿En dólares, en soles o ambos? ¿Con cuota mensual?
7. ¿Cómo manejan hoy el stock: por sede, por modelo, actualizado a mano?
8. ¿Quién responde los WhatsApp y qué pasa fuera de horario?
9. ¿Quiere agendar citas de taller desde la web?

**Bloque 3 · Cierre (5 min).** Acordar tres cosas:

10. Un dueño por lado y una fecha para los contenidos que faltan (`docs/CONTENIDOS-PENDIENTES.md`).
11. Qué se publica en la Fase 1 y qué se deja para la Fase 2.
12. Autorización escrita para usar nombres de clientes/instituciones y el sello de exclusividad.

**Qué no preguntar:** «¿qué colores le gustan?» en abstracto (genera respuestas inútiles como «algo moderno»), ni «¿qué le falta?» (ya lo dijo: autonomía). Mostrar opciones concretas y pedir una elección.

---

## 9. Modern Web Guidance: cómo usarlo en la siguiente iteración

Chrome publicó **Modern Web Guidance**, un conjunto de *skills* que se instalan en el agente de código para que aplique prácticas modernas de la plataforma (accesibilidad, HTML nativo, CSS moderno, rendimiento) en lugar de patrones antiguos.

**Instalación (una vez, en la raíz del proyecto):**

```bash
npx modern-web-guidance@latest install
```

Luego se consulta por caso de uso, por ejemplo:

```bash
npx modern-web-guidance@latest search "modal dialog with focus trap and light dismiss"
npx modern-web-guidance@latest search "accessible required form field validation"
```

**Guías que aplican directamente a este proyecto:**

| Necesidad | Guía de Modern Web Guidance | Qué reemplaza en el tema |
| --- | --- | --- |
| Menú lateral móvil | `Navigation Drawer`, `Dialog`, `Light-Dismiss a Dialog` | `.drawer` con `div role="dialog"` y 90 líneas de JS (`main.js:1-94`) |
| Formulario de cotización | `Forms`, `Required Field Feedback`, `Validate Input After Interaction` | No existe hoy |
| Contraste y color | `Color`, `Contrast Color`, `Dark mode` | Tokens planos, rojo 4.07:1 |
| Tarjetas y grillas | `Responsive design`, `Size Aware Styling` (container queries) | Media queries de viewport |
| Animaciones | `Motion`, `Animate Element Entry and Exit` | `pulse` + hovers manuales |
| Carga de imágenes | `Performance` | Sin `srcset`, sin `fetchpriority` |

> En este entorno no fue posible lanzar un navegador headless (el sandbox bloquea los canales de proceso de Chrome), así que la auditoría es estática: lectura de código, cálculo de contraste con la fórmula WCAG y comparación con los criterios de las guías. La validación visual final debe hacerse en el navegador, sobre el sitio con contenido real.

---

## Anexo · Hallazgos técnicos priorizados

Auditoría estática sobre el tema y el plugin (sin instancia de WordPress disponible). Se complementó con una segunda revisión independiente del código; se conservan los hallazgos verificables. El detalle completo, con método, cálculos y checklist de verificación, está en `docs/ANEXO-AUDITORIA-TECNICA.md`.

| # | Severidad | Hallazgo | Evidencia | Corrección |
| --- | --- | --- | --- | --- |
| T1 | **Bloqueante (cond.)** | Si `whatsapp` está vacío (valor por defecto), **todos los CTA apuntan a `wa.me/` sin número**. Los botones se muestran igual; el aviso solo lo ven editores. | `helpers.php:182-192`; `header.php:15` | Validar número E.164; no renderizar el CTA sin número; aviso persistente en el admin |
| T2 | Alta | Logotipo recortado (círculo 44 px) sobre fondo oscuro | `main.css:313-319`, `header.php:34` | Logo completo, fondo blanco, sin recorte; pedir PNG/SVG |
| T3 | Alta | Rojo `#E60012` sobre `#0B0C10` = 4.07:1 (texto); hover del primario blanco sobre `#FF1A2A` = 3.87:1 | `main.css:16, 191-200`, `theme.json` | Token `--red-ink` (p. ej. `#FF5A66`) para texto; hover más oscuro (`#C40010`) |
| T4 | Alta | El enlace de WhatsApp del header queda **sin nombre accesible** en móvil: el texto se oculta, el SVG es decorativo y no hay `aria-label` | `header.php:61-64`; `main.css:407-409` | `aria-label` o texto `.sr-only` |
| T5 | Alta | Sin formulario de contacto/cotización (el único formulario público es el buscador, y solo en la página de resultados) | `page-contacto.php:83-99`; `search.php:19` | Formulario con nonce, validación, consentimiento y antispam |
| T6 | Alta | Póster del hero es una foto de fondo blanco sobre hero negro | `assets/images/hero-poster.webp` | Recorte con transparencia o hero claro |
| T7 | Alta | El vídeo del hero arranca con `autoplay` y `preload="metadata"` antes de que el JS elija la fuente móvil; después cambia `src` y llama `load()` (posible doble descarga) | `hero.php:38-51`; `main.js:100-119` | Quitar `autoplay` del HTML; `preload="none"`; póster con `fetchpriority="high"` |
| T8 | Media | Drawer: `Escape` se escucha en el propio drawer, `aria-hidden` se aplica antes de devolver el foco y el fondo no queda `inert` | `main.js:35-51, 68-70`; `header.php:126-128` | `<dialog>` nativo (`showModal()`) o corregir orden de foco, listener global e `inert` |
| T9 | Media | El enlace «Saltar al contenido» apunta a `<main>` sin `tabindex="-1"`: el foco no se mueve de forma fiable | `header.php:28`; `front-page.php:14` | `tabindex="-1"` en `<main>` + `scroll-margin-top` |
| T10 | Media | Los archivos saltan de `h1` a `h3` (las tarjetas usan `h3` sin un `h2` de sección) | `archive-motocicleta.php:24`; `cards/motocicleta.php:52` | `h2` visible o `.sr-only` para la grilla |
| T11 | Media | La galería de colores cambia imagen y `aria-pressed` pero no anuncia el cambio ni actualiza el `alt` | `single-motocicleta.php:60-70`; `main.js:159-188` | `role="status"` + `alt` con modelo y color |
| T12 | Media | Calculadora: `aria-live` anuncia cinco resultados en cada tecla, se rellena al cargar y los modos no usan `fieldset/legend` | `template-tags.php:434-478` | `fieldset/legend`, `<output>`, `aria-atomic`, debounce |
| T13 | Media | Google Fonts: 8 pesos (algunos sin uso), CSS que bloquea el render, sin `preload` ni fallback métrico | `enqueue.php:29-33` | 3 pesos por familia, autohospedadas, `size-adjust` |
| T14 | Media | Imágenes sin `srcset`; tamaño declarado no coincide con el real | `cards/motocicleta.php:29` (720×460 vs 1200×899) | `wp_get_attachment_image` con `sizes` |
| T15 | Media | Sin `color-scheme` ni `theme-color`: los controles nativos pueden verse claros en un sitio oscuro | `main.css:6-30`; `header.php:20-24` | `color-scheme` acorde a la paleta + `theme-color` |
| T16 | Media | `LocalBusiness` sin `openingHoursSpecification`, `geo`, `hasMap`, localidad ni código postal, aunque esos datos existen en ajustes | `seo.php:288-328` | Completar el schema y validar en Rich Results |
| T17 | Media | Consultas con `posts_per_page => -1` y filtrado/orden en PHP; promociones se consulta dos veces | `template-tags.php:606-831` | Límites en SQL, `meta_query`, `no_found_rows`, transients |
| T18 | Baja | Dos navegaciones principales (header + rail de escritorio) | `header.php:46-124` | Una sola navegación; el rail como decoración o eliminarlo |
| T19 | Baja | `search.php` existe pero no hay buscador visible en el sitio | `search.php:19` | Campo de búsqueda en header o catálogo |
| T20 | Baja | Calculadora de combustible: resultados en galones con equivalencia en litros sin jerarquía clara | `main.js:283-311` | Definir unidad principal (Perú: galón) |

**Lo que está bien y conviene mantener:** escapes y nonces, comprobación de capacidades, `defer` en el JS, `prefers-reduced-motion` global, enlace de salto, foco visible, `theme.json`, sitemap nativo y la separación entre tema y plugin.

---

## Archivos de este análisis

- `docs/ANALISIS-PRIMER-AVANCE-Y-FEEDBACK.md` — este documento.
- `docs/ANEXO-AUDITORIA-TECNICA.md` — auditoría completa (método, evidencias, checklist).
- `docs/paleta/comparativa-paletas.png` — comparativa visual de las tres paletas.
- `docs/paleta/OPCION-A-tokens.md` — tokens CSS listos para aplicar la opción recomendada.
- `docs/paleta/LEEME.md` — índice del material de paleta.
- `docs/paleta/*.html` y `docs/paleta/_board.py` — material de trabajo de la comparativa.
