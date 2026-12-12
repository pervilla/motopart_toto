---
name: MOTOPART TOTO · Apex Precision
description: Sistema visual dark-first para el showroom digital del distribuidor exclusivo Yamaha.
colors:
  canvas: "#0B0C10"
  panel: "#121316"
  panel-elevated: "#1A1C22"
  panel-soft: "#0E0F13"
  line: "#23262D"
  line-strong: "#323743"
  text: "#E3E2E8"
  muted: "#94A3B8"
  white: "#FFFFFF"
  racing-red: "#E60012"
  racing-red-hover: "#FF1A2A"
  whatsapp: "#25D366"
  paleta-a-primary: "#26348C"
  paleta-a-accent: "#E50F17"
  paleta-b-primary: "#2E44B8"
  paleta-c-primary: "#D60F16"
  panel-night: "#111624"
  canvas-night: "#121828"
  accent-blue-soft: "#A9B8FF"
  accent-blue-light: "#B9C6FF"
  accent-blue-glow: "#6F86FF"
  whatsapp-deep: "#0B6B3A"
  whatsapp-deeper: "#095A31"
  light-panel-alt: "#EEF1F8"
  light-panel-alt2: "#E2E7F2"
  light-canvas-alt: "#F7F9FD"
  light-canvas-deep: "#E8EDF7"
  text-soft-light: "#3D4658"
  text-soft-dark: "#C7CDD8"
  overlay-ink-06: "rgba(17, 21, 33, 0.06)"
  overlay-ink-82: "rgba(17, 21, 33, 0.82)"
  umbra-25: "rgba(0, 0, 0, 0.25)"
  umbra-30: "rgba(0, 0, 0, 0.3)"
  umbra-40: "rgba(0, 0, 0, 0.4)"
  umbra-45: "rgba(0, 0, 0, 0.45)"
  umbra-65: "rgba(0, 0, 0, 0.65)"
typography:
  display:
    fontFamily: "Montserrat, system-ui, -apple-system, sans-serif"
    fontSize: "clamp(2.5rem, 1.5rem + 4vw, 4.5rem)"
    fontWeight: 800
    lineHeight: 1.05
    letterSpacing: "-0.03em"
  headline:
    fontFamily: "Montserrat, system-ui, -apple-system, sans-serif"
    fontSize: "clamp(2rem, 1.4rem + 2.6vw, 3rem)"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Montserrat, system-ui, -apple-system, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0.01em"
  body:
    fontFamily: "Inter, system-ui, -apple-system, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "0em"
  label:
    fontFamily: "Inter, system-ui, -apple-system, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 500
    lineHeight: 1.2
    letterSpacing: "0.02em"
rounded:
  logo: "8px"
  sm: "10px"
  md: "16px"
  lg: "24px"
  full: "999px"
spacing:
  xs: "0.375rem"
  sm: "0.75rem"
  md: "1.25rem"
  lg: "2rem"
  xl: "3.5rem"
  "2xl": "6rem"
components:
  button-primary:
    backgroundColor: "{colors.racing-red}"
    textColor: "{colors.white}"
    rounded: "{rounded.full}"
    padding: "0.875rem 2rem"
  button-primary-hover:
    backgroundColor: "{colors.racing-red-hover}"
    textColor: "{colors.white}"
  button-white:
    backgroundColor: "{colors.white}"
    textColor: "{colors.canvas}"
    rounded: "{rounded.full}"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    rounded: "{rounded.full}"
  card:
    backgroundColor: "{colors.panel}"
    textColor: "{colors.text}"
    rounded: "{rounded.md}"
  input:
    backgroundColor: "{colors.panel-soft}"
    textColor: "{colors.text}"
    rounded: "{colors.sm}"
---

# Design System: MOTOPART TOTO · Apex Precision

## Overview

**Creative North Star: "Apex Precision"**

