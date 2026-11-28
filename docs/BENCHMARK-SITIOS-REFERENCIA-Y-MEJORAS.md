# Benchmark de sitios de referencia y qué agregar a MOTOPART TOTO

**Fecha:** 28 de noviembre de 2026
**Referencias:** cinco sitios, revisados en seis URL (MotoQuad se analizó en portada, ficha de modelo y formularios): Yamaha Motor Perú, Yamaha Corporation, SomosMoto, MotoQuad y Kasei Motors.
**Objetivo:** identificar patrones concretos que MOTOPART TOTO puede adoptar, con el lugar exacto del tema donde implementarlos y una estimación de esfuerzo.

> Metodología: revisión del HTML/contenido público de cada sitio (Yamaha Perú se accedió a través de un proxy de lectura porque bloquea el acceso directo). No se evaluó rendimiento de campo ni comportamiento con sesión iniciada. Los datos de cada sitio se citan al final.

---

## 1. Las tres conclusiones

1. **Yamaha Perú marca el mínimo institucional:** precio dual con TCR, ficha técnica por pestañas, selector de colores, comparador, cotizador con selección de concesionario, consentimiento de cookies y Libro de Reclamaciones. No es un diferenciador: es la línea base del ecosistema.
2. **Los concesionarios peruanos ganan con formularios cortos y WhatsApp contextual**, no con e-commerce. MotoQuad pide placa y kilometraje para el taller y deriva cada repuesto a un WhatsApp distinto; Kasei captura con 9 campos incluyendo urgencia y horario de llamada. Ninguno de los dos vende online.
3. **Lo que MOTOPART TOTO puede hacer mejor que todos:** ser el único que combina ficha seria + precio claro + cotizador + agenda de taller + contenido local, con un diseño muy superior. Hoy tiene el diseño y no tiene el circuito comercial.

---

## 2. Qué hace bien cada referencia

### 2.1 Yamaha Motor Perú — el estándar de marca

| Patrón | Cómo lo hace | ¿Aplica a MOTOPART? |
| --- | --- | --- |
| Mega-menú por categoría con modelo + frase + foto | «MT-03 ABS — 2026 321 cc» con imagen | Sí, si el catálogo crece a 15+ modelos |
| Rejilla de modelos con año y cilindrada | «Elige tu nueva Yamaha» | Sí, ya existe; falta año y cilindrada visibles |
| Ficha con pestañas | Resumen / Especificaciones / Colores | Sí, es la mejora más rentable de la ficha |
| Especificaciones en 5 grupos | Motor, dimensiones, frenos, transmisión, suspensión | Sí, hoy es una lista plana |
| Bloque de precio | `$ 5,099` + `S/ 17,592` + `TCR S/ 3.45` | Sí, con nota «precio referencial» |
| Comparador | «Comparar modelo» | Sí, en versión sin login |
| Cotizador | Formulario con documento, celular, distrito y concesionario | Sí |
| Servicios en portada | Repuestos / Talleres / Concesionarios | Sí |
| Cookie consent + Libro de Reclamaciones | Aviso explícito y enlace | **Obligatorio** |
| Test ride en sitio aparte | `pruebademanejoyamaha.com` | Sí, como formulario propio |

**Lo que no conviene copiar:** la mega-navegación con decenas de enlaces (abruma y pesa), el carrusel automático del hero y la ausencia de cuotas (el precio en soles sin cuota obliga a calcular).

### 2.2 Yamaha Corporation (yamaha.com/en) — narrativa de marca

Es el sitio corporativo de Yamaha *Corporation* (instrumentos musicales), no de Yamaha Motor. Aporta tres ideas:

- **Una promesa de marca como eje:** «MAKE WAVES» con tres variantes que rotan en el hero. MOTOPART ya tiene «Evolucionamos contigo»; puede usarlo igual de sistemáticamente (portada, nosotros, fichas, redes).
- **Un centro de historias:** noticias, «topics», historias de producto. Es el equivalente a un blog con criterio editorial.
- **Página de accesibilidad declarada** y enlaces legales completos (términos, privacidad, accesibilidad). Señal de seriedad que casi ningún concesionario peruano tiene.

