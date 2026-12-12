# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Primario: comprador retail de motocicletas en Perú.** Persona que evalúa una Yamaha (urbana, sport, naked, doble propósito, semiautomática) desde el celular, muchas veces a plena luz, y quiere responder sin friction: qué modelos hay, cuánto cuestan o cómo se financian, dónde verlas/probarlas y cómo cotizar. Hoy todo termina en WhatsApp con una persona.
- **Secundario: empresas e instituciones** que buscan flotas o soluciones institucionales (sección «Soluciones institucionales»).
- **Operadores: personal de MOTOPART TOTO** (editores) que publican contenido sin ser administradores ni developers, y el equipo comercial que responde consultas.

## Product Purpose

Sitio web institucional y comercial administrable en WordPress para **MOTOPART TOTO S.A.C.**, distribuidor exclusivo Yamaha en Perú. Funciona como showroom digital: presenta catálogo de motos, personalización, soluciones institucionales, promociones, repuestos, servicio técnico, experiencias y contacto, todo editable desde el admin. El éxito significa que el visitante puede informarse y avanzar hacia la compra (cotizar) sin depender de una persona, y que el negocio captura y mide esos leads.

## Positioning

Distribuidor **exclusivo** Yamaha que combina, en un solo sitio, venta de motos + personalización + soluciones institucionales + postventa (repuestos y taller). El diferenciador frente al sitio oficial de Yamaha y a financieras como Global Go es ser el canal local autorizado que atiende el ciclo completo, no un folleto.

## Operating Context

- Visitante principalmente móvil, en Perú, en contexto de showroom físico o a plena luz del día.
- Canales de conversión actuales: WhatsApp, teléfono y navegación a páginas internas. No hay formularios públicos ni analítica en Etapa 1.
- El personal necesita publicar specs, fotos, promociones y proyectos desde WordPress sin romper el diseño.
- Gestión y despliegue sobre instalación WordPress (local preparada en `local/`); sitio entregado como tema `motopart-toto` + plugin `motopart-core`.

## Capabilities and Constraints

- WordPress 6.2+, PHP 7.4+ (probado 8.2). Sin plugins de pago, sin Tailwind CDN ni librerías de animación.
- Tipos de contenido: motocicleta, promoción, proyecto, evento, publicación social; taxonomías segmento y categoría de proyecto.
- Home de 12 secciones activables + 6 plantillas de página + fichas y archivos de CPT.
- Ya existe: selector/calculadora de combustible en la ficha, selector de color de moto (requiere foto por color), cotizador con validación DNI/RUC vía Factiliza (Ola 1) y selector de paletas (`?paleta=a|b|c`).
- **No existe y no debe inventarse:** precios, stock, cuotas, financiamiento, analítica/consentimiento de cookies, formularios públicos de contacto. La Etapa 2 (consultas/cotizaciones) está especificada pero **no implementada**.
- Regla dura: no publicar precios, estadísticas, certificaciones, clientes ni cantidades no confirmadas. Si falta un recurso, mostrar placeholder solo a editores autenticados.
- Técnicos conocidos a corregir: contraste rojo `#E60012` sobre grafito = 4.07:1 (no AA); CTA de WhatsApp apunta a `wa.me/` si no hay número; logo recortado en círculo sobre fondo oscuro; fotos de estudio con fondo blanco contra tema oscuro.
- Accesibilidad: objetivo WCAG AA (hoy hay base: skip link, foco visible, `prefers-reduced-motion`, trampa de foco en drawer).
- **Decisiones abiertas (no inventar):** si se publican precios/cuotas; datos de contacto reales; autorización de uso de clientes/sello «Concesionario Exclusivo»; verificación con Yamaha Perú del kit de marca.

## Brand Commitments

- Nombre: **MOTOPART TOTO S.A.C.** Distribuidor exclusivo Yamaha (Perú).
- Feedback del cliente que guía el trabajo: «Falta autonomía» (la web debe resolver/capturar sin una persona) y «Cambiar colores».
- Logotipo entregado: JPEG cuadrado con azul `#26348C`, blanco y rojo `#E50F17`. El azul del logo no aparece hoy en el sitio.
- Existe guía de identidad de concesionario Yamaha con tres bloques: blanco señal `#EBEDEB`, azul Racing `#002E7B`, rojo tráfico `#C80D12`; reglas de logo a todo color sobre fondo blanco, sin recortes.
- **Dirección de marca decidida por el cliente:** activar y refinar la paleta hacia Yamaha y dejar atrás el negro/rojo por defecto. Consolidar la **Opción A (corporativo claro, azul del logo + rojo)** —o los tonos oficiales de concesionario Yamaha— como tema principal, refactorizando los ~40 colores escritos a mano en `main.css` a **variables semánticas** para no mantener dos capas CSS, y corregir `theme.json`. Esto además resuelve la incompatibilidad con las fotos de estudio de fondo blanco.
- Referencias visuales en `references/` (maqueta Stitch «Apex Precision», Yamaha) son material de referencia, no producción.

## Evidence on Hand

- Código implementado en `wp-content/themes/motopart-toto` y `wp-content/plugins/motopart-core`.
- Recursos del cliente en `assets-provided/`: logo `motopart-toto-logo.jpeg`, vídeo `hero-yzf-r25.mp4`, foto `2025__yzf_r25.webp` (estudio, fondo blanco).
- Documentación: `docs/ARQUITECTURA.md`, `docs/PLAN-IMPLEMENTACION.md`, `docs/ANALISIS-PRIMER-AVANCE-Y-FEEDBACK.md` (auditoría + benchmark + guion), `docs/ANEXO-AUDITORIA-TECNICA.md`, `docs/COTIZADOR.md`, `docs/paleta/` (comparativa y tokens Opción A), `docs/CONTENIDOS-PENDIENTES.md`.
- Instalación local de WordPress en `local/`.
- Ausencias a declarar, no fabricar: precios, stock, testimonios, reseñas, datos legales/contacto reales y fotos por modelo/color.

## Product Principles

1. **Autonomía comercial:** cada pantalla debe permitir avanzar (informarse, comparar, cotizar) sin depender de que una persona responda.
2. **Verdad sobre invención:** nunca mostrar precios, cifras, sellos o clientes que el cliente no haya confirmado; usar placeholders visibles solo para editores.
3. **Marca Yamaha primero:** la identidad oficial y el logotipo manda sobre cualquier preferencia estética; el color y el logo deben parecer del concesionario.
4. **Operación sin developer:** todo el contenido y la configuración se gestionan desde WordPress por personal no técnico.
5. **Rendimiento y accesibilidad AA** como piso de calidad en un contexto móvil peruano de conexión variable.

## Accessibility & Inclusion

- Objetivo WCAG 2.1 AA (texto normal ≥ 4.5:1). Corregir el contraste del rojo sobre grafito y el hover del botón primario.
- Soporte de teclado, foco visible, `prefers-reduced-motion` y `prefers-reduced-data` (`saveData`) ya considerados; mantenerlos.
- Nombres accesibles en CTAs que oculten texto en móvil (p. ej. WhatsApp del header).
