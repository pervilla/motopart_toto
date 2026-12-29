# Catálogo Yamaha y precios en USD

El catálogo de motos se sincroniza desde `https://www.yamaha-motor.com.pe` con el comando WP-CLI incluido en el plugin **Motopart Core** (`includes/yamaha-sync.php`).

## Qué importa

- Categorías de motos: Scooter, Street, Todo Terreno, MT Series, Super Sport, Super Touring y Cross / Enduro.
- Modelos publicados en el menú de motos de Yamaha (30 modelos; YZF-R1 se omite porque su ficha devuelve «contenido no disponible»).
- Precio en dólares (`_motopart_precio_usd`). No se guardan precios en soles ni TCR.
- Descripción, descripción corta, características destacadas y especificaciones técnicas.
- Colores con su código hex e imagen, imagen principal y hasta 4 imágenes de galería.
- Metadatos de control: `_motopart_yamaha_id`, `_motopart_yamaha_url`, `_motopart_yamaha_anio`, `_motopart_yamaha_sync_at`.

## Panel de administración (para el cliente)

En `wp-admin → Motopart Toto → Catálogo Yamaha` el personal puede revisar novedades sin tocar código:

1. Pulsar **«Revisar novedades de Yamaha»**. El sistema consulta el menú y las fichas de motos de Yamaha (puede tardar unos segundos) y **no modifica nada**.
2. Se muestra un resumen:
   - **Modelos nuevos:** con categoría, precio USD y contenido que se importará. Se seleccionan y se pulsa **«Importar seleccionados»**; se crean con ficha completa, colores, imágenes y precio.
   - **Cambios de precio:** precio actual local, precio en Yamaha y diferencia. Se seleccionan y se pulsa **«Aplicar precios seleccionados»**. Solo se actualiza el precio; no se tocan textos, especificaciones, colores ni imágenes.
   - **Posibles modelos descontinuados:** modelos locales que ya no aparecen en el menú de Yamaha. Solo se avisa; no se despublican automáticamente.
   - **Avisos:** fichas que Yamaha no tiene disponibles (por ejemplo, YZF-R1) y que se omiten.
3. La revisión queda guardada 2 horas; si caduca, basta volver a pulsar «Revisar novedades de Yamaha». El resultado de la última revisión se conserva para mostrarlo al volver al panel.

## Uso por WP-CLI (desarrolladores / soporte)

```bash
# Simulación de la reimportación completa
wp motopart sync-yamaha --dry-run

# Reimportación completa con imágenes (sobrescribe textos, specs, colores e imágenes)
wp motopart sync-yamaha

# Importar solo modelos nuevos (con imágenes)
wp motopart sync-yamaha --new-only

# Simular qué modelos nuevos hay
wp motopart sync-yamaha --new-only --dry-run

# Actualizar solo precios cambiados (no toca el resto de la ficha)
wp motopart sync-yamaha --prices-only

# Simular qué precios cambiarían
wp motopart sync-yamaha --prices-only --dry-run

# Reimportación completa sin descargar imágenes
wp motopart sync-yamaha --skip-media

# Solo algunos productos / sin imágenes en modo nuevo
wp motopart sync-yamaha --new-only --only=600010,600033
wp motopart sync-yamaha --new-only --skip-media

# Usar páginas HTML ya descargadas (desarrollo)
wp motopart sync-yamaha --cache-dir=C:\ruta\cache
```

## Cómo se muestra el precio

- Tarjeta de catálogo: `US$ 7,699`.
- Ficha del modelo: etiqueta «Precio en dólares» y el importe.
- Administración: campo **Precio en USD** en la caja «Información adicional» del modelo.

El importe se guarda como número (`7699`), por lo que más adelante se puede ordenar, filtrar o comparar contra el valor anterior.

## Consideraciones

- **Flujo seguro para el día a día:** usar el panel de administración o los modos `--new-only` / `--prices-only`. Así se importan modelos nuevos completos y se actualizan precios sin pisar ediciones manuales.
- La **reimportación completa** (`wp motopart sync-yamaha` sin opciones) sobrescribe textos, especificaciones, colores, galería e imagen principal de todos los modelos; si el personal editó una ficha a mano, esa reimportación la reemplazará. No está expuesta como botón en el panel para evitar cambios accidentales.
- El scraping depende de la estructura de `yamaha-motor.com.pe`; si Yamaha cambia su web, hay que revisar el parser. El comando avisa cuando una ficha no contiene los datos esperados.
- Los derechos de las imágenes, textos y marcas son de Yamaha Motor Perú / MOTOPART TOTO S.A.C. como distribuidor oficial.