### 2.3 SomosMoto — el portal que resuelve la compra

Es el más avanzado del grupo y el más cercano a lo que significa «autonomía»:

- **Precio en dólares y soles, con T/C referencial**, y «Quiero esta moto» como CTA principal.
- **Ficha con pestañas de especificaciones** (8 categorías: destacados, motor, frenos, aros, suspensión, consumo, transmisión, dimensiones).
- **Indicadores de decisión en la ficha:** posición de manejo (reclinado/rector/inclinado), cilindrada, **rendimiento aproximado por galón (120 km)** y **garantía (48 meses / 40 mil km)**. Esto responde literalmente a «falta autonomía».
- **Comparador** con contador en el header, favoritos e historial de búsqueda (requiere cuenta; MOTOPART no debería exigirla).
- **Financiamiento como flujo de captura por pasos** («¿Cómo te llamas?» → siguiente), no como página informativa.
- **Filtros y orden** por categoría, precio y cilindrada; vista de lista o cuadrícula.
- **Ficha imprimible / PDF** y botones de compartir.
- **Página de marca con historia y datos** («139 años en el mercado mundial, 28 en Perú») — prueba de legitimidad.

### 2.4 MotoQuad — el manual del concesionario local

El mejor ejemplo de operación peruana:

- **Menú por tarea del cliente**, no por departamento: Motos, Repuestos, Accesorios, Lubricantes, Mantenimiento, Blog, Ubícanos, Trabaja con nosotros, Venta corporativa, Contáctanos — cada uno con icono.
- **Formulario de mantenimiento** con los campos justos: nombre, teléfono, **placa**, **modelo (select)**, **kilometraje**, **tipo de servicio** (preventivo / correctivo / garantía) y consentimiento. Sin calendario: ellos llaman para fijar la cita.
- **Formulario corporativo** con razón social, persona de contacto, tipo y número de documento, teléfono y **línea de negocio** (motos, cuatrimotos, accesorios, lubricantes, renting).
- **Teléfonos separados por área** (repuestos, motos, mantenimiento/garantía, corporativo) y **lista de sedes** en el pie de todas las páginas.
- **Repuestos con filtros y «cotizar» por producto** (cada tarjeta abre WhatsApp).
- **Promociones como banners con enlace directo a WhatsApp** (no a una página intermedia).
- **Blog** con guías y novedades.
- Ficha de modelo con **4 indicadores** (cilindrada, potencia, torque, garantía 4 años), «Especificaciones destacadas» en acordeón y **descarga de ficha PDF**.

**Lo que no conviene copiar:** el mismo menú duplicado dos veces (escritorio y móvil) en el mismo HTML, los banners sin texto alternativo útil y la ausencia de precios en repuestos.

### 2.5 Kasei Motors — el arte del formulario corto

- Hero con tres mensajes y un CTA cada uno («Cotiza tu moto aquí», «Separa tu cita aquí», «Cotiza tu R15 aquí»).
- **Formulario de cotización de 9 campos** con dos preguntas de calificación que casi nadie usa y que valen oro para el vendedor:
  - «¿Con qué urgencia quieres comprar tu nueva moto?» (ya mismo / el próximo mes / en 3 meses)
  - «¿En qué horario podemos comunicarnos contigo?» (mañana / tarde / noche)
  - Y una casilla de «Necesito financiamiento».
- **Galería de fotos reales** por color (azul y negro), no solo renders.
- Precio en dólares por modelo con «Cotizar» anclado a la sección del formulario.

**Lo que no conviene copiar:** el popup de cotización al entrar (interrumpe), la galería sin lightbox y el exceso de texto SEO incrustado en los `alt` de las imágenes.

---

## 3. Matriz: qué tiene cada uno y qué debería tener MOTOPART

