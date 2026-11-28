# Opción A · «Corporativo claro»: tokens y guía de implementación

> **Estado:** la paleta ya está implementada como capa de estilos (`wp-content/themes/motopart-toto/assets/css/paletas.css`) y se elige en **Motopart Toto → Configuración general → Apariencia**. Las opciones A, B y C se pueden previsualizar con `?paleta=a`, `?paleta=b` y `?paleta=c`.
>
> Lo que sigue describe la **refactorización definitiva** de los 40 colores escritos a mano en `main.css`. Es recomendable hacerla cuando el cliente apruebe una opción, para no mantener dos capas de color.

Objetivo: alinear la web con el azul del logotipo (`#26348C`), resolver el choque con las fotos de fondo blanco y cumplir contraste AA, sin reescribir el tema.

> **Advertencia técnica:** hoy el CSS tiene **40 usos de color escritos a mano** (18 con `rgba(230, 0, 18, …)`, 11 con `rgba(11, 12, 16, …)`, más `#ffb4aa`, `#c7cdd8`, `#060709`, `#ffd166`). Cambiar solo los valores de `:root` deja el sitio a medias: el hero, los degradados y los badges seguirían oscuros. El trabajo real son dos pasos: **refactor a tokens semánticos** (1 día) y **cambio de paleta** (medio día).

---

## 1. Capa de tokens semánticos

Reemplazar el bloque `:root` de `wp-content/themes/motopart-toto/assets/css/main.css:6-30` por este:

```css
:root {
	/* Superficies */
	--surface: #ffffff;
	--surface-muted: #f5f7fc;
	--surface-raised: #ffffff;
	--surface-inset: #edf0f7;
	--border: #e3e7ef;
	--border-strong: #c9d1e0;

	/* Texto */
	--ink: #111521;
	--ink-muted: #59637a;
	--on-brand: #ffffff;

	/* Marca */
	--brand: #26348c;          /* azul del logotipo */
	--brand-hover: #1b2a77;
	--brand-soft: rgba(38, 52, 140, 0.10);
	--accent: #e50f17;         /* rojo del logotipo, solo acentos */
	--accent-soft: rgba(229, 15, 23, 0.10);
	--shadow-brand: 0 10px 28px rgba(38, 52, 140, 0.22);

	/* Estado */
	--focus: #26348c;
	--success: #0b6b3a;
	--whatsapp: #0b6b3a;       /* texto blanco: 6.5:1 */

	/* Scrims (si el hero se mantiene sobre foto) */
	--scrim-strong: rgba(17, 21, 33, 0.72);
	--scrim-soft: rgba(17, 21, 33, 0.28);

	--font-head: "Montserrat", system-ui, -apple-system, sans-serif;
	--font-body: "Inter", system-ui, -apple-system, sans-serif;
	--radius-sm: 10px;
	--radius: 16px;
	--radius-lg: 24px;
	--radius-pill: 999px;
	--container: 1240px;
	--header-h: 72px;
	--transition: 0.25s cubic-bezier(0.2, 0.7, 0.2, 1);
}
```

**Regla de oro:** `--on-brand` (blanco) **solo** se usa sobre rellenos de color (botón azul, badge rojo, foto oscura). Para texto sobre fondo claro se usa `--ink`. Hoy `var(--white)` se usa 50 veces para ambas cosas; hay que separarlas.

## 2. Mapa de reemplazo

| Token anterior | Nuevo token | Notas |
| --- | --- | --- |
| `--canvas` | `--surface` | Fondo de página |
| `--panel` | `--surface-muted` | Secciones alternas, tarjetas |
| `--panel-elevated` | `--surface-raised` | Overlays, menús |
| `--panel-soft` | `--surface-inset` | Fondo de imagen/placeholder |
| `--line` | `--border` | |
| `--line-strong` | `--border-strong` | |
| `--text` | `--ink` | |
| `--muted` | `--ink-muted` | 6.02:1 sobre blanco |
| `--white` (texto) | `--ink` | Títulos, nombres de marca, nav activo |
| `--white` (sobre color) | `--on-brand` | Botones, badges |
| `--red` | `--brand` | CTAs, eyebrows, enlaces |
| `--red-hover` | `--brand-hover` | |
| `--red-soft` | `--brand-soft` | |
| `--shadow-red` | `--shadow-brand` | |

## 3. Los 40 puntos escritos a mano

Sustituir por tokens, no por otros hex. Referencias en `main.css`:

| Líneas | Qué es | Reemplazo |
| --- | --- | --- |
| 291 | Fondo del header `rgba(11,12,16,.82)` | `rgba(255,255,255,.86)` + `border-bottom: 1px solid var(--border)` |
| 515, 1007, 1793 | Bordes activos rojos translúcidos | `color-mix(in srgb, var(--brand) 35%, transparent)` |
| 732, 747 | Placeholder del hero y degradado rojo/negro | `var(--surface-muted)` + degradado azul `color-mix(...)` |
| 753-754 | Scrim del hero | `var(--scrim-strong)` / `var(--scrim-soft)` |
| 774-775 | Eyebrow del hero (borde y fondo rojos) | `var(--brand-soft)` + borde `var(--brand)` |
| 781, 924, 1123, 1505, 2102 | Texto `#ffb4aa` | `var(--brand)` sobre claro |
| 808, 1268, 1889, 2088 | Texto `#c7cdd8` | `var(--ink-muted)` |
| 789, 834-840 | Animación `pulse` en rojo | `var(--brand)` |
| 957, 1465, 1911, 2032, 2216 | Degradados decorativos con rojo | `--brand-soft` / `--accent-soft` |
| 1117, 1150, 1620-1651 | Chips translúcidos oscuros | `var(--surface-inset)` o `rgba(17,21,33,.06)` |
| 3086-3087 | Scrim de tarjetas destacadas | `var(--scrim-strong)` |

Además, los `rgba(255,255,255,.02)` y `.04` de hovers dejan de verse sobre blanco: cambiarlos a `rgba(17,21,33,.04)`.

## 4. `theme.json`

Actualizar la paleta del editor (`theme.json:13-24`) con los mismos valores y `"colorScheme": "light"` para que los controles nativos y el editor de bloques coincidan:

```json
{
	"slug": "surface", "color": "#FFFFFF", "name": "Blanco"
},
{ "slug": "surface-muted", "color": "#F5F7FC", "name": "Gris claro" },
{ "slug": "ink", "color": "#111521", "name": "Texto" },
{ "slug": "muted", "color": "#59637A", "name": "Texto secundario" },
{ "slug": "brand", "color": "#26348C", "name": "Azul Motopart" },
{ "slug": "accent", "color": "#E50F17", "name": "Rojo Motopart" }
```

Y en `styles.color`: `background: #FFFFFF`, `text: #111521`. En `styles.elements.link.color.text`: `#26348C` (hoy es `#E60012`, que sobre blanco da 4.76:1 y sobre grafito 4.07:1).

## 5. Logotipo

El logo actual es un **JPEG cuadrado de 447×447 sin transparencia**, con fondo azul `#26348C`. Hoy se muestra así:

```css
/* main.css:313-319 */
.brand__logo {
	width: 44px;
	height: 44px;
	border-radius: 50%;
	object-fit: cover;
	border: 1px solid var(--line-strong);
}
```

Eso recorta el wordmark y el sello Yamaha. Cambiar a:

```css
.brand__logo {
	width: auto;
	height: 40px;
	max-width: 150px;
	border-radius: 6px;      /* o 0 si es PNG transparente */
	object-fit: contain;
	background: #fff;         /* panel de logotipo, como exige la guía Yamaha */
	padding: 2px 4px;
}
```

Y en el header, el bloque de marca debe ir sobre blanco (el header ya lo es en esta opción). Aplicar lo mismo en `footer.php:34` y en `.rail__logo` (`main.css:331-338`).

**Pendiente con el cliente:** PNG/SVG con transparencia y versión horizontal. Sin eso, el logo siempre se verá como un azulejo.

## 6. Contraste verificado (fórmula WCAG 2.1)

| Par | Ratio | AA normal (4.5) |
| --- | --- | --- |
| Texto `#111521` sobre `#FFFFFF` | 18.21:1 | Sí |
| Texto `#111521` sobre `#F5F7FC` | 16.99:1 | Sí |
| Secundario `#59637A` sobre `#FFFFFF` | 6.02:1 | Sí |
| Secundario `#59637A` sobre `#F5F7FC` | 5.61:1 | Sí |
| Blanco sobre azul `#26348C` | 10.76:1 | Sí |
| Azul `#26348C` sobre blanco | 10.76:1 | Sí |
| Blanco sobre rojo `#E50F17` | 4.76:1 | Sí (justo) |
| Rojo `#E50F17` sobre blanco | 4.76:1 | Sí (justo) |
| Rojo `#E50F17` sobre `#F5F7FC` | 4.44:1 | **No**: no usar rojo como texto sobre paneles grises |
| **Rojo `#E60012` sobre `#0B0C10` (hoy)** | **4.07:1** | **No** |
| Blanco sobre verde WhatsApp `#0B6B3A` | 6.61:1 | Sí |

## 7. Qué NO cambiar

- La tipografía (Montserrat + Inter) funciona y no es parte de la queja.
- La estructura del home y los componentes: la opción A es solo color, logo y contraste.
- El rojo `#E50F17` se conserva para promociones, badges de segmento y el acento del logo. No se elimina: se jerarquiza.

## 8. Orden de trabajo

1. Refactor de tokens + reemplazo de los 40 puntos (1 día). QA visual de todas las plantillas.
2. Cambio de valores a la paleta A (medio día).
3. Logotipo y header (medio día).
4. `theme.json` y editor (2 horas).
5. Repaso de contraste con DevTools en las 12 secciones del home, el catálogo y una ficha (medio día).
6. Capturas antes/después para la aprobación del cliente.