El sistema traduce la precisión de la ingeniería de competición y la calma editorial de producto premium en un entorno digital disciplinado. Nace en `references/DESIGN.md` (maqueta Stitch) y se implementa en `assets/css/main.css`, `theme.json` y `inc/paletas.php`.

El lienzo grafito casi negro (`#0B0C10`) y los paneles (`#121316`/`#1A1C22`) emulan chasis de carbono y asfalto; el blanco óptico manda el foco y el rojo Yamaha (`#E60012`) se reserva a las acciones y acentos de conversión. El ritmo es de restricción: espacio negativo generoso, asimetría editorial y divisores de una línea.

**Estado de la migración:** la **Opción A corporativa clara (azul `#26348C` + rojo `#E50F17` sobre blanco)** es ahora la paleta predeterminada del sitio (`paleta = a`). El tema oscuro «Apex Precision» se conserva como opción legada (`?paleta=actual`). Las tres paletas (`a`, `b`, `c`) están implementadas; los colores se migraron a variables semánticas y los halos usan `color-mix()` para recolorearse con la paleta activa. `theme.json` y el editor reflejan el modo claro. Queda pendiente normalizar la escala tipográfica (hoy usa muchos micro-tamaños literales).

**Key Characteristics:**
- Corporativo claro por defecto (azul `#26348C` + rojo `#E50F17`); variante oscura grafito+rojo como legado.
- Tipografía Montserrat (títulos) + Inter (cuerpo).
- Formas píldora en CTAs, radios suaves en tarjetas.
- Profundidad por luminosidad y halos, no por sombras duras.
- Tres paletas alternas conmutables (`?paleta=a|b|c` + `actual`).

## Colors

Paleta jerárquica; por defecto corporativa clara (Opción A) con variante oscura legada. Un único acento de conversión por paleta y tres variantes completas.