| Funcionalidad | Yamaha PE | SomosMoto | MotoQuad | Kasei | MOTOPART hoy | Recomendación |
| --- | --- | --- | --- | --- | --- | --- |
| Precio USD + PEN + TCR | Sí | Sí | Solo S/ | Solo US$ | **No** | **Sí** (con nota de referencial) |
| Cuota «desde» | No | Sí | No | No | No | Sí, Fase 2 |
| Comparador | Sí | Sí | No | No | No | Sí, sin login |
| Cotizador en el sitio | Sí | Sí | Formularios por servicio | Sí | **No** | **Sí, prioridad 1** |
| Agenda de taller | No | No | Formulario | Sí | No | **Sí** |
| Test ride | Sí (sitio aparte) | No | No | No | No | Sí, Fase 2 |
| Repuestos consultables | Catálogo tras formulario | No | Sí (WhatsApp) | No | Página informativa | Sí, con lista de cotización |
| Ventas corporativas | Parcial | Sí | Formulario | No | Página informativa | Sí, formulario |
| Sedes y teléfonos por área | No | 1 tienda | Sí (5 sedes) | Sí | No | **Sí** |
| Blog / guías | Sí | No | Sí | No | No | Sí (SEO) |
| Ficha PDF | No | Sí | Sí | No | Sí (si se sube) | Mantener y destacar |
| Colores con foto | Sí | Sí | Sí | Sí | Parcial | Completar |
| Cookie consent | Sí | No | No | No | **No** | **Sí** |
| Libro de Reclamaciones | Sí | Sí | Sí | Sí | No | **Sí (legal)** |
| Accesibilidad declarada | No | No | No | No | No | Opcional |
| Analítica declarada | — | — | — | — | **No** | **Sí** |

---

## 4. Qué agregar: 12 propuestas priorizadas

Esfuerzo estimado para una persona, incluyendo contenido de muestra y pruebas. **No incluye** el tiempo del cliente para entregar datos.

### Ola 1 · Cerrar el circuito comercial (1 semana)

**1. Cotizador con calificación (3 pasos) · 3 días**
Inspirado en Kasei + SomosMoto. Un solo formulario reutilizable desde la ficha, la tarjeta y el header.
- Paso 1: modelo (prellenado) + sede/distrito.
- Paso 2: nombre, DNI, celular, correo.
- Paso 3: ¿cuándo piensas comprar? (ya / este mes / 3 meses) · ¿necesitas financiamiento? · horario de contacto · consentimiento.
- Al enviar: correo al equipo, registro en WP y botón de WhatsApp con el mensaje ya redactado.
- Dónde: `single-motocicleta.php`, `template-parts/cards/motocicleta.php`, `header.php`.

**2. Bloque de precio y financiamiento en la ficha · 2 días**
- Campos nuevos: `precio_usd`, `tcr` global, `precio_pen` calculado, `cuota_desde`, `garantia_meses`, `precio_actualizado`.
- Presentación: `US$ 5,099` · `S/ 17,592` · `TCR S/ 3.45` · «Precio referencial para Lima. Actualizado el 28/11/2026».
- Si el cliente no autoriza precios: mostrar «Precio a consultar» y **aun así** el cotizador. Nunca dejar el bloque vacío.

**3. Consentimiento de cookies y legales · 1 día**
Banner discreto (como Yamaha PE), enlaces a Política de Privacidad, Términos y **Libro de Reclamaciones**. Requisito legal y de confianza.

**4. Medición · 1 día**
GA4 + eventos: `ver_ficha`, `clic_cotizar`, `enviar_cotizacion`, `clic_whatsapp`, `clic_telefono`, `clic_ficha_pdf`. Sin esto no se puede mejorar nada.

### Ola 2 · Autoservicio y posventa (2-3 semanas)

**5. Ficha de modelo reestructurada · 3 días**
- Subnavegación anclada: Resumen · Especificaciones · Colores · Financiamiento · Modelos similares.
- 4 indicadores arriba: cilindrada, potencia, torque, garantía (patrón MotoQuad/SomosMoto).
- Especificaciones agrupadas: motor, dimensiones, frenos, transmisión, suspensión (patrón Yamaha).
- **Rendimiento por galón** visible (patrón SomosMoto: «120 km/gal»), no solo dentro de la calculadora.
- Galería con lightbox y fotos por color; ficha PDF destacada.

