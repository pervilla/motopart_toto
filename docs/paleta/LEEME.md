# Paleta y color: material de decisión

Esta carpeta contiene el material para decidir el cambio de colores con el cliente. Las imágenes son **capturas del sitio real**, no maquetas.

| Archivo | Qué es |
| --- | --- |
| `comparativa-desktop.png` | Las cuatro paletas a 1440 px: actual, A, B y C. |
| `comparativa-mobile.png` | Las cuatro paletas a 430 px (móvil). |
| `OPCION-A-tokens.md` | Guía de la opción recomendada: tokens, contraste verificado y equivalencias. |

## Cómo verlas en el sitio

La paleta está implementada y se controla desde **Motopart Toto → Configuración general → Apariencia**. Sin cambiar la configuración, cualquier página admite una vista previa:

```text
https://motoparttoto.pe/?paleta=a
https://motoparttoto.pe/?paleta=b
https://motoparttoto.pe/?paleta=c
https://motoparttoto.pe/cotiza/?paleta=a
```

Las vistas previas responden con `X-Robots-Tag: noindex` y no modifican la configuración del sitio.

## Cómo se generaron las capturas

- Sitio real servido en local con contenido de la base de datos del proyecto.
- Chrome headless, 1440×1500 y 430×1480, sin caché de estilos.
- Las capturas móviles se tomaron dentro de un iframe de 430 px para evitar el ancho mínimo que impone Chrome headless.
- Tokens y overrides: `wp-content/themes/motopart-toto/assets/css/paletas.css`.

## Aviso

La opción A y C están a nivel de paleta; la refactorización definitiva de los 40 colores escritos a mano en `main.css` sigue pendiente y está descrita en `OPCION-A-tokens.md`. Las capturas muestran el resultado con la capa de paleta aplicada.

