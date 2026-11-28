# Paleta y color: material de decisión

Esta carpeta contiene el material para decidir el cambio de colores con el cliente.

| Archivo | Qué es |
| --- | --- |
| `comparativa-paletas.png` | **Imagen principal.** Compara la paleta actual con las tres opciones, con los componentes reales del tema. Es la que se muestra en la reunión. |
| `OPCION-A-tokens.md` | Guía de implementación de la opción recomendada: tokens CSS, mapa de reemplazo, los 40 puntos con color escrito a mano, logotipo y contraste verificado. |
| `actual.html`, `opcion-a.html`, `opcion-b.html`, `opcion-c.html` | Bocetos en HTML que cargan el **CSS real del tema** (`../wp-content/themes/motopart-toto/assets/css/main.css`) con los tokens de cada opción. Se abren directamente en el navegador. Sirven para ver la paleta en movimiento, no como maqueta final. |
| `_generate.py` | Genera los cuatro HTML anteriores. |
| `_board.py` | Genera la imagen comparativa con PIL (Montserrat + Segoe UI). |

## Cómo se generó la imagen

- Tokens tomados del tema real (`main.css:6-30`) y del logotipo entregado (`assets-provided/motopart-toto-logo.jpeg`, azul dominante `#26348C`, 67.97 % de los píxeles).
- Contraste calculado con la fórmula WCAG 2.1 (ver tabla en `OPCION-A-tokens.md`).
- La foto usada es la única entregada por el cliente (`assets-provided/fotografias/2025__yzf_r25.webp`).
- Los textos son los del tema (hero, sección de modelos destacados).

## Aviso

La imagen es una **aproximación** de cómo se vería el sitio con cada paleta. No reemplaza la validación en el navegador con contenido real: el cambio definitivo requiere ejecutar la refactorización de tokens descrita en `OPCION-A-tokens.md`.