**6. Comparador sin login · 2 días**
Hasta 3 modelos, guardados en el navegador (`localStorage`), tabla de diferencias y botón «cotizar este modelo».

**7. Agenda de taller · 3 días**
Formulario MotoQuad (nombre, teléfono, placa, modelo, kilometraje, tipo de servicio) + fecha preferida y sede. Confirmación por correo y WhatsApp. Fase 2: consulta de estado por placa.

**8. Sedes y teléfonos por área · 1 día**
CPT `sede` (dirección, horario, mapa, WhatsApp, teléfono) y pie con las 4 líneas de atención separadas (repuestos, motos, taller, corporativo), como MotoQuad.

**9. Repuestos con lista de cotización · 2 días**
Categorías + tarjetas con «agregar a cotización»; al final, un solo mensaje con la lista. Mejor que un WhatsApp por producto.

### Ola 3 · Crecimiento (3-4 semanas)

**10. Financiamiento · 2 días**
Página con requisitos, convenios y simulador simple (inicial, plazo, cuota estimada). Enlazada desde el bloque de precio.

**11. Blog / guías · 2 días de implementación + contenido**
Categorías: «Primera moto», «Mantenimiento», «Comparativas», «Rutas». Cada artículo enlaza a modelos. Es el motor de tráfico orgánico que hoy no existe.

**12. Ventas corporativas y test ride · 2 días**
Formulario B2B (razón social, RUC, contacto, línea de negocio, cantidad estimada, renting sí/no) y formulario de prueba de manejo (modelo, sede, fecha, licencia).

---

## 5. Mejoras a lo que ya existe

| Elemento | Hoy | Mejora inspirada en |
| --- | --- | --- |
| Hero | Vídeo con dos botones genéricos | Tercer CTA contextual («Agenda tu mantenimiento») y barra inferior fija en móvil con «Cotizar» |
| Tarjeta de moto | Segmento, cilindrada, dos botones | Precio «desde», 3 especificaciones clave, etiqueta «Nuevo 2026» / «Más vendida», puntos de color, botón «Cotizar» que abre el modal con el modelo precargado |
| Archivo | Filtro por segmento | Filtros por segmento, cilindrada y precio; orden; vista lista/cuadrícula; contador (ya existe) |
| Ficha | Specs planas + calculadora al final | Subnavegación anclada, indicadores, specs agrupadas, PDF arriba, CTA fijo |
| Contacto | Lista de canales y WhatsApp | Formulario + horarios + mapa + sedes + teléfonos por área |
| Pie | Un teléfono y redes | 4 líneas por área, sedes, horarios, legales y Libro de Reclamaciones |
| Header | Logo, menú, WhatsApp | Buscador, teléfono visible en escritorio, «Cotizar» como botón primario |
| Promociones | Sección del home | Banner con enlace directo de WhatsApp y vigencia («hasta el 31/12») |
| Home | 12 secciones lineales | Orden por intención: hero → modelos → promociones → financiamiento → taller → repuestos → sedes → contenido |

**Detalle de UX que sí mueve la aguja:** en todos los sitios analizados, el precio o la cuota aparece **antes** del botón de contacto. En MOTOPART hoy el botón aparece antes que cualquier dato que ayude a decidir.

---

## 6. Lo que NO conviene copiar

- **Popups de cotización al cargar** (Kasei): interrumpen y penalizan en móvil.
- **Exigir cuenta para comparar o guardar favoritos** (SomosMoto): fricción innecesaria; el comparador puede vivir en `localStorage`.
- **Carruseles automáticos** en el hero: bajan el LCP y el usuario no los controla.
- **Mega-menú con 40 enlaces** (Yamaha PE): en un catálogo de 10-20 modelos es contraproducente.
- **Menú duplicado en el mismo HTML** (MotoQuad): peso y ruido para lectores de pantalla.
- **Texto SEO incrustado en los `alt`** (Kasei): los `alt` deben describir la imagen para personas, no acumular palabras clave.
- **WhatsApp por cada producto** (MotoQuad): fragmenta la conversación; mejor una lista de cotización.