### Primary
- **Racing Red** (#E60012): CTAs primarios, badges, enlaces, indicadores activos. Nunca como fondo extenso.
- **Racing Red Hover** (#FF1A2A): estado hover del rojo; revisar contraste (hoy 3.87:1 con blanco).

### Secondary
- **Optical White** (#FFFFFF): títulos display, botones invertidos y texto de máximo contraste.

### Tertiary
- **Titanium Grey** (#94A3B8): metadatos, especificaciones y iconografía secundaria.

### Neutral
- **Basalt Canvas** (#0B0C10): fondo base de toda la app.
- **Panel** (#121316): tarjetas y superficies de showroom.
- **Panel Elevated** (#1A1C22): overlays y menús flotantes.
- **Panel Soft** (#0E0F13): troughs de inputs.
- **Hairline** (#23262D) / **Interactive Line** (#323743): bordes sutiles en reposo y hover.
- **WhatsApp** (#25D366): canal de conversión, color de utilidad separado del acento.

### Paletas alternas (conmutables)
- **Opción A · Corporativo claro** (#26348C primario, #E50F17 acento) sobre blanco.
- **Opción B · Azul nocturno** (#2E44B8) con canvas azulado.
- **Opción C · Claro con rojo** (#D60F16) sobre blanco.

### Named Rules
**The One Accent Rule.** Solo hay un acento de conversión por paleta; el resto es neutro. No introducir un segundo color de marca competidor.

## Typography

**Display / Headline Font:** Montserrat (system-ui fallback). **Body / Label Font:** Inter (system-ui fallback).

Montserrat aporta precisión geométrica en títulos y badges; Inter mantiene el cuerpo neutral y legible. Los eyebrows usan mayúsculas con tracking amplio; los displays grandes usan tracking negativo para evocar velocidad.

### Hierarchy
- **Display** (800, clamp 2.5–4.5rem, line-height 1.05, tracking -0.03em): solo hero y números masivos.
- **Headline** (700, clamp 2–3rem, 1.15): títulos de sección.
- **Title** (600, 1.375rem, 1.3): títulos de tarjeta y ficha.
- **Body** (400, 1rem, 1.6): prosa y especificaciones.
- **Label** (500–600, 0.8125rem, tracking 0.02em): UI, metadatos y telemetría en mayúsculas.
- **Escala de tokens:** `--fs-3xs` (0.5625rem) → `--fs-2xl` (2rem) para micro y cuerpo; títulos fluidos en `--fs-micro`…`--fs-mega` (valores `clamp()`). Definidas en `:root` de `main.css` y consumidas con `var(--fs-*)`; no se escriben tamaños literales en los componentes.

## Layout

Grid editorial con asimetría. Contenedor `--container: 1240px`; `theme.json` fija contenido 760px y ancho amplio 1280px. Espaciado en escala de 4–8px: xs 0.375rem, sm 0.75rem, md 1.25rem, lg 2rem, xl 3.5rem, 2xl 6rem. Hero full-bleed; secciones con padding generoso. Header fijo `--header-h: 72px`.

## Elevation & Depth

Profundidad por luminosidad y halos, no por sombras duras. Paneles escalonados (canvas → panel → panel elevado con posible `backdrop-filter`). El CTA primario emite un halo rojo suave. Flat con layering tonal.

**Shadow Vocabulary**
- `--shadow-red: 0 10px 32px rgba(230,0,18,0.28)` — halo bajo CTAs primarios.
- `0 22px 45px rgba(17,21,33,0.12)` — elevación de tarjeta en hover (paleta clara).

## Shapes

Lenguaje de formas que mezcla curvas aerodinámicas y estructura rígida. CTAs, badges, pills y búsqueda usan radio completo (`999px`). Tarjetas y paneles usan `--radius-sm 10px`, `--radius 16px`, `--radius-lg 24px`. Celdas de especificación con radios internos pequeños.

## Components

**Buttons** — Píldora, alta jerarquía. `button-primary` rojo sólido + blanco; `button-primary-hover` rojo vivo; `button-white` blanco + grafito; `button-ghost` transparente con borde `--line-strong`; `button-wa` verde WhatsApp. Foco visible con outline blanco 2px, offset 3px.

**Cards (Showroom)** — Superficie `--panel`, borde `--line`, radio `--radius`, foto con zoom sutil en hover; badge de cilindrada/segmento; especificación con etiqueta titanio y valor blanco.

**Inputs & Selects** — Trough `--panel-soft`, borde `--line`, placeholder `--muted`; foco con borde claro, sin glow.

**Navigation** — Header fijo frosted, enlaces neutros que se iluminan en rojo/acento al hover; rail de escritorio secundario; drawer móvil con trampa de foco.

**Signature: Hero audiovisual** — Vídeo (`hero-yzf-r25.mp4`) con poster de respaldo, título display y dos CTAs; el poster actual es una foto de estudio de fondo blanco, a reemplazar o a integrar en la paleta clara.

## Do's and Don'ts

### Do:
- **Do** reservar `#E60012` para acciones y acentos, nunca como fondo de página.
- **Do** usar Montserrat en títulos/eyebrows y Inter en cuerpo.
- **Do** usar los tokens `--fs-*`, `--radius-*` y de color semánticos en componentes nuevos.
- **Do** mantener radios píldora (`999px`) en CTAs y badges.
- **Do** crear profundidad con luminosidad y halos suaves.
- **Do** declarar placeholders solo a editores cuando falte recurso confirmado.

### Don't:
- **Don't** publicar precios, cuotas, stock, testimonios ni sellos no confirmados por el cliente.
- **Don't** usar texto rojo `#E60012` sobre grafito para texto normal (4.07:1, no AA); usar un rojo más claro o blanco.
- **Don't** recortar el logotipo en círculo ni colocarlo sobre fondo oscuro; es azul sobre fondo blanco y sin recortes.
- **Don't** introducir un segundo acento competidor junto al rojo/azul de marca.
- **Don't** escribir colores, tamaños ni radios literales en los componentes; usar las variables semánticas.