---

## 7. Modelo de datos que hay que agregar al plugin

Para que todo lo anterior sea administrable sin tocar código:

| Dónde | Campo nuevo | Tipo |
| --- | --- | --- |
| Motocicleta | `precio_usd`, `precio_pen`, `cuota_desde`, `garantia_meses`, `precio_actualizado`, `rendimiento_km_gal`, `destacado_como` (nuevo / más vendida) | meta |
| Motocicleta | `colores` (nombre + hex + imagen) — ya existe el selector, falta la foto por color | meta repetible |
| Global | `tcr` (tipo de cambio referencial), `tcr_actualizado`, `cuotas_plazo`, `cuotas_inicial` | ajustes |
| Nuevo CPT | `consulta` (lead): nombre, documento, celular, correo, modelo, sede, urgencia, financiamiento, horario, origen, estado | CPT + admin |
| Nuevo CPT | `sede`: dirección, distrito, horario, teléfonos, WhatsApp, mapa, encargado | CPT |
| Nuevo CPT | `servicio_taller` (opcional): nombre, duración, precio referencial | CPT |

---

## 8. Plan sugerido

| Semana | Entregable | Resultado para el cliente |
| --- | --- | --- |
| 1 | Cotizador + precio/TCR + cookies + analítica | «La web ya capta y mide» |
| 2 | Ficha reestructurada + comparador | «Se ve como el sitio de Yamaha» |
| 3 | Agenda de taller + sedes + repuestos | «También sirve para posventa» |
| 4 | Financiamiento + corporativo + test ride | «Cubre todo el ciclo» |
| 5-6 | Blog, contenido y SEO local | «Aparece en Google» |

---

## 9. Fuentes

- Yamaha Motor Perú — portada y ficha YZF-R15: [yamaha-motor.com.pe](https://www.yamaha-motor.com.pe/) · [ficha YZF-R15](https://www.yamaha-motor.com.pe/yzf-r15-abs-600007/) · [cotizador](https://www.yamaha-motor.com.pe/yzf-r15-abs-600007/cotiza)
- Yamaha Corporation (corporativo): [yamaha.com/en](https://www.yamaha.com/en/)
- SomosMoto — catálogo Yamaha y ficha R15: [catálogo](https://somosmoto.pe/motos/yamaha/bY) · [ficha R15](https://somosmoto.pe/yamaha/deportiva/yzf-r15-ver40-abs-2026/P4Qq) · [financiamiento](https://somosmoto.pe/financiamiento)
- MotoQuad — portada, ficha MT-15, mantenimiento, repuestos, corporativo: [portada](https://motoquad.pe/) · [MT-15](https://motoquad.pe/motos/yamaha-mt-15/) · [agenda](https://motoquad.pe/agenda-tu-mantenimiento/) · [repuestos](https://motoquad.pe/repuestos/) · [ventas corporativas](https://motoquad.pe/ventas-corporativas/)
- Kasei Motors — portada y ficha R15: [portada](https://kaseimotors.com/) · [R15](https://kaseimotors.com/deportiva-yzf-r15/)

---

## 10. Cómo encaja con el análisis anterior

Este documento complementa `docs/ANALISIS-PRIMER-AVANCE-Y-FEEDBACK.md`:

- La interpretación de «falta autonomía» se confirma con la sección 4: los cuatro sitios peruanos tienen formulario, precio o ambos.
- La propuesta de paleta sigue siendo válida; ninguno de estos sitios usa un tema oscuro rojo. Yamaha PE, SomosMoto y MotoQuad son claros; Kasei usa blanco con azul.
- El orden de implementación coincide con la Fase 1 y 2 del análisis: primero captación y medición, después autoservicio.
